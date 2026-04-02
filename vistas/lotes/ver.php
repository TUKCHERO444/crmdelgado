<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Lote: <?php echo $data['lote']->manzana; ?> - <?php echo $data['lote']->numero_lote; ?></h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);"><?php echo $data['lote']->proyecto; ?></p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?php echo BASE_URL; ?>lotes/editar/<?php echo $data['lote']->id; ?>" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square"></i> Editar Lote
        </a>
        <a href="<?php echo BASE_URL; ?>lotes" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
            <i class="fa-solid fa-arrow-left"></i> Volver al Inventario
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: start;">
    <div class="table-container" style="padding: 2rem;">
        <h3 style="font-size: 1rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">Especificaciones Técnicas</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <p style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 5px;">Ubicación</p>
                <p style="color: white; font-weight: 500; font-size: 1rem;"><i class="fa-solid fa-location-dot" style="color: var(--accent); margin-right: 8px;"></i> <?php echo $data['lote']->ubicacion; ?></p>
            </div>
            
            <div>
                <p style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 5px;">Área del Terreno</p>
                <p style="color: white; font-weight: 500; font-size: 1.1rem;"><?php echo $data['lote']->area; ?> m²</p>
            </div>

            <div>
                <p style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 5px;">Precio de Lista</p>
                <p style="color: #10B981; font-weight: 700; font-size: 1.5rem;"><?php echo ($data['lote']->moneda ?? 'USD') == 'PEN' ? 'S/' : '$'; ?><?php echo number_format($data['lote']->precio, 2); ?></p>
            </div>

            <div>
                <p style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 5px;">Estado Actual</p>
                <p style="font-size: 0.95rem; font-weight: 700; color: <?php echo ($data['lote']->estado == 'activo' || $data['lote']->estado == 'disponible') ? '#10B981' : '#EF4444'; ?>;">
                    <?php echo strtoupper($data['lote']->estado); ?>
                </p>
            </div>
        </div>

        <div style="margin-top: 2rem;">
            <p style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px;">Observaciones Adicionales</p>
            <div style="background: rgba(0,0,0,0.2); padding: 1.5rem; border-radius: 0.75rem; color: var(--text-muted); min-height: 100px;">
                <?php echo !empty($data['lote']->observaciones) ? $data['lote']->observaciones : 'Sin observaciones registradas.'; ?>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <h3 style="font-size: 1rem; margin-bottom: 1.5rem;">Acciones Rápidas</h3>
        <div style="display: grid; gap: 1rem;">
            <?php if($data['lote']->estado == 'activo' || $data['lote']->estado == 'disponible'): ?>
                <a href="<?php echo BASE_URL; ?>ventas/agregar/<?php echo $data['lote']->id; ?>" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fa-solid fa-file-contract"></i> Registrar Venta
                </a>
            <?php endif; ?>
            <button onclick="window.print()" class="btn" style="width: 100%; justify-content: center; background: rgba(255,255,255,0.05); color: white;">
                <i class="fa-solid fa-print"></i> Imprimir Ficha
            </button>
        </div>
    </div>
</div>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
