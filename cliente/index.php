<?php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

if (isAdmin()) {
    redirect('../admin/index.php');
}

$conn = getConnection();

// Obtener todos los salones activos
$salones = $conn->query("SELECT * FROM salones WHERE activo = 1 ORDER BY nombre");

$pageTitle = 'Catálogo de Salones';
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>🏛️ Catálogo de Salones Disponibles</h2>
        </div>
        <p>Explora nuestros espacios y encuentra el salón perfecto para tu evento</p>
    </div>
    
    <?php if ($salones && $salones->num_rows > 0): ?>
        <div class="salones-grid">
            <?php while ($salon = $salones->fetch_assoc()): ?>
                <div class="salon-card">
                    <div class="salon-image">
                        🏰
                    </div>
                    <div class="salon-body">
                        <h3><?php echo htmlspecialchars($salon['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($salon['descripcion'], 0, 120)) . '...'; ?></p>
                        
                        <div class="salon-info">
                            <span class="info-badge">👥 Capacidad: <?php echo $salon['capacidad']; ?></span>
                            <span class="info-badge">⏱️ Por hora</span>
                        </div>
                        
                        <?php if ($salon['servicios']): ?>
                            <div style="margin: 1rem 0;">
                                <strong style="font-size: 0.875rem; color: var(--dark);">Servicios:</strong>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.5rem;">
                                    <?php 
                                    $servicios = explode(',', $salon['servicios']);
                                    foreach (array_slice($servicios, 0, 3) as $servicio): 
                                    ?>
                                        <span class="info-badge">✓ <?php echo htmlspecialchars(trim($servicio)); ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($servicios) > 3): ?>
                                        <span class="info-badge">+<?php echo count($servicios) - 3; ?> más</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="precio">$<?php echo number_format($salon['precio_hora'], 2); ?> / hora</div>
                        
                        <a href="salon_detalle.php?id=<?php echo $salon['id']; ?>" class="btn btn-primary" style="width: 100%;">
                            Ver Detalles y Reservar
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="card">
            <p style="text-align: center; color: #6b7280; padding: 2rem;">
                No hay salones disponibles en este momento
            </p>
        </div>
    <?php endif; ?>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>