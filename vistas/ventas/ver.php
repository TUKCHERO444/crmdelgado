<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Recibo de Venta #<?php echo $data['venta']->id; ?></h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($data['venta']->fecha_venta)); ?></p>
    </div>
    <div style="display: flex; gap: 10px;">
        <button onclick="window.print()" class="btn btn-primary" style="gap: 8px;">
            <i class="fa-solid fa-print"></i> Imprimir Recibo
        </button>
        <a href="<?php echo BASE_URL; ?>ventas" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
            <i class="fa-solid fa-arrow-left"></i> Volver a Ventas
        </a>
    </div>
</div>

<div class="table-container" style="padding: 3rem; max-width: 900px; margin: 0 auto; background: var(--bg-card);">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 3rem; border-bottom: 1px solid var(--border); padding-bottom: 2rem;">
        <div>
            <div class="logo" style="width: 48px; height: 48px; font-size: 1.5rem; margin-bottom: 10px;">D</div>
            <h2 style="font-size: 1.2rem; color: white;">CRM Delgado</h2>
            <p style="font-size: 0.8rem;">Inmobiliaria de Confianza</p>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted);">Asesor Asignado</div>
            <div style="color: white; font-weight: 600; font-size: 1rem;"><?php echo $data['venta']->asesor; ?></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 3rem;">
        <div>
            <h4 style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem; letter-spacing: 1px;">Datos del Cliente</h4>
            <div style="background: rgba(255,255,255,0.02); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border);">
                <div style="font-size: 1.1rem; color: white; font-weight: 600; margin-bottom: 5px;">
                    <?php echo $data['venta']->nombres . ' ' . $data['venta']->apellido_paterno; ?>
                </div>
                <div style="font-size: 0.85rem; color: var(--text-muted);">
                    DNI: <?php echo $data['venta']->dni; ?>
                </div>
            </div>
        </div>

        <div>
            <h4 style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem; letter-spacing: 1px;">Detalles del Lote</h4>
            <div style="background: rgba(255,255,255,0.02); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border);">
                <div style="font-size: 1.1rem; color: white; font-weight: 600; margin-bottom: 5px;">
                    Proyecto <?php echo $data['venta']->proyecto; ?>
                </div>
                <div style="font-size: 0.85rem; color: var(--text-muted);">
                    MZA <?php echo $data['venta']->manzana; ?> - Lote <?php echo $data['venta']->numero_lote; ?>
                </div>
                <div style="font-size: 0.8rem; color: var(--accent); margin-top: 5px;">
                    <?php echo $data['venta']->ubicacion; ?>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 3rem; background: rgba(0,0,0,0.1); border-radius: 1rem; overflow: hidden; border: 1px solid var(--border);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: rgba(255,255,255,0.02);">
                    <th style="padding: 1.5rem; text-align: left; font-size: 0.75rem;">CONCEPTO</th>
                    <th style="padding: 1.5rem; text-align: center; font-size: 0.75rem;">MÉTODO</th>
                    <th style="padding: 1.5rem; text-align: right; font-size: 0.75rem;">IMPORTE</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 1.5rem; color: white; border-top: 1px solid var(--border);">Venta Total de Terreno Inmobiliario</td>
                    <td style="padding: 1.5rem; text-align: center; border-top: 1px solid var(--border);"><span class="badge" style="background: rgba(79, 70, 229, 0.1); color: var(--accent);"><?php echo strtoupper($data['venta']->tipo_pago); ?></span></td>
                    <td style="padding: 1.5rem; text-align: right; color: white; font-weight: 600; border-top: 1px solid var(--border);"><?php echo ($data['venta']->moneda ?? 'USD') == 'PEN' ? 'S/' : '$'; ?><?php echo number_format($data['venta']->monto_total, 2); ?></td>
                </tr>
                <tr>
                    <td style="padding: 1.5rem; color: var(--text-muted); border-top: 1px solid var(--border);">Cuota Inicial Pagada</td>
                    <td style="padding: 1.5rem; text-align: center; border-top: 1px solid var(--border);">-</td>
                    <td style="padding: 1.5rem; text-align: right; color: #10B981; font-weight: 600; border-top: 1px solid var(--border);"><?php echo ($data['venta']->moneda ?? 'USD') == 'PEN' ? 'S/' : '$'; ?><?php echo number_format($data['venta']->cuota_inicial, 2); ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr style="background: rgba(16, 185, 129, 0.05);">
                    <td colspan="2" style="padding: 1.5rem; text-align: right; font-weight: 600; color: white;">SALDO RESTANTE</td>
                    <td style="padding: 1.5rem; text-align: right; color: #10B981; font-weight: 800; font-size: 1.2rem;"><?php echo ($data['venta']->moneda ?? 'USD') == 'PEN' ? 'S/' : '$'; ?><?php echo number_format($data['venta']->monto_total - $data['venta']->cuota_inicial, 2); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div style="margin-top: 4rem; display: flex; justify-content: center; opacity: 0.5;">
        <div style="text-align: center; border-top: 1px solid var(--text-muted); width: 250px; padding-top: 10px;">
            <p style="font-size: 0.75rem;">Firma del Asesor</p>
        </div>
    </div>
</div>

<style>
    @media print {
        .dashboard-container { display: block !important; padding: 0 !important; }
        .sidebar { display: none !important; }
        .page-header { display: none !important; }
        .main-content { margin-left: 0 !important; width: 100% !important; overflow: visible !important; }
        .table-container { box-shadow: none !important; border: 1px solid #eee !important; color: black !important; background: white !important; }
        .table-container * { color: black !important; }
        footer { display: none !important; }
    }
</style>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
