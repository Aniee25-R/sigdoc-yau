import sys, os

# Add project root to path (one level up from ml/api/)
script_dir = os.path.dirname(os.path.abspath(__file__))
project_root = os.path.dirname(os.path.dirname(script_dir))
sys.path.insert(0, project_root)

from flask import Flask
from flask_cors import CORS
from ml.api.routes.predict import predict_bp
from ml.api.routes.train import train_bp
from ml.api.routes.health import health_bp
from ml.api.routes.curriculos import curriculos_bp
from ml.api.middleware.auth import require_api_key

app = Flask(__name__)
CORS(app)

app.config['API_KEY'] = 'sigedpat-ml-key-2026'
app.config['MODELS_DIR'] = os.path.join(project_root, 'models')

app.register_blueprint(predict_bp, url_prefix='/api/v1')
app.register_blueprint(train_bp, url_prefix='/api/v1')
app.register_blueprint(health_bp, url_prefix='/api/v1')
app.register_blueprint(curriculos_bp, url_prefix='/api/v1')

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)
