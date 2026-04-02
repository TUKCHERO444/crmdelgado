<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Registrar Venta</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Crea un nuevo contrato de venta entre cliente y lote.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>ventas" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
        <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
</div>

<div class="table-container" style="padding: 2.5rem; max-width: 800px;">
    <?php if(isset($data['error'])): ?>
        <div class="error-box">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo $data['error']; ?>
        </div>
    <?php endif; ?>
    <form action="<?php echo BASE_URL; ?>ventas/agregar" id="sale-form" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        
        <div class="form-group" style="grid-column: span 2;">
            <label for="cliente_search">Seleccionar Cliente</label>
            <div class="search-select-wrapper">
                <div class="search-select" id="cliente-search-select">
                    <input
                        type="text"
                        id="cliente_search"
                        placeholder="Buscar por DNI o nombre..."
                        autocomplete="off"
                        data-search-type="cliente"
                        required
                    >
                    <input type="hidden" name="id_cliente" id="id_cliente" value="<?php echo isset($data['selected_cliente_id']) ? $data['selected_cliente_id'] : ''; ?>">
                    <div class="search-select-dropdown" id="cliente_results"></div>
                </div>
                <a href="<?php echo BASE_URL; ?>clientes/agregar" class="btn search-side-btn">
                    <i class="fa-solid fa-user-plus"></i> Añadir Cliente
                </a>
            </div>
            <div id="cliente_data" class="hidden-data"
                 data-clientes='<?php echo htmlspecialchars(json_encode($data['clientes']), ENT_QUOTES, 'UTF-8'); ?>'></div>
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label for="lote_search">Seleccionar Lote Disponible</label>
            <div class="search-select-wrapper">
                <div class="search-select" id="lote-search-select">
                    <input
                        type="text"
                        id="lote_search"
                        placeholder="Buscar por proyecto, manzana o lote..."
                        autocomplete="off"
                        data-search-type="lote"
                        required
                    >
                    <input type="hidden" name="id_lote" id="id_lote" value="<?php echo isset($data['selected_lote_id']) ? $data['selected_lote_id'] : ''; ?>">
                    <div class="search-select-dropdown" id="lote_results"></div>
                </div>
                <a href="<?php echo BASE_URL; ?>lotes/agregar" class="btn search-side-btn">
                    <i class="fa-solid fa-map-location-dot"></i> Añadir Lote
                </a>
            </div>
            <div id="lote_data" class="hidden-data"
                 data-lotes='<?php echo htmlspecialchars(json_encode($data['lotes']), ENT_QUOTES, 'UTF-8'); ?>'
                 data-preselected-lote-id="<?php echo isset($data['preselected_lote_id']) ? $data['preselected_lote_id'] : ''; ?>"></div>
        </div>

        <div class="form-group">
            <label>Tipo de Pago</label>
            <select name="tipo_pago" required>
                <option value="Contado">Contado</option>
                <option value="Crédito Directo">Crédito Directo</option>
                <option value="Financiamiento Bancario">Financiamiento Bancario</option>
            </select>
        </div>

        <div class="form-group">
            <label>Monto Total</label>
            <div style="display: flex; gap: 0.5rem;">
                <select name="moneda" id="moneda" style="width: 80px;">
                    <option value="USD">$ USD</option>
                    <option value="PEN">S/ PEN</option>
                </select>
                <input type="number" step="0.01" min="0.01" name="monto_total" id="monto_total" required placeholder="0.00" class="numeric-input">
            </div>
        </div>

        <div class="form-group">
            <label>Cuota Inicial</label>
            <input type="number" step="0.01" min="0" name="cuota_inicial" id="cuota_inicial" required placeholder="0.00" class="numeric-input">
        </div>

        <div class="form-group">
            <label>Nombre del Asesor</label>
            <input type="text" name="asesor" required value="<?php echo $_SESSION['user_nombre']; ?>" class="letter-input">
        </div>

        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.5rem;">
                <i class="fa-solid fa-file-contract"></i> Registrar Venta
            </button>
        </div>
    </form>
</div>

<script src="<?php echo BASE_URL; ?>scripts/validations.js"></script>
<script src="<?php echo BASE_URL; ?>scripts/ventas.js"></script>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
