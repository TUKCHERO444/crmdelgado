<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Registro de Ventas</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Historial de transacciones de lotes y terrenos.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>ventas/agregar" class="btn btn-primary" style="gap: 8px;">
        <i class="fa-solid fa-cart-plus"></i> Nueva Venta
    </a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Proyecto / Lote</th>
                <th>Monto Total</th>
                <th>Cuota Inicial</th>
                <th>Asesor</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['ventas'] as $venta): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($venta->fecha_venta)); ?></td>
                    <td style="font-weight: 500; color: white;"><?php echo $venta->nombres . ' ' . $venta->apellido_paterno; ?></td>
                    <td>
                        <div style="font-size: 0.85rem;"><?php echo $venta->proyecto; ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">MZ <?php echo $venta->manzana; ?> - Lote <?php echo $venta->numero_lote; ?></div>
                    </td>
                    <td style="color: #10B981; font-weight: 600;"><?php echo ($venta->moneda ?? 'USD') == 'PEN' ? 'S/' : '$'; ?><?php echo number_format($venta->monto_total, 2); ?></td>
                    <td><?php echo ($venta->moneda ?? 'USD') == 'PEN' ? 'S/' : '$'; ?><?php echo number_format($venta->cuota_inicial, 2); ?></td>
                    <td><span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-muted);"><?php echo $venta->asesor; ?></span></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>ventas/ver/<?php echo $venta->id; ?>" class="btn" style="padding: 0.4rem; color: var(--text-muted);"><i class="fa-solid fa-file-invoice-dollar"></i></a>
                        <form action="<?php echo BASE_URL; ?>ventas/eliminar/<?php echo $venta->id; ?>" method="POST" style="display:inline;" onsubmit="return confirm('¿Deseas anular esta venta? El lote volverá a estar disponible.');">
                            <button type="submit" style="background:none; border:none; cursor:pointer; color: #EF4444; padding: 0.4rem;"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if(empty($data['ventas'])): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">No hay ventas registradas</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
