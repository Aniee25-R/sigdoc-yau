<?php // This view has been replaced by the modal in roles/index.php ?>


<div class="px-3">
    <div class="card">
        <div class="card-body">
            <form action="/Muni-IA/roles" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre del Rol <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" class="form-control" required placeholder="Ej: SUPERVISOR">
                </div>
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2" placeholder="Propósito del rol"></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Guardar Rol</button>
                <a href="/Muni-IA/roles" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
