<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;"><?php echo $data['cliente']->nombres . ' ' . $data['cliente']->apellido_paterno; ?></h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Perfil completo del cliente y línea de tiempo.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?php echo BASE_URL; ?>clientes/editar/<?php echo $data['cliente']->id; ?>" class="btn" style="background: rgba(255,255,255,0.05); color: white;">
            <i class="fa-solid fa-pen-to-square"></i> Editar Cliente
        </a>
        <a href="<?php echo BASE_URL; ?>seguimientos/agregar/<?php echo $data['cliente']->id; ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Añadir Seguimiento
        </a>
        <a href="<?php echo BASE_URL; ?>clientes" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem; align-items: start;">
    <!-- Info Card -->
    <div class="stat-card">
        <h3 style="font-size: 1rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Información Personal</h3>
        <div style="display: grid; gap: 1rem;">
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Nombres</p>
                <p style="color: white; font-weight: 500;"><?php echo $data['cliente']->nombres; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Apellido Paterno</p>
                <p style="color: white; font-weight: 500;"><?php echo $data['cliente']->apellido_paterno; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Apellido Materno</p>
                <p style="color: white; font-weight: 500;"><?php echo $data['cliente']->apellido_materno; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">DNI</p>
                <p style="color: white; font-weight: 500;"><?php echo $data['cliente']->dni; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Email</p>
                <p style="color: white; font-weight: 500;"><?php echo $data['cliente']->correo; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Teléfono</p>
                <p style="color: white; font-weight: 500; font-size: 1.1rem; color: var(--accent);"><?php echo $data['cliente']->telefono; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Origen</p>
                <p style="color: white; font-weight: 500;"><?php echo $data['cliente']->origen; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Interes</p>
                <p style="color: white; font-weight: 500;"><?php echo !empty($data['cliente']->interes) ? $data['cliente']->interes : '-'; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Observacion</p>
                <p style="color: white; font-weight: 500;"><?php echo !empty($data['cliente']->observacion) ? $data['cliente']->observacion : '-'; ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Presupuesto</p>
                <p style="color: #10B981; font-weight: 600; font-size: 1.2rem;">$<?php echo number_format($data['cliente']->presupuesto, 2); ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Registrado el</p>
                <p style="color: var(--text-muted); font-size: 0.85rem;"><?php echo date('d/m/Y', strtotime($data['cliente']->fecha_registro)); ?></p>
            </div>
            <div>
                <p style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted);">Estado</p>
                <p style="font-weight: 700; color: <?php echo $data['cliente']->estado == 'activo' ? '#10B981' : '#EF4444'; ?>;">
                    <?php echo strtoupper($data['cliente']->estado); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Activity Feed -->
    <div class="table-container" style="padding: 2rem;">
        <h3 style="font-size: 1rem; margin-bottom: 1.5rem;">Historial de Seguimiento</h3>
        <?php if(!empty($data['seguimientos'])): ?>
            <div style="display: grid; gap: 1rem;">
                <?php foreach($data['seguimientos'] as $seguimiento): ?>
                    <div style="background: rgba(0,0,0,0.2); border: 1px solid var(--border); border-radius: 0.75rem; padding: 1rem;">
                        <div style="display: flex; justify-content: space-between; gap: 1rem; margin-bottom: 0.6rem;">
                            <span style="font-size: 0.78rem; color: var(--accent); text-transform: uppercase; font-weight: 600;">
                                <?php echo $seguimiento->tipo; ?>
                            </span>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">
                                <?php echo date('d/m/Y H:i', strtotime($seguimiento->fecha)); ?>
                            </span>
                        </div>
                        <p style="color: var(--text-main); margin-bottom: 0.8rem; line-height: 1.45;">
                            <?php echo $seguimiento->comentario; ?>
                        </p>
                        <div style="font-size: 0.82rem; color: var(--text-muted);">
                            Proxima accion: <strong style="color: var(--accent);"><?php echo $seguimiento->proxima_accion; ?></strong>
                            - <?php echo date('d/m/Y H:i', strtotime($seguimiento->fecha_proxima_accion)); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted); text-align: center; padding: 3rem;">
                Usa el boton "Anadir Seguimiento" para registrar la primera interaccion con este cliente.
            </p>
        <?php endif; ?>
    </div>
</div>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
