from flask import Blueprint, request, jsonify
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import re
import time
from ml.api.middleware.auth import require_api_key

curriculos_bp = Blueprint('curriculos', __name__)

NIVELES_EDUCATIVOS = {
    'SECUNDARIA': 1,
    'TECNICO': 2,
    'BACHILLER': 3,
    'TITULADO': 4,
    'MAESTRIA': 5,
}


def _normalizar(texto: str) -> str:
    if not texto:
        return ''
    texto = texto.lower()
    reemplazos = {'á': 'a', 'é': 'e', 'í': 'i', 'ó': 'o', 'ú': 'u', 'ñ': 'n'}
    for k, v in reemplazos.items():
        texto = texto.replace(k, v)
    return re.sub(r'[^a-z0-9,\s]+', ' ', texto)


@curriculos_bp.route('/curriculos/evaluar', methods=['POST'])
@require_api_key
def evaluar_curriculo():
    """Evalúa afinidad de un CV frente a una convocatoria municipal usando TF-IDF + Similitud del Coseno."""
    start = time.time()
    try:
        data = request.get_json() or {}
        conv = data.get('convocatoria', {})
        post = data.get('postulante', {})

        requisitos_raw = str(conv.get('requisitos', '') or '')
        titulo_raw = str(conv.get('titulo', '') or '')
        exp_min = max(1, float(conv.get('experiencia_min', 1) or 1))
        nivel_req = str(conv.get('nivel_requerido', 'TECNICO') or 'TECNICO').upper()

        habilidades_raw = str(post.get('habilidades', '') or '')
        resumen_raw = str(post.get('resumen_cv', '') or '')
        anios_exp = max(0.0, float(post.get('anios_experiencia', 0) or 0))
        nivel_post = str(post.get('nivel_educativo', 'TECNICO') or 'TECNICO').upper()

        texto_perfil = _normalizar(f"{titulo_raw} {requisitos_raw}")
        texto_cv = _normalizar(f"{habilidades_raw} {resumen_raw}")

        # 1. Similitud semántica TF-IDF + Coseno
        similitud_coseno = 0.0
        if texto_perfil.strip() and texto_cv.strip():
            vectorizer = TfidfVectorizer(ngram_range=(1, 2), min_df=1)
            matriz = vectorizer.fit_transform([texto_perfil, texto_cv])
            similitud_coseno = float(cosine_similarity(matriz[0:1], matriz[1:2])[0][0])

        # 2. Coincidencia directa de competencias clave declaradas en la convocatoria
        keywords_req = [k.strip() for k in _normalizar(requisitos_raw).split(',') if len(k.strip()) >= 2]
        coincidentes = []
        for kw in keywords_req:
            if kw in texto_cv:
                coincidentes.append(kw)

        ratio_kw = (len(coincidentes) / len(keywords_req)) if keywords_req else similitud_coseno
        similitud_texto = min(100.0, round((similitud_coseno * 0.55 + ratio_kw * 0.45) * 100, 1))

        # 3. Puntaje por experiencia laboral
        score_exp = min(100.0, round((anios_exp / exp_min) * 100, 1))

        # 4. Puntaje por nivel educativo
        lvl_req = NIVELES_EDUCATIVOS.get(nivel_req, 2)
        lvl_post = NIVELES_EDUCATIVOS.get(nivel_post, 2)
        if lvl_post >= lvl_req:
            score_edu = 100.0
        else:
            score_edu = round((lvl_post / max(1, lvl_req)) * 85, 1)

        # 5. Puntaje final ponderado (0 - 100)
        puntaje_ml = round(similitud_texto * 0.55 + score_exp * 0.25 + score_edu * 0.20, 1)

        if puntaje_ml >= 78:
            categoria = 'ALTAMENTE_APTO'
            veredicto = 'Perfil altamente compatible; recomendado para entrevista prioritaria.'
        elif puntaje_ml >= 60:
            categoria = 'APTO'
            veredicto = 'Cumple con la mayoría de requisitos del puesto municipal.'
        elif puntaje_ml >= 42:
            categoria = 'EN_EVALUACION'
            veredicto = 'Compatibilidad parcial; se sugiere revisión técnica complementaria.'
        else:
            categoria = 'NO_APTO'
            veredicto = 'Baja afinidad respecto a las competencias y experiencia solicitadas.'

        coinc_txt = ', '.join(coincidentes[:6]) if coincidentes else 'sin coincidencias literales directas'
        explicacion = (
            f"Afinidad textual TF-IDF: {similitud_texto}% | Experiencia: {anios_exp:g}/{exp_min:g} años ({score_exp}%) "
            f"| Formación: {nivel_post} ({score_edu}%). Competencias detectadas: {coinc_txt}. {veredicto}"
        )

        elapsed = int((time.time() - start) * 1000)

        return jsonify({
            'success': True,
            'data': {
                'puntaje_ml': puntaje_ml,
                'similitud_texto': similitud_texto,
                'categoria': categoria,
                'habilidades_coincidentes': coincidentes,
                'explicacion': explicacion,
                'modelo_version': 'tfidf-cosine-v1.0',
                'tiempo_ejecucion_ms': elapsed,
            }
        }), 200

    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 500
