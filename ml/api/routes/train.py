from flask import Blueprint, jsonify
import subprocess
import sys
import os
import time
from ml.api.middleware.auth import require_api_key

train_bp = Blueprint('train', __name__)

@train_bp.route('/train', methods=['POST'])
@require_api_key
def train_models():
    start = time.time()
    try:
        scripts_dir = os.path.join(os.path.dirname(os.path.dirname(os.path.dirname(__file__))), 'training')

        results = {}
        scripts = [
            ('prioridad', 'train_prioridad.py'),
            ('tiempo', 'train_tiempo.py'),
            ('retraso', 'train_retraso.py'),
        ]

        for name, script in scripts:
            script_path = os.path.join(scripts_dir, script)
            if not os.path.exists(script_path):
                results[name] = {'status': 'error', 'message': f'Script {script} no encontrado'}
                continue

            try:
                result = subprocess.run(
                    [sys.executable, script_path],
                    capture_output=True, text=True, timeout=300
                )
                if result.returncode == 0:
                    results[name] = {'status': 'exitoso', 'output': result.stdout.strip()}
                else:
                    results[name] = {'status': 'fallido', 'error': result.stderr.strip()}
            except subprocess.TimeoutExpired:
                results[name] = {'status': 'fallido', 'error': 'Timeout (5 min)'}
            except Exception as e:
                results[name] = {'status': 'fallido', 'error': str(e)}

        elapsed = int(time.time() - start)

        all_success = all(r['status'] == 'exitoso' for r in results.values())

        return jsonify({
            'success': all_success,
            'data': {
                'modelos_entrenados': sum(1 for r in results.values() if r['status'] == 'exitoso'),
                'resultados': results,
                'duracion_segundos': elapsed
            }
        })
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 500
