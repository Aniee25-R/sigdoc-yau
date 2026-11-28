import pandas as pd
import numpy as np
from datetime import datetime, timedelta
import random

np.random.seed(42)
random.seed(42)

N = 10000

tipos_tramite = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
areas = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
estados = ['APROBADO', 'RECHAZADO', 'ARCHIVADO', 'FINALIZADO']
complejidad_map = {1: 1, 2: 1, 3: 2, 4: 1, 5: 1, 6: 3, 7: 2, 8: 2, 9: 2, 10: 3, 11: 1, 12: 3}

data = {
    'id': range(1, N + 1),
    'tipo_tramite_id': [random.choice(tipos_tramite) for _ in range(N)],
    'area_id': [random.choice(areas) for _ in range(N)],
    'complejidad': [complejidad_map[random.choice(tipos_tramite)] for _ in range(N)],
}

base_date = datetime(2025, 1, 1)

rows = []
for i in range(N):
    ttype = random.choice(tipos_tramite)
    area = random.choice(areas)
    complejidad = complejidad_map[ttype]
    dia = random.randint(0, 364)
    fecha = base_date + timedelta(days=dia)
    hora = random.randint(7, 18)
    dia_semana = fecha.weekday()

    observaciones = 0
    if random.random() < 0.35:
        observaciones = random.randint(1, 5)

    reasignaciones = 0
    if random.random() < 0.20:
        reasignaciones = random.randint(1, 3)

    documentos = random.randint(0, 8)

    ciudadano_tipo = random.choice(['NATURAL', 'JURIDICA'])

    urgencia = random.randint(1, 5)

    base_dias = {
        1: 15, 2: 30, 3: 10, 4: 5, 5: 7, 6: 45,
        7: 10, 8: 15, 9: 20, 10: 30, 11: 3, 12: 20
    }
    tiempo_historico = base_dias[ttype]

    # Determinar prioridad real basada en reglas + ruido
    prioridad_score = (
        complejidad * 0.3 +
        (urgencia / 5) * 0.25 +
        (1 if ciudadano_tipo == 'JURIDICA' else 0) * 0.1 +
        random.random() * 0.35
    )
    if prioridad_score > 0.65:
        prioridad_real = 'ALTA'
    elif prioridad_score > 0.40:
        prioridad_real = 'MEDIA'
    else:
        prioridad_real = 'BAJA'

    # Tiempo real con ruido gaussiano
    tiempo_real = max(1, int(tiempo_historico + np.random.normal(0, 5)))

    estado = random.choice(estados)

    retraso = 1 if tiempo_real > tiempo_historico * 1.3 else 0

    rows.append({
        'tipo_tramite_id': ttype,
        'area_id': area,
        'complejidad': complejidad,
        'hora_ingreso': hora,
        'dia_semana': dia_semana,
        'mes': fecha.month,
        'observaciones_count': observaciones,
        'reasignaciones': reasignaciones,
        'documentos_adjuntos': documentos,
        'ciudadano_tipo': ciudadano_tipo,
        'urgencia_declarada': urgencia,
        'tiempo_estimado_historico': tiempo_historico,
        'prioridad': prioridad_real,
        'tiempo_resolucion_dias': tiempo_real,
        'retraso': retraso,
        'estado_final': estado
    })

df = pd.DataFrame(rows)
df.to_csv('ml/data/raw/tramites_historicos.csv', index=False)
print(f"Dataset generado: {len(df)} registros")
print(df['prioridad'].value_counts())
print(f"Tasa de retraso: {df['retraso'].mean():.2%}")
