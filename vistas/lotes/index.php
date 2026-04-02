<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Inventario de Lotes</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Gestiona los terrenos disponibles para la venta.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>lotes/agregar" class="btn btn-primary" style="gap: 8px;">
        <i class="fa-solid fa-plus"></i> Registrar Lote
    </a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Proyecto</th>
                <th>Ubicación</th>
                <th>MZ / Lote</th>
                <th>Área</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['lotes'] as $lote): ?>
                <tr>
                    <td style="font-weight: 500; color: white;"><?php echo $lote->proyecto; ?></td>
                    <td><i class="fa-solid fa-location-dot" style="margin-right: 5px; color: var(--text-muted);"></i> <?php echo $lote->ubicacion; ?></td>
                    <td><?php echo $lote->manzana . ' - ' . $lote->numero_lote; ?></td>
                    <td><?php echo $lote->area; ?> m²</td>
                    <td style="color: #10B981; font-weight: 600;"><?php echo $lote->moneda == 'PEN' ? 'S/' : '$'; ?><?php echo number_format($lote->precio, 2); ?></td>
                    <td style="font-weight: 700; color: <?php echo ($lote->estado == 'activo' || $lote->estado == 'disponible') ? '#10B981' : '#EF4444'; ?>;">
                        <?php echo strtoupper($lote->estado); ?>
                    </td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>lotes/ver/<?php echo $lote->id; ?>" class="btn" style="padding: 0.4rem; color: var(--text-muted);"><i class="fa-solid fa-eye"></i></a>
                        <a href="<?php echo BASE_URL; ?>lotes/editar/<?php echo $lote->id; ?>" class="btn" style="padding: 0.4rem; color: var(--text-muted);"><i class="fa-solid fa-pen-to-square"></i></a>
                        <?php if($lote->estado == 'activo' || $lote->estado == 'disponible'): ?>
                        <a href="<?php echo BASE_URL; ?>ventas/agregar/<?php echo $lote->id; ?>" class="btn" style="padding: 0.4rem; color: var(--accent);"><i class="fa-solid fa-file-contract"></i> Vender</a>
                        <?php endif; ?>
                        <form action="<?php echo BASE_URL; ?>lotes/eliminar/<?php echo $lote->id; ?>" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta propiedad?');">
                            <button type="submit" style="background:none; border:none; cursor:pointer; color: #EF4444; padding: 0.4rem;"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if(empty($data['lotes'])): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">No se encontraron lotes</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
