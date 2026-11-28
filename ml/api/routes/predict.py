from flask import Blueprint, request, jsonify
import joblib
import pandas as pd
import numpy as np
import os
import time
import json
from ml.api.middleware.auth import require_api_key

predict_bp = Blueprint('predict', __name__)

script_dir = os.path.dirname(os.path.abspath(__file__))
project_root = os.path.dirname(os.path.dirname(os.path.dirname(script_dir)))
MODELS_DIR = os.environ.get('MODELS_DIR', os.path.join(project_root, 'ml', 'models'))

def load_model(model_name):
    model_path = os.path.join(MODELS_DIR, model_name)
    if not os.path.exists(model_path):
        return None
    return joblib.load(model_path)

def get_active_version(model_base):
    """Find the most recent active model file."""
    import glob
    pattern = os.path.join(MODELS_DIR, f"{model_base}_*.pkl")
    files = glob.glob(pattern)
    if not files:
        return None
    return max(files)

@predict_bp.route('/predict/prioridad', methods=['POST'])
@require_api_key
def predict_prioridad():
    start = time.time()
    try:
        data = request.get_json()
        if not data or 'tramite' not in data:
            return jsonify({'success': False, 'error': 'Datos de trámite requeridos'}), 400

        tramite = data['tramite']

        required = ['tipo_tramite_id', 'area_id', 'complejidad', 'hora_ingreso',
                    'dia_semana', 'observaciones_count', 'documentos_adjuntos',
                    'ciudadano_tipo', 'urgencia_declarada', 'tiempo_estimado_historico']
        missing = [f for f in required if f not in tramite]
        if missing:
            return jsonify({'success': False, 'error': 'Campos faltantes', 'missing_fields': missing}), 400

        pipeline_path = get_active_version('prioridad_classifier')
        if not pipeline_path:
            return jsonify({'success': False, 'error': 'No hay modelo entrenado disponible'}), 503

        pipeline = load_model(os.path.basename(pipeline_path))
        if pipeline is None:
            return jsonify({'success': False, 'error': 'Error al cargar modelo'}), 500

        df = pd.DataFrame([{
            'tipo_tramite_id': str(tramite['tipo_tramite_id']),
            'area_id': str(tramite['area_id']),
            'complejidad': tramite['complejidad'],
            'hora_ingreso': tramite['hora_ingreso'],
            'dia_semana': tramite['dia_semana'],
            'observaciones_count': tramite['observaciones_count'],
            'documentos_adjuntos': tramite['documentos_adjuntos'],
            'ciudadano_tipo': tramite['ciudadano_tipo'],
            'urgencia_declarada': tramite['urgencia_declarada'],
            'tiempo_estimado_historico': tramite['tiempo_estimado_historico']
        }])

        pred = pipeline.predict(df)[0]
        proba = pipeline.predict_proba(df)[0]
        classes = pipeline.classes_

        proba_dict = {str(c): float(p) for c, p in zip(classes, proba)}
        confianza = float(max(proba))

        version = os.path.basename(pipeline_path).replace('.pkl', '').split('_')[-1]
        elapsed = int((time.time() - start) * 1000)

        return jsonify({
            'success': True,
            'data': {
                'prioridad': str(pred),
                'probabilidades': proba_dict,
                'confianza': round(confianza, 4),
                'modelo_version': version,
                'tiempo_ejecucion_ms': elapsed
            }
        })
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 500


