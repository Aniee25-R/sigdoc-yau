import sys, os, json, joblib
sys.path.append(os.path.dirname(os.path.dirname(__file__)))
import pandas as pd
import numpy as np
from sklearn.ensemble import GradientBoostingRegressor
from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.pipeline import Pipeline
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import StandardScaler, OneHotEncoder
from datetime import datetime
from ml.utils.preprocessor import load_data, prepare_features, prepare_target_tiempo, NUM_FEATURES, CAT_FEATURES
from ml.utils.metrics import evaluate_regressor

MODELS_DIR = 'ml/models'
os.makedirs(MODELS_DIR, exist_ok=True)
print("Entrenando Regresor de Tiempo...")
df = load_data()
print(f"Datos: {len(df)} registros")
X = prepare_features(df)
y = prepare_target_tiempo(df)

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

pipeline = Pipeline([
    ('preprocessor', ColumnTransformer([
        ('num', StandardScaler(), NUM_FEATURES),
        ('cat', OneHotEncoder(handle_unknown='ignore', sparse_output=False), CAT_FEATURES)
    ])),
    ('regressor', GradientBoostingRegressor(
        n_estimators=300, learning_rate=0.05, max_depth=5,
        min_samples_split=10, min_samples_leaf=5, subsample=0.8, random_state=42
    ))
])

pipeline.fit(X_train, y_train)
y_pred = pipeline.predict(X_test)
metrics = evaluate_regressor(y_test, y_pred)
print(f"MAE: {metrics['mae']}, R2: {metrics['r2']}")

cv_scores = cross_val_score(pipeline, X, y, cv=5, scoring='neg_mean_absolute_error')
print(f"CV MAE: {-cv_scores.mean():.4f}")

version = datetime.now().strftime('%Y%m%d_%H%M%S')
fname = f"tiempo_regressor_v{version}.pkl"
joblib.dump(pipeline, os.path.join(MODELS_DIR, fname))
print(f"Modelo guardado: {fname}")

meta = {'nombre': 'tiempo_regressor', 'version': version, 'tipo': 'regresor',
        'metrica_mae': metrics['mae'], 'metrica_r2': metrics['r2'],
        'fecha_entreno': datetime.now().isoformat()}
with open(os.path.join(MODELS_DIR, f"tiempo_regressor_v{version}_meta.json"), 'w') as f:
    json.dump(meta, f, indent=2)
print("Listo")
