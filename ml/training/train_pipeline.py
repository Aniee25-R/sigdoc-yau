"""
Pipeline completo de entrenamiento.
Ejecuta el entrenamiento de los 3 modelos secuencialmente.
"""
import subprocess
import sys
import os
import time

scripts = [
    ('Prioridad', 'train_prioridad.py'),
    ('Tiempo', 'train_tiempo.py'),
    ('Retraso', 'train_retraso.py'),
]

base_dir = os.path.dirname(__file__)
errors = []

print("=" * 60)
print("PIPELINE COMPLETO DE ENTRENAMIENTO ML")
print("=" * 60)
print()

for name, script in scripts:
    print(f"\n--- Entrenando {name} ---")
    script_path = os.path.join(base_dir, script)

    start = time.time()
    result = subprocess.run(
        [sys.executable, script_path],
        capture_output=True, text=True
    )
    elapsed = time.time() - start

    if result.returncode == 0:
        print(f"✅ {name} completado en {elapsed:.1f}s")
    else:
        print(f"❌ {name} FALLÓ (código {result.returncode})")
        print(f"   Error: {result.stderr[:200]}")
        errors.append(name)

print()
print("=" * 60)
if not errors:
    print("✅ PIPELINE COMPLETO: Todos los modelos entrenados exitosamente")
else:
    print(f"⚠️ Pipeline completado con errores en: {', '.join(errors)}")
print("=" * 60)
