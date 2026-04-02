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
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom scrollbar for a premium look -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>estilos/forms.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="header">
                <div class="logo">D</div>
                <h3>CRM Delgado</h3>
            </div>
            <nav class="nav-list">
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>clientes" class="nav-link"><i class="fa-solid fa-users"></i> Clientes</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>lotes" class="nav-link"><i class="fa-solid fa-map-location-dot"></i> Lotes</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>ventas" class="nav-link"><i class="fa-solid fa-cart-shopping"></i> Ventas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>seguimientos" class="nav-link"><i class="fa-solid fa-clock-rotate-left"></i> Seguimiento</a>
                </li>
            </nav>
            <div class="user-info" style="margin-top: auto; padding: 1rem; background: rgba(0,0,0,0.2); border-radius: 0.5rem;">
                <p style="color: white; font-weight: 600;"><?php echo $_SESSION['user_nombre'] ?? 'Invitado'; ?></p>
                <p style="font-size: 0.7rem; text-transform: uppercase;"><?php echo $_SESSION['user_rol'] ?? ''; ?></p>
                <a href="<?php echo BASE_URL; ?>usuarios/logout" style="color: var(--accent); font-size: 0.8rem; margin-top: 5px; display: block;">Salir <i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </aside>
        <main class="main-content">
            <div class="content-body">
