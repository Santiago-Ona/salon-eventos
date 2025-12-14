<?php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

if (isAdmin()) {
    redirect('../admin/index.php');
}

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$conn = getConnection();
$salon_id = intval($_GET['id']);

// Obtener detalles del salón
$stmt = $conn->prepare("SELECT * FROM salones WHERE id = ? AND activo = 1");
$stmt->bind_param("i", $salon_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect('index.php');
}

$salon = $result->fetch_assoc();
$stmt->close();

$pageTitle = $salon['nombre'];
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <a href="index.php" class="btn btn-primary btn-sm" style="margin-bottom: 1rem;">← Volver al Catálogo</a>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1rem;">
            <div class="salon-image" style="height: 300px; border-radius: 12px;">
                🏰
            </div>
            
            <div>
                <h1 style="margin-bottom: 1rem;"><?php echo htmlspecialchars($salon['nombre']); ?></h1>
                
                <div class="precio" style="margin: 1rem 0;">
                    $<?php echo number_format($salon['precio_hora'], 2); ?> / hora
                </div>
                
                <div class="salon-info" style="margin: 1.5rem 0;">
                    <span class="info-badge" style="font-size: 1rem; padding: 0.5rem 1rem;">
                        👥 Capacidad: <?php echo $salon['capacidad']; ?> personas
                    </span>
                </div>
                
                <a href="reservar.php?salon_id=<?php echo $salon['id']; ?>" class="btn btn-success" style="width: 100%; font-size: 1.1rem;">
                    📅 Reservar Ahora
                </a>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2>📝 Descripción</h2>
        </div>
        <p style="line-height: 1.8; font-size: 1.1rem;">
            <?php echo nl2br(htmlspecialchars($salon['descripcion'])); ?>
        </p>
    </div>
    
    <?php if ($salon['servicios']): ?>
        <div class="card">
            <div class="card-header">
                <h2>✨ Servicios Incluidos</h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                <?php 
                $servicios = explode(',', $salon['servicios']);
                foreach ($servicios as $servicio): 
                ?>
                    <div style="background: var(--light); padding: 1rem; border-radius: 8px; text-align: center;">
                        <span style="font-size: 2rem;">✓</span>
                        <p style="margin-top: 0.5rem; font-weight: 600;">
                            <?php echo htmlspecialchars(trim($servicio)); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <div class="card" style="background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white;">
        <h2 style="color: white; margin-bottom: 1rem;">🎉 ¿Listo para reservar?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">
            Reserva este increíble espacio para tu próximo evento. El proceso es rápido y sencillo.
        </p>
        <a href="reservar.php?salon_id=<?php echo $salon['id']; ?>" class="btn" style="background: white; color: var(--primary);">
            Hacer mi Reserva →
        </a>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>