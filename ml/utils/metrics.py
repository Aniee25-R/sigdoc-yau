from sklearn.metrics import (
    accuracy_score, precision_score, recall_score, f1_score,
    mean_absolute_error, mean_squared_error, r2_score,
    roc_auc_score, confusion_matrix, classification_report
)
import json

def evaluate_classifier(y_true, y_pred, y_proba=None):
    metrics = {
        'accuracy': round(float(accuracy_score(y_true, y_pred)), 4),
        'precision': round(float(precision_score(y_true, y_pred, average='weighted')), 4),
        'recall': round(float(recall_score(y_true, y_pred, average='weighted')), 4),
        'f1': round(float(f1_score(y_true, y_pred, average='weighted')), 4),
    }
    if y_proba is not None:
        try:
            metrics['auc_roc'] = round(float(roc_auc_score(y_true, y_proba, multi_class='ovr')), 4)
        except Exception:
            pass
    return metrics

def evaluate_regressor(y_true, y_pred):
    metrics = {
        'mae': round(float(mean_absolute_error(y_true, y_pred)), 4),
        'mse': round(float(mean_squared_error(y_true, y_pred)), 4),
        'rmse': round(float(mean_squared_error(y_true, y_pred, squared=False)), 4),
        'r2': round(float(r2_score(y_true, y_pred)), 4),
    }
    return metrics

def evaluate_binary(y_true, y_pred, y_proba=None):
    metrics = {
        'accuracy': round(float(accuracy_score(y_true, y_pred)), 4),
        'precision': round(float(precision_score(y_true, y_pred)), 4),
        'recall': round(float(recall_score(y_true, y_pred)), 4),
        'f1': round(float(f1_score(y_true, y_pred)), 4),
    }
    if y_proba is not None:
        try:
            metrics['auc_roc'] = round(float(roc_auc_score(y_true, y_proba)), 4)
        except Exception:
            pass
    return metrics
