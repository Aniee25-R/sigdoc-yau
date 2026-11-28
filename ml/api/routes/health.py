from flask import Blueprint, jsonify
import os
import glob
import time

health_bp = Blueprint('health', __name__)

START_TIME = time.time()

script_dir = os.path.dirname(os.path.abspath(__file__))
project_root = os.path.dirname(os.path.dirname(os.path.dirname(script_dir)))

@health_bp.route('/health', methods=['GET'])
def health():
    models_dir = os.environ.get('MODELS_DIR', os.path.join(project_root, 'ml', 'models'))
    model_files = glob.glob(os.path.join(models_dir, '*.pkl'))
    modelos_cargados = len(model_files)

    model_versions = {}
    for mf in model_files:
        name = os.path.basename(mf).replace('.pkl', '')
        model_versions[name] = os.path.getmtime(mf)

    return jsonify({
        'status': 'healthy',
        'uptime': int(time.time() - START_TIME),
        'modelos_cargados': modelos_cargados,
        'modelos': list(model_versions.keys()),
        'ultimo_entrenamiento': max(model_versions.values()) if model_versions else None,
        'version_api': '1.0.0',
        'timestamp': time.strftime('%Y-%m-%d %H:%M:%S')
    })
