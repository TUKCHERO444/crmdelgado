<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Agregar Nuevo Lote</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Registra una nueva propiedad en el inventario.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>lotes" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
        <i class="fa-solid fa-arrow-left"></i> Volver al Inventario
    </a>
</div>

<div class="table-container" style="padding: 2.5rem; max-width: 800px;">
    <form action="<?php echo BASE_URL; ?>lotes/agregar" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="form-group" style="grid-column: span 2;">
            <label>Nombre del Proyecto</label>
            <input type="text" name="proyecto" required placeholder="Ej: Urbanización Bosques" class="letter-input">
        </div>
        
        <div class="form-group" style="grid-column: span 2;">
            <label>Ubicación Exacta</label>
            <input type="text" name="ubicacion" required placeholder="Ej: Av. Principal S/N">
        </div>

        <div class="form-group">
            <label>Manzana (MZ)</label>
            <input type="text" name="manzana" required placeholder="Ex: A">
        </div>

        <div class="form-group">
            <label>Número de Lote</label>
            <input type="text" name="numero_lote" required placeholder="Ex: 01" class="numeric-input">
        </div>

        <div class="form-group">
            <label>Área (m²)</label>
            <input type="number" step="0.01" min="1" name="area" required placeholder="Ex: 120" class="numeric-input">
        </div>

        <div class="form-group">
            <label>Precio total</label>
            <div style="display: flex; gap: 0.5rem;">
                <select name="moneda" style="width: 80px;">
                    <option value="USD">$ USD</option>
                    <option value="PEN">S/ PEN</option>
                </select>
                <input type="number" step="0.01" min="0.01" name="precio" required placeholder="0.00" class="numeric-input">
            </div>
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label>Observacion</label>
            <textarea name="observaciones" rows="3" maxlength="255" placeholder="Detalle adicional del lote (opcional)"></textarea>
        </div>

        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.5rem;">
                <i class="fa-solid fa-save"></i> Guardar Lote
            </button>
        </div>
    </form>
</div>

<script src="<?php echo BASE_URL; ?>scripts/validations.js"></script>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
