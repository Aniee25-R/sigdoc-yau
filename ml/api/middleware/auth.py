from functools import wraps
from flask import request, jsonify, current_app
import os

def require_api_key(f):
    @wraps(f)
    def decorated(*args, **kwargs):
        api_key = request.headers.get('X-API-Key')

        expected_key = current_app.config.get('API_KEY') or os.environ.get('ML_API_KEY', 'sigedpat-ml-key-2026')

        if not api_key:
            return jsonify({'success': False, 'error': 'API Key requerida (X-API-Key header)'}), 401

        if api_key != expected_key:
            return jsonify({'success': False, 'error': 'API Key inválida'}), 403

        return f(*args, **kwargs)
    return decorated
