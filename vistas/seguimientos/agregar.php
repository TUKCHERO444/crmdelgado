<?php require APPROOT . '/vistas/inc/header.php'; ?>

<div class="page-header">
    <div>
        <h1 style="font-size: 1.5rem; color: white;">Nueva Interacción de Seguimiento</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted);">Registra los avances con el cliente.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>clientes" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">
        <i class="fa-solid fa-arrow-left"></i> Volver a Clientes
    </a>
</div>

<div class="table-container" style="padding: 2.5rem; max-width: 800px;">
    <form action="<?php echo BASE_URL; ?>seguimientos/agregar" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        
        <input type="hidden" name="id_cliente" value="<?php echo $data['id_cliente']; ?>">

        <div class="form-group">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">Tipo de Contacto</label>
            <select name="tipo" style="width: 100%; padding: 0.75rem; background: var(--bg-main); border: 1px solid var(--border); border-radius: 0.5rem; color: white; outline: none;">
                <option value="Llamada">Llamada Telefónica</option>
                <option value="WhatsApp">WhatsApp</option>
                <option value="Reunión Presencial">Reunión Presencial</option>
                <option value="Correo">Correo Electrónico</option>
                <option value="Visita a Campo">Visita a Campo</option>
            </select>
        </div>

        <div class="form-group">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">Fecha de Hoy</label>
            <input type="datetime-local" name="fecha" value="<?php echo date('Y-m-d\TH:i'); ?>" style="width: 100%; padding: 0.75rem; background: var(--bg-main); border: 1px solid var(--border); border-radius: 0.5rem; color: white; outline: none;">
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">Comentarios / Resultados</label>
            <textarea name="comentario" required rows="4" placeholder="Escribe aquí los detalles de la interacción..." style="width: 100%; padding: 0.75rem; background: var(--bg-main); border: 1px solid var(--border); border-radius: 0.5rem; color: white; outline: none; resize: none;"></textarea>
        </div>

        <div class="form-group">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">Próxima Acción Predictiva</label>
            <select name="proxima_accion" style="width: 100%; padding: 0.75rem; background: var(--bg-main); border: 1px solid var(--border); border-radius: 0.5rem; color: white; outline: none;">
                <option value="Volver a Llamar">Volver a Llamar</option>
                <option value="Programar Visita">Programar Visita</option>
                <option value="Enviar Cotización">Enviar Cotización</option>
                <option value="Cierre de Venta">Cierre de Venta (Firma)</option>
            </select>
        </div>

        <div class="form-group">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">Fecha Proxima Accion</label>
            <input type="date" name="fecha_proxima_accion" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" style="width: 100%; padding: 0.75rem; background: var(--bg-main); border: 1px solid var(--border); border-radius: 0.5rem; color: white; outline: none;">
        </div>

        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.5rem;">
                <i class="fa-solid fa-calendar-plus"></i> Registrar Seguimiento
            </button>
        </div>
    </form>
</div>

<?php require APPROOT . '/vistas/inc/footer.php'; ?>
