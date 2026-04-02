<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Editar Lote: MZ <?php echo $data['lote']->manzana; ?> Lote <?php echo $data['lote']->numero_lote; ?></h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Actualiza los detalles técnicos o comerciales de la propiedad.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>lotes" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
        <i class="fa-solid fa-arrow-left"></i> Cancelar
    </a>
</div>

<div class="table-container" style="padding: 2.5rem; max-width: 800px;">
    <form action="<?php echo BASE_URL; ?>lotes/editar/<?php echo $data['lote']->id; ?>" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="form-group" style="grid-column: span 2;">
            <label>Nombre del Proyecto</label>
            <input type="text" name="proyecto" required value="<?php echo $data['lote']->proyecto; ?>" class="letter-input">
        </div>
        
        <div class="form-group" style="grid-column: span 2;">
            <label>Ubicación Exacta</label>
            <input type="text" name="ubicacion" required value="<?php echo $data['lote']->ubicacion; ?>">
        </div>

        <div class="form-group">
            <label>Manzana (MZ)</label>
            <input type="text" name="manzana" required value="<?php echo $data['lote']->manzana; ?>">
        </div>

        <div class="form-group">
            <label>Número de Lote</label>
            <input type="text" name="numero_lote" required value="<?php echo $data['lote']->numero_lote; ?>" class="numeric-input">
        </div>

        <div class="form-group">
            <label>Área (m²)</label>
            <input type="number" step="0.01" min="1" name="area" required value="<?php echo $data['lote']->area; ?>" class="numeric-input">
        </div>

        <div class="form-group">
            <label>Precio total</label>
            <div style="display: flex; gap: 0.5rem;">
                <select name="moneda" style="width: 80px;">
                    <option value="USD" <?php echo ($data['lote']->moneda ?? 'USD') == 'USD' ? 'selected' : ''; ?>>$ USD</option>
                    <option value="PEN" <?php echo ($data['lote']->moneda ?? 'USD') == 'PEN' ? 'selected' : ''; ?>>S/ PEN</option>
                </select>
                <input type="number" step="0.01" min="0.01" name="precio" required value="<?php echo $data['lote']->precio; ?>" class="numeric-input">
            </div>
        </div>

        <div class="form-group">
            <label>Estado</label>
            <select name="estado" required>
                <option value="activo" <?php echo ($data['lote']->estado == 'activo') ? 'selected' : ''; ?>>Activo</option>
                <option value="vendido" <?php echo ($data['lote']->estado == 'vendido') ? 'selected' : ''; ?>>Vendido</option>
            </select>
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label>Observacion</label>
            <textarea name="observaciones" rows="3" maxlength="255"><?php echo $data['lote']->observaciones ?? ''; ?></textarea>
        </div>

        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.5rem;">
                <i class="fa-solid fa-save"></i> Actualizar Lote
            </button>
        </div>
    </form>
</div>

<script src="<?php echo BASE_URL; ?>scripts/validations.js"></script>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
