<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?> | <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>estilos/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div class="auth-container">
        <header class="header">
            <div class="logo">D</div>
            <h1>Acceso al Portal</h1>
            <p>Introduce tus credenciales para acceder al CRM Delgado.</p>
        </header>

        <?php if(isset($data['error'])): ?>
            <div style="background: rgba(239, 68, 68, 0.1); color: #EF4444; padding: 1rem; border-radius: 0.5rem; border: 1px solid rgba(239, 68, 68, 0.2); margin-bottom: 1.5rem; text-align: center; font-size: 0.85rem;">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $data['error']; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>usuarios/login" method="POST">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">Nombre de Usuario</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-user" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" name="nombre" required style="width: 100%; padding: 0.75rem 1rem 0.75rem 2.75rem; background: var(--bg-main); border: 1px solid var(--border); border-radius: 0.75rem; color: white; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">Contraseña</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-lock" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="password" name="clave" required style="width: 100%; padding: 0.75rem 1rem 0.75rem 2.75rem; background: var(--bg-main); border: 1px solid var(--border); border-radius: 0.75rem; color: white; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; border-radius: 0.75rem; font-size: 1rem; display: flex; justify-content: center; gap: 0.5rem;">
                Iniciar Sesión <i class="fa-solid fa-chevron-right"></i>
            </button>
        </form>

        <footer class="auth-footer">
            &copy; <?php echo date('Y'); ?> CRM Delgado. Todos los derechos reservados.
        </footer>
    </div>
</body>
</html>
