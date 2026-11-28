import pandas as pd
import numpy as np
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import StandardScaler, OneHotEncoder
from sklearn.pipeline import Pipeline

NUM_FEATURES = [
    'complejidad', 'hora_ingreso', 'dia_semana',
    'observaciones_count', 'documentos_adjuntos',
    'urgencia_declarada', 'tiempo_estimado_historico'
]

CAT_FEATURES = [
    'tipo_tramite_id', 'area_id', 'ciudadano_tipo'
]

def create_preprocessor():
    return ColumnTransformer([
        ('num', StandardScaler(), NUM_FEATURES),
        ('cat', OneHotEncoder(handle_unknown='ignore', sparse_output=False), CAT_FEATURES)
    ])

import os

def get_project_root():
    return os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

def load_data(filepath=None):
    if filepath is None:
        filepath = os.path.join(get_project_root(), 'data', 'raw', 'tramites_historicos.csv')
    df = pd.read_csv(filepath)
    return df

def prepare_features(df, for_prediction=False):
    X = df[NUM_FEATURES + CAT_FEATURES].copy()
    X['tipo_tramite_id'] = X['tipo_tramite_id'].astype(str)
    X['area_id'] = X['area_id'].astype(str)
    return X

def prepare_target_prioridad(df):
    mapping = {'BAJA': 0, 'MEDIA': 1, 'ALTA': 2}
    y = df['prioridad'].map(mapping)
    return y

def prepare_target_tiempo(df):
    return df['tiempo_resolucion_dias']

def prepare_target_retraso(df):
    return df['retraso']
