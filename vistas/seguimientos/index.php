<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Seguimiento de Clientes</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Registro de interacciones y próximas acciones con prospectos.</p>
    </div>
</div>

<div class="table-container" style="background: transparent; border: none;">
    <div style="display: grid; gap: 1rem;">
        <?php foreach($data['seguimientos'] as $seguimiento): ?>
            <div style="background: var(--bg-card); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border); display: grid; grid-template-columns: 100px 1fr 200px 50px; gap: 1.5rem; align-items: start;">
                <div style="text-align: center; border-right: 1px solid var(--border); padding-right: 1.5rem;">
                    <div style="font-size: 1.5rem; font-weight: 700; color: white;"><?php echo date('d', strtotime($seguimiento->fecha)); ?></div>
                    <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted);"><?php echo date('M Y', strtotime($seguimiento->fecha)); ?></div>
                    <div style="font-size: 0.7rem; color: var(--accent); margin-top: 8px; font-weight: 600; text-transform: uppercase;"><?php echo $seguimiento->tipo; ?></div>
                </div>
                
                <div style="flex-grow: 1;">
                    <div style="font-weight: 600; font-size: 1.1rem; color: white; margin-bottom: 5px;">
                        <?php echo $seguimiento->nombres . ' ' . $seguimiento->apellido_paterno; ?>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.5; background: rgba(0,0,0,0.2); padding: 10px; border-radius: 8px;">
                        <?php echo $seguimiento->comentario; ?>
                    </p>
                </div>
                
                <div style="background: rgba(79, 70, 229, 0.05); padding: 1rem; border-radius: 0.75rem; border: 1px dashed var(--border);">
                    <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 8px;">Próxima Acción</div>
                    <div style="font-weight: 600; color: var(--accent); font-size: 0.85rem; margin-bottom: 5px;">
                        <i class="fa-solid fa-calendar-check"></i> <?php echo $seguimiento->proxima_accion; ?>
                    </div>
                    <div style="font-size: 0.8rem; color: white;">
                        <?php echo date('d/m/Y H:i', strtotime($seguimiento->fecha_proxima_accion)); ?>
                    </div>
                </div>

                <div style="display: flex; justify-content: center; align-items: center; align-self: center;">
                    <form action="<?php echo BASE_URL; ?>seguimientos/eliminar/<?php echo $seguimiento->id; ?>" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este seguimiento?');">
                        <button type="submit" class="btn" style="padding: 0.6rem; color: #EF4444; background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.1); cursor: pointer;" title="Eliminar Seguimiento">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($data['seguimientos'])): ?>
            <div style="text-align: center; padding: 4rem; background: var(--bg-card); border-radius: 1rem; border: 1px dashed var(--border);">
                <i class="fa-solid fa-clock-rotate-left" style="font-size: 3rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted);">No hay seguimientos registrados todavía.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
