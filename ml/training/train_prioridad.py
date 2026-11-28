import sys, os, json, joblib
sys.path.append(os.path.dirname(os.path.dirname(__file__)))
import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split, cross_val_score, StratifiedKFold
from sklearn.pipeline import Pipeline
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import StandardScaler, OneHotEncoder
from datetime import datetime
from ml.utils.preprocessor import load_data, prepare_features, prepare_target_prioridad, NUM_FEATURES, CAT_FEATURES
from ml.utils.metrics import evaluate_classifier

MODELS_DIR = 'ml/models'
os.makedirs(MODELS_DIR, exist_ok=True)
print("Entrenando Clasificador de Prioridad...")
df = load_data()
print(f"Datos: {len(df)} registros")
X = prepare_features(df)
y = prepare_target_prioridad(df)

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)

pipeline = Pipeline([
    ('preprocessor', ColumnTransformer([
        ('num', StandardScaler(), NUM_FEATURES),
        ('cat', OneHotEncoder(handle_unknown='ignore', sparse_output=False), CAT_FEATURES)
    ])),
    ('classifier', RandomForestClassifier(
        n_estimators=200, max_depth=15, min_samples_split=10,
        min_samples_leaf=4, class_weight='balanced', random_state=42, n_jobs=-1
    ))
])

pipeline.fit(X_train, y_train)
y_pred = pipeline.predict(X_test)
y_proba = pipeline.predict_proba(X_test)
metrics = evaluate_classifier(y_test, y_pred, y_proba)
print(f"F1-Score: {metrics['f1']}, Accuracy: {metrics['accuracy']}")

cv = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
cv_scores = cross_val_score(pipeline, X, y, cv=cv, scoring='f1_weighted')
print(f"CV F1: {cv_scores.mean():.4f} (+/- {cv_scores.std()*2:.4f})")

version = datetime.now().strftime('%Y%m%d_%H%M%S')
fname = f"prioridad_classifier_v{version}.pkl"
joblib.dump(pipeline, os.path.join(MODELS_DIR, fname))
print(f"Modelo guardado: {fname}")

meta = {'nombre': 'prioridad_classifier', 'version': version, 'tipo': 'clasificador',
        'metrica_accuracy': metrics['accuracy'], 'metrica_f1': metrics['f1'],
        'fecha_entreno': datetime.now().isoformat()}
with open(os.path.join(MODELS_DIR, f"prioridad_classifier_v{version}_meta.json"), 'w') as f:
    json.dump(meta, f, indent=2)
print("Listo")