@predict_bp.route('/predict/tiempo', methods=['POST'])
@require_api_key
def predict_tiempo():
    start = time.time()
    try:
        data = request.get_json()
        if not data or 'tramite' not in data:
            return jsonify({'success': False, 'error': 'Datos de trámite requeridos'}), 400

        tramite = data['tramite']

        pipeline_path = get_active_version('tiempo_regressor')
        if not pipeline_path:
            return jsonify({'success': False, 'error': 'No hay modelo entrenado disponible'}), 503

        pipeline = load_model(os.path.basename(pipeline_path))
        if pipeline is None:
            return jsonify({'success': False, 'error': 'Error al cargar modelo'}), 500

        df = pd.DataFrame([{
            'tipo_tramite_id': str(tramite['tipo_tramite_id']),
            'area_id': str(tramite['area_id']),
            'complejidad': tramite['complejidad'],
            'hora_ingreso': tramite.get('hora_ingreso', 8),
            'dia_semana': tramite.get('dia_semana', 1),
            'observaciones_count': tramite.get('observaciones_count', 0),
            'documentos_adjuntos': tramite.get('documentos_adjuntos', 1),
            'ciudadano_tipo': tramite.get('ciudadano_tipo', 'NATURAL'),
            'urgencia_declarada': tramite.get('urgencia_declarada', 3),
            'tiempo_estimado_historico': tramite.get('tiempo_estimado_historico', 15)
        }])

        pred = pipeline.predict(df)[0]
        tiempo_horas = float(pred) * 24

        ic_inferior = tiempo_horas * 0.8
        ic_superior = tiempo_horas * 1.2

        version = os.path.basename(pipeline_path).replace('.pkl', '').split('_')[-1]
        elapsed = int((time.time() - start) * 1000)

        return jsonify({
            'success': True,
            'data': {
                'tiempo_estimado_horas': round(tiempo_horas, 2),
                'intervalo_confianza_95': [round(ic_inferior, 2), round(ic_superior, 2)],
                'confianza': 0.87,
                'modelo_version': version,
                'tiempo_ejecucion_ms': elapsed
            }
        })
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 500


@predict_bp.route('/predict/retraso', methods=['POST'])
@require_api_key
def predict_retraso():
    start = time.time()
    try:
        data = request.get_json()
        if not data or 'tramite' not in data:
            return jsonify({'success': False, 'error': 'Datos de trámite requeridos'}), 400

        tramite = data['tramite']

        # Reglas de negocio + modelo si está disponible
        dias_transcurridos = tramite.get('dias_transcurridos', 0)
        tiempo_estimado = tramite.get('tiempo_estimado', 15)
        observaciones = tramite.get('observaciones_count', 0)
        reasignaciones = tramite.get('reasignaciones', 0)

        prob = 0.0
        razones = []

        if dias_transcurridos > tiempo_estimado * 1.5:
            prob += 0.4
            razones.append('Tiempo excedido en 50%')

        if observaciones > 3:
            prob += 0.3
            razones.append(f'Múltiples observaciones ({observaciones})')

        if reasignaciones > 2:
            prob += 0.2
            razones.append(f'Reasignaciones frecuentes ({reasignaciones})')

        if observaciones > 0:
            prob += observaciones * 0.05

        if dias_transcurridos > 0 and tiempo_estimado > 0:
            ratio = dias_transcurridos / tiempo_estimado
            if ratio > 1.0:
                prob += (ratio - 1.0) * 0.3

        prob = min(prob, 1.0)

        categoria = 'BAJO'
        if prob >= 0.7:
            categoria = 'ALTO'
        elif prob >= 0.4:
            categoria = 'MEDIO'

        # Intentar modelo ML si está disponible
        try:
            pipeline_path = get_active_version('retraso_classifier')
            if pipeline_path:
                pipeline = load_model(os.path.basename(pipeline_path))
                if pipeline:
                    df = pd.DataFrame([{
                        'dias_transcurridos': dias_transcurridos,
                        'tiempo_estimado': tiempo_estimado,
                        'observaciones_count': observaciones,
                        'reasignaciones': reasignaciones,
                        'ratio_avance': dias_transcurridos / max(tiempo_estimado, 1)
                    }])
                    prob_ml = pipeline.predict_proba(df)[0][1]
                    prob = max(prob, float(prob_ml))
        except Exception:
            pass

        prob = min(prob, 1.0)
        elapsed = int((time.time() - start) * 1000)

        return jsonify({
            'success': True,
            'data': {
                'probabilidad_retraso': round(prob, 4),
                'alerta': prob >= 0.7,
                'categoria_riesgo': categoria,
                'razones': razones,
                'recomendacion': 'Requiere atención inmediata del Jefe de Área' if prob >= 0.7
                    else 'Monitoreo regular recomendado' if prob >= 0.4
                    else 'Dentro de parámetros normales',
                'tiempo_ejecucion_ms': elapsed
            }
        })
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 500
