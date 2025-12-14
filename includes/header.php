<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Salón de Eventos'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($cssPath) ? $cssPath : '../assets/css/style.css'; ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo isset($rootPath) ? $rootPath : '../'; ?>index.php" class="nav-brand">🎉 Salón de Eventos</a>
            <ul class="nav-menu">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['tipo_usuario'] === 'admin'): ?>
                        <li><a href="<?php echo isset($rootPath) ? $rootPath : '../'; ?>admin/index.php">Dashboard</a></li>
                        <li><a href="<?php echo isset($rootPath) ? $rootPath : '../'; ?>admin/salones.php">Salones</a></li>
                        <li><a href="<?php echo isset($rootPath) ? $rootPath : '../'; ?>admin/reservas.php">Reservas</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo isset($rootPath) ? $rootPath : '../'; ?>cliente/index.php">Catálogo</a></li>
                        <li><a href="<?php echo isset($rootPath) ? $rootPath : '../'; ?>cliente/mis_reservas.php">Mis Reservas</a></li>
                    <?php endif; ?>
                    <li><span style="color: var(--primary);">👤 <?php echo htmlspecialchars($_SESSION['nombre']); ?></span></li>
                    <li><a href="<?php echo isset($rootPath) ? $rootPath : '../'; ?>admin/logout.php" style="color: var(--danger);">Salir</a></li>
                <?php else: ?>
                    <li><a href="<?php echo isset($rootPath) ? $rootPath : ''; ?>index.php">Inicio</a></li>
                    <li><a href="<?php echo isset($rootPath) ? $rootPath : ''; ?>auth/login.php">Iniciar Sesión</a></li>
                    <li><a href="<?php echo isset($rootPath) ? $rootPath : ''; ?>auth/register.php">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>