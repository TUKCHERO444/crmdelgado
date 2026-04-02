<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Agregar Nuevo Cliente</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Completa la información del prospecto para el seguimiento.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>clientes" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
        <i class="fa-solid fa-arrow-left"></i> Volver a Clientes
    </a>
</div>

<div class="table-container" style="padding: 2.5rem; max-width: 800px;">
    <?php if(isset($data['error'])): ?>
        <div class="error-box">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo $data['error']; ?>
        </div>
    <?php endif; ?>
    <form action="<?php echo BASE_URL; ?>clientes/agregar" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="form-group">
            <label>DNI (8 dígitos)</label>
            <input type="text" name="dni" maxlength="8" pattern="\d{8}" title="Debe tener 8 números" required value="<?php echo $data['dni'] ?? ''; ?>" class="dni-input">
        </div>
        
        <div class="form-group">
            <label>Nombres</label>
            <input type="text" name="nombres" required value="<?php echo $data['nombres'] ?? ''; ?>" class="letter-input">
        </div>

        <div class="form-group">
            <label>Apellido Paterno</label>
            <input type="text" name="apellido_paterno" required value="<?php echo $data['apellido_paterno'] ?? ''; ?>" class="letter-input">
        </div>

        <div class="form-group">
            <label>Apellido Materno</label>
            <input type="text" name="apellido_materno" required value="<?php echo $data['apellido_materno'] ?? ''; ?>" class="letter-input">
        </div>

        <div class="form-group">
            <label>Teléfono (9 dígitos)</label>
            <input type="text" name="telefono" maxlength="9" pattern="\d{9}" title="Debe tener 9 números" value="<?php echo $data['telefono'] ?? ''; ?>" class="tel-input">
        </div>

        <div class="form-group">
            <label>Correo Electrónico</label>
            <input type="email" name="correo" value="<?php echo $data['correo'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label>Origen</label>
            <input type="text" name="origen" value="<?php echo $data['origen'] ?? 'captacion'; ?>">
        </div>

        <div class="form-group">
            <label>Presupuesto Aproximado</label>
            <div style="display: flex; gap: 0.5rem;">
                <select name="moneda" style="width: 80px;">
                    <option value="USD">$ USD</option>
                    <option value="PEN">S/ PEN</option>
                </select>
                <input type="number" step="100" name="presupuesto" placeholder="0.00" value="<?php echo $data['presupuesto'] ?? ''; ?>" class="numeric-input">
            </div>
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label>Interes</label>
            <input type="text" name="interes" placeholder="Ej: Lote residencial, financiacion, etc." value="<?php echo $data['interes'] ?? ''; ?>">
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label>Nota / Comentario Inicial</label>
            <textarea name="observacion" rows="3" maxlength="255" placeholder="Interesado en proyecto..."><?php echo $data['observacion'] ?? ''; ?></textarea>
        </div>

        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="reset" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
                Limpiar
            </button>
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.5rem;">
                <i class="fa-solid fa-user-plus"></i> Guardar Cliente
            </button>
        </div>
    </form>
</div>

<script src="<?php echo BASE_URL; ?>scripts/validations.js"></script>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
