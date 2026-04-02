<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Gestión de Clientes</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Administra la base de datos de prospectos y clientes.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>clientes/agregar" class="btn btn-primary" style="gap: 8px;">
        <i class="fa-solid fa-plus"></i> Nuevo Cliente
    </a>
</div>

<?php if(isset($data['error'])): ?>
    <div style="background: rgba(239, 68, 68, 0.1); color: #EF4444; padding: 1rem; border-radius: 0.5rem; border: 1px solid rgba(239, 68, 68, 0.2); margin-bottom: 1.5rem; text-align: center;">
        <i class="fa-solid fa-circle-exclamation"></i> <?php echo $data['error']; ?>
    </div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Total Clientes</p>
        <h2 style="font-size: 1.5rem; margin-top: 5px;"><?php echo count($data['clientes']); ?></h2>
    </div>
    <div class="stat-card">
        <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Activos</p>
        <h2 style="font-size: 1.5rem; color: #10B981; margin-top: 5px;">-</h2>
    </div>
    <div class="stat-card">
        <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Prospectos Hoy</p>
        <h2 style="font-size: 1.5rem; color: var(--accent); margin-top: 5px;">-</h2>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>DNI</th>
                <th>Nombre Completo</th>
                <th>Teléfono</th>
                <th>Origen</th>
                <th>Presupuesto</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['clientes'] as $cliente): ?>
                <tr>
                    <td><?php echo $cliente->dni; ?></td>
                    <td style="font-weight: 500; color: white;"><?php echo $cliente->nombres . ' ' . $cliente->apellido_paterno; ?></td>
                    <td><?php echo $cliente->telefono; ?></td>
                    <td><span class="badge" style="background: rgba(129, 140, 248, 0.1); color: var(--accent);"><?php echo $cliente->origen; ?></span></td>
                    <td style="color: #10B981; font-weight: 600;">$<?php echo number_format($cliente->presupuesto, 2); ?></td>
                    <td style="font-weight: 700; color: <?php echo $cliente->estado == 'activo' ? '#10B981' : '#EF4444'; ?>;">
                        <?php echo strtoupper($cliente->estado); ?>
                    </td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>clientes/ver/<?php echo $cliente->id; ?>" class="btn" style="padding: 0.4rem; color: var(--text-muted);" title="Ver Detalle"><i class="fa-solid fa-eye"></i></a>
                        <a href="<?php echo BASE_URL; ?>clientes/editar/<?php echo $cliente->id; ?>" class="btn" style="padding: 0.4rem; color: var(--text-muted);" title="Editar"><i class="fa-solid fa-pen-to-square"></i></a>
                        <a href="<?php echo BASE_URL; ?>seguimientos/agregar/<?php echo $cliente->id; ?>" class="btn" style="padding: 0.4rem; color: var(--accent);" title="Seguimiento"><i class="fa-solid fa-clock-rotate-left"></i></a>
                        <form action="<?php echo BASE_URL; ?>clientes/eliminar/<?php echo $cliente->id; ?>" method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este cliente?');">
                            <button type="submit" class="btn" style="padding: 0.4rem; color: #EF4444; background: none; border: none; cursor: pointer;" title="Eliminar">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if(empty($data['clientes'])): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">No se encontraron clientes</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
