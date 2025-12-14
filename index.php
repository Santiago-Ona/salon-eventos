<?php
require_once 'config/database.php';

$pageTitle = 'Inicio - Salón de Eventos';
$cssPath = 'assets/css/style.css';
$jsPath = 'assets/js/main.js';
$rootPath = '';

include 'includes/header.php';
?>

<div class="hero">
    <h1>🎊 Bienvenido a Salones de Eventos Premium</h1>
    <p>El lugar perfecto para tus celebraciones más especiales</p>
    <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['tipo_usuario'] === 'admin'): ?>
                <a href="admin/index.php" class="btn btn-primary">Ir al Panel de Administración</a>
            <?php else: ?>
                <a href="cliente/index.php" class="btn btn-primary">Ver Catálogo de Salones</a>
                <a href="cliente/mis_reservas.php" class="btn btn-success">Mis Reservas</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="auth/login.php" class="btn btn-primary">Iniciar Sesión</a>
            <a href="auth/register.php" class="btn btn-success">Registrarse</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>✨ ¿Por qué elegirnos?</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏛️</div>
                <h3>Espacios Elegantes</h3>
                <p>Salones diseñados para hacer de tu evento algo inolvidable</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎯</div>
                <h3>Reserva Fácil</h3>
                <p>Sistema de reservas en línea rápido y seguro</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">💎</div>
                <h3>Servicios Premium</h3>
                <p>Todo lo que necesitas para tu evento en un solo lugar</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📞</div>
                <h3>Atención 24/7</h3>
                <p>Estamos aquí para ayudarte en todo momento</p>
            </div>
        </div>
    </div>

    <?php
    // Mostrar algunos salones destacados
    $conn = getConnection();
    $query = "SELECT * FROM salones WHERE activo = 1 LIMIT 3";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0):
    ?>
    <div class="card">
        <div class="card-header">
            <h2>🌟 Salones Destacados</h2>
        </div>
        <div class="salones-grid">
            <?php while ($salon = $result->fetch_assoc()): ?>
                <div class="salon-card">
                    <div class="salon-image">
                        🏰
                    </div>
                    <div class="salon-body">
                        <h3><?php echo htmlspecialchars($salon['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($salon['descripcion'], 0, 100)) . '...'; ?></p>
                        <div class="salon-info">
                            <span class="info-badge">👥 <?php echo $salon['capacidad']; ?> personas</span>
                            <span class="info-badge">⏱️ Por hora</span>
                        </div>
                        <div class="precio">$<?php echo number_format($salon['precio_hora'], 2); ?></div>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['tipo_usuario'] === 'cliente'): ?>
                            <a href="cliente/salon_detalle.php?id=<?php echo $salon['id']; ?>" class="btn btn-primary" style="width: 100%;">Ver Detalles</a>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn btn-primary" style="width: 100%;">Iniciar Sesión para Reservar</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; $conn->close(); ?>
</div>

<?php include 'includes/footer.php'; ?>