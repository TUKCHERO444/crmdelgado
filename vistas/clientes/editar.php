<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Editar Cliente</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Actualiza la informacion del cliente y su estado.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>clientes/ver/<?php echo $data['cliente']->id; ?>" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

<div class="table-container" style="padding: 2.5rem; max-width: 800px;">
    <?php if(isset($data['error'])): ?>
        <div class="error-box">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo $data['error']; ?>
        </div>
    <?php endif; ?>
    <form action="<?php echo BASE_URL; ?>clientes/editar/<?php echo $data['cliente']->id; ?>" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="form-group">
            <label>DNI (8 digitos)</label>
            <input type="text" name="dni" maxlength="8" pattern="\d{8}" required value="<?php echo $data['cliente']->dni; ?>" class="dni-input">
        </div>

        <div class="form-group">
            <label>Nombres</label>
            <input type="text" name="nombres" required value="<?php echo $data['cliente']->nombres; ?>" class="letter-input">
        </div>

        <div class="form-group">
            <label>Apellido Paterno</label>
            <input type="text" name="apellido_paterno" required value="<?php echo $data['cliente']->apellido_paterno; ?>" class="letter-input">
        </div>

        <div class="form-group">
            <label>Apellido Materno</label>
            <input type="text" name="apellido_materno" required value="<?php echo $data['cliente']->apellido_materno; ?>" class="letter-input">
        </div>

        <div class="form-group">
            <label>Telefono</label>
            <input type="text" name="telefono" maxlength="9" pattern="\d{9}" value="<?php echo $data['cliente']->telefono; ?>" class="tel-input">
        </div>

        <div class="form-group">
            <label>Correo Electronico</label>
            <input type="email" name="correo" value="<?php echo $data['cliente']->correo; ?>">
        </div>

        <div class="form-group">
            <label>Origen</label>
            <input type="text" name="origen" value="<?php echo $data['cliente']->origen; ?>">
        </div>

        <div class="form-group">
            <label>Presupuesto</label>
            <input type="number" step="0.01" min="0" name="presupuesto" value="<?php echo $data['cliente']->presupuesto; ?>" class="numeric-input">
        </div>

        <div class="form-group">
            <label>Tipo de Compra</label>
            <input type="text" name="tipo_compra" value="<?php echo $data['cliente']->tipo_compra; ?>">
        </div>

        <div class="form-group">
            <label>Interes</label>
            <input type="text" name="interes" value="<?php echo $data['cliente']->interes; ?>">
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label>Observacion / Nota</label>
            <textarea name="observacion" rows="3" maxlength="255"><?php echo $data['cliente']->observacion ?? ''; ?></textarea>
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label>Estado</label>
            <select name="estado" required>
                <option value="activo" <?php echo ($data['cliente']->estado == 'activo') ? 'selected' : ''; ?>>Activo</option>
                <option value="inactivo" <?php echo ($data['cliente']->estado == 'inactivo') ? 'selected' : ''; ?>>Inactivo</option>
            </select>
        </div>

        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.5rem;">
                <i class="fa-solid fa-save"></i> Guardar Cambios
            </button>
        </div>
    </form>
</div>

<script src="<?php echo BASE_URL; ?>scripts/validations.js"></script>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
