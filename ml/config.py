import os

class Config:
    API_KEY = os.environ.get('ML_API_KEY', 'sigedpat-ml-key-2026')
    MODELS_DIR = os.environ.get('ML_MODELS_DIR', 'ml/models')
    DATA_DIR = os.environ.get('ML_DATA_DIR', 'ml/data')
    DEBUG = os.environ.get('ML_DEBUG', 'True').lower() == 'true'
    HOST = os.environ.get('ML_HOST', '0.0.0.0')
    PORT = int(os.environ.get('ML_PORT', '5000'))

    # Umbrales
    CONFIANZA_MINIMA = float(os.environ.get('ML_CONFIANZA_MIN', '0.6'))
    UMBRAL_RETRASO = float(os.environ.get('ML_UMBRAL_RETRASO', '0.7'))

    @classmethod
    def validate(cls):
        os.makedirs(cls.MODELS_DIR, exist_ok=True)
        os.makedirs(cls.DATA_DIR, exist_ok=True)
        os.makedirs(os.path.join(cls.DATA_DIR, 'raw'), exist_ok=True)
        os.makedirs(os.path.join(cls.DATA_DIR, 'processed'), exist_ok=True)
