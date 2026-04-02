<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Panel de Control</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Resumen general de las actividades del CRM.</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Clientes Registrados</p>
                <h2 style="font-size: 2rem; margin-top: 5px;"><?php echo $data['stats']['total_clientes']; ?></h2>
                <p style="font-size: 0.7rem; color: #10B981; margin-top: 5px;"><i class="fa-solid fa-arrow-up"></i> Base de datos activa</p>
            </div>
            <div style="width: 48px; height: 48px; background: rgba(79, 70, 229, 0.1); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; color: var(--accent);">
                <i class="fa-solid fa-users-line" style="font-size: 1.5rem;"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Valor en Ventas</p>
                <h2 style="font-size: 1.8rem; margin-top: 5px;">$<?php echo number_format($data['stats']['total_ventas'], 2); ?></h2>
                <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 5px;">Acumulado total</p>
            </div>
            <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; color: #10B981;">
                <i class="fa-solid fa-sack-dollar" style="font-size: 1.5rem;"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Lotes Vendidos</p>
                <h2 style="font-size: 2rem; margin-top: 5px;"><?php echo $data['stats']['lotes_vendidos']; ?></h2>
                <p style="font-size: 0.7rem; color: #F59E0B; margin-top: 5px;">Quedan <?php echo $data['stats']['lotes_disponibles']; ?> unidades</p>
            </div>
            <div style="width: 48px; height: 48px; background: rgba(245, 158, 11, 0.1); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; color: #F59E0B;">
                <i class="fa-solid fa-building-circle-check" style="font-size: 1.5rem;"></i>
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <div class="table-container" style="padding: 1.5rem;">
        <h3 style="font-size: 1rem; margin-bottom: 1.5rem; display: flex; align-items: center;">
            <i class="fa-solid fa-clock-rotate-left" style="margin-right: 10px; color: var(--accent);"></i> Actividad Reciente
        </h3>
        
        <?php if(!empty($data['actividad'])): ?>
            <?php foreach($data['actividad'] as $act): ?>
                <div style="display: flex; padding: 10px; border-bottom: 1px solid var(--border); align-items: center; gap: 15px;">
                    <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                        <i class="fa-solid fa-comment-dots"></i>
                    </div>
                    <div style="flex-grow: 1;">
                        <div style="font-weight: 500; font-size: 0.9rem; color: white;"><?php echo $act->nombres . ' ' . $act->apellido_paterno; ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo $act->comentario; ?></div>
                    </div>
                    <div style="font-size: 0.7rem; color: var(--text-muted);">
                        <?php echo date('d M', strtotime($act->fecha)); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No hay actividades registradas recientemente</p>
        <?php endif; ?>
    </div>

    <div class="table-container" style="padding: 1.5rem;">
        <h3 style="font-size: 1rem; margin-bottom: 1.5rem; display: flex; align-items: center;">
            <i class="fa-solid fa-calendar-check" style="margin-right: 10px; color: #F59E0B;"></i> Tareas Pendientes
        </h3>
        
        <?php if(!empty($data['tareas'])): ?>
            <?php foreach($data['tareas'] as $tarea): ?>
                <div style="padding: 12px; border: 1px dashed var(--border); border-radius: 8px; margin-bottom: 10px; background: rgba(245, 158, 11, 0.05);">
                    <div style="font-weight: 600; font-size: 0.85rem; color: var(--accent);">
                        <?php echo $tarea->proxima_accion; ?>
                    </div>
                    <div style="font-size: 0.8rem; color: white; margin-top: 4px;">
                        <?php echo $tarea->nombres; ?>
                    </div>
                    <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 4px;">
                         <i class="fa-solid fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($tarea->fecha_proxima_accion)); ?>
                     </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--text-muted); text-align: center; padding: 2rem;">Todo en orden</p>
        <?php endif; ?>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>scripts/dashboard.js"></script>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
