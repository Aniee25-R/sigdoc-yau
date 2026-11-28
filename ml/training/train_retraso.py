import sys, os, json, joblib
sys.path.append(os.path.dirname(os.path.dirname(__file__)))
import pandas as pd
import numpy as np
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import StandardScaler
from datetime import datetime
from ml.utils.preprocessor import load_data
from ml.utils.metrics import evaluate_binary

MODELS_DIR = 'ml/models'
os.makedirs(MODELS_DIR, exist_ok=True)
print("Entrenando Detector de Retrasos...")
df = load_data()
print(f"Datos: {len(df)} registros")

features = ['complejidad', 'observaciones_count', 'reasignaciones', 'documentos_adjuntos', 'tiempo_estimado_historico']
X = df[features].copy()
y = df['retraso']
print(f"Tasa retraso: {y.mean():.2%}")

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)

pipeline = Pipeline([
    ('scaler', StandardScaler()),
    ('classifier', LogisticRegression(C=1.0, class_weight='balanced', random_state=42, max_iter=1000, solver='liblinear'))
])

pipeline.fit(X_train, y_train)
y_pred = pipeline.predict(X_test)
y_proba = pipeline.predict_proba(X_test)[:, 1]
metrics = evaluate_binary(y_test, y_pred, y_proba)
print(f"F1: {metrics['f1']}, AUC-ROC: {metrics.get('auc_roc', 'N/A')}, Accuracy: {metrics['accuracy']}")

cv_scores = cross_val_score(pipeline, X, y, cv=5, scoring='f1')
print(f"CV F1: {cv_scores.mean():.4f}")

version = datetime.now().strftime('%Y%m%d_%H%M%S')
fname = f"retraso_classifier_v{version}.pkl"
joblib.dump(pipeline, os.path.join(MODELS_DIR, fname))
print(f"Modelo guardado: {fname}")

meta = {'nombre': 'retraso_classifier', 'version': version, 'tipo': 'detector',
        'metrica_f1': metrics['f1'], 'metrica_accuracy': metrics['accuracy'],
        'metrica_auc_roc': metrics.get('auc_roc'),
        'fecha_entreno': datetime.now().isoformat()}
with open(os.path.join(MODELS_DIR, f"retraso_classifier_v{version}_meta.json"), 'w') as f:
    json.dump(meta, f, indent=2)
print("Listo")
