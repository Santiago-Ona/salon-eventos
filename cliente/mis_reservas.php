<?php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

if (isAdmin()) {
    redirect('../admin/index.php');
}

$conn = getConnection();
$cliente_id = $_SESSION['user_id'];

// Obtener reservas del cliente
$stmt = $conn->prepare("SELECT r.*, s.nombre as salon_nombre, s.precio_hora 
                        FROM reservas r 
                        JOIN salones s ON r.salon_id = s.id 
                        WHERE r.cliente_id = ? 
                        ORDER BY r.fecha_evento DESC, r.hora_inicio DESC");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$reservas = $stmt->get_result();
$stmt->close();

$pageTitle = 'Mis Reservas';
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>📋 Mis Reservas</h2>
        </div>
        <p>Aquí puedes ver el estado de todas tus reservas</p>
        <a href="index.php" class="btn btn-primary">➕ Nueva Reserva</a>
    </div>
    
    <?php if ($reservas && $reservas->num_rows > 0): ?>
        <?php while ($reserva = $reservas->fetch_assoc()): ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h3 style="margin-bottom: 0.5rem;">
                            🏛️ <?php echo htmlspecialchars($reserva['salon_nombre']); ?>
                        </h3>
                        <span class="badge badge-<?php echo $reserva['estado']; ?>">
                            <?php 
                            $estados = [
                                'pendiente' => '⏳ Pendiente',
                                'confirmada' => '✅ Confirmada',
                                'rechazada' => '❌ Rechazada',
                                'cancelada' => '🚫 Cancelada'
                            ];
                            echo $estados[$reserva['estado']];
                            ?>
                        </span>
                    </div>
                    <div style="text-align: right; color: #6b7280; font-size: 0.875rem;">
                        Solicitada: <?php echo date('d/m/Y', strtotime($reserva['fecha_reserva'])); ?>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin: 1.5rem 0;">
                    <div>
                        <strong style="color: var(--primary);">📅 Fecha del Evento</strong>
                        <p style="margin: 0.5rem 0 0 0; font-size: 1.1rem;">
                            <?php echo date('d/m/Y', strtotime($reserva['fecha_evento'])); ?>
                        </p>
                    </div>
                    
                    <div>
                        <strong style="color: var(--primary);">⏰ Horario</strong>
                        <p style="margin: 0.5rem 0 0 0; font-size: 1.1rem;">
                            <?php echo date('H:i', strtotime($reserva['hora_inicio'])); ?> - 
                            <?php echo date('H:i', strtotime($reserva['hora_fin'])); ?>
                        </p>
                    </div>
                    
                    <div>
                        <strong style="color: var(--primary);">👥 Personas</strong>
                        <p style="margin: 0.5rem 0 0 0; font-size: 1.1rem;">
                            <?php echo $reserva['num_personas']; ?> invitados
                        </p>
                    </div>
                    
                    <div>
                        <strong style="color: var(--primary);">💰 Precio/Hora</strong>
                        <p style="margin: 0.5rem 0 0 0; font-size: 1.1rem;">
                            $<?php echo number_format($reserva['precio_hora'], 2); ?>
                        </p>
                    </div>
                </div>
                
                <?php if ($reserva['observaciones']): ?>
                    <div style="background: var(--light); padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                        <strong style="color: var(--dark);">📝 Observaciones:</strong>
                        <p style="margin: 0.5rem 0 0 0;">
                            <?php echo nl2br(htmlspecialchars($reserva['observaciones'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
                
                <?php if ($reserva['estado'] === 'pendiente'): ?>
                    <div class="alert alert-warning" style="margin-top: 1rem;">
                        ⏳ Tu reserva está siendo revisada por el administrador. Te notificaremos cuando sea procesada.
                    </div>
                <?php elseif ($reserva['estado'] === 'confirmada'): ?>
                    <div class="alert alert-success" style="margin-top: 1rem;">
                        ✅ ¡Tu reserva ha sido confirmada! Nos vemos el <?php echo date('d/m/Y', strtotime($reserva['fecha_evento'])); ?>
                    </div>
                <?php elseif ($reserva['estado'] === 'rechazada'): ?>
                    <div class="alert alert-danger" style="margin-top: 1rem;">
                        ❌ Lo sentimos, esta reserva fue rechazada. Puedes intentar con otra fecha u otro salón.
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <div style="text-align: center; padding: 3rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📋</div>
                <h3>No tienes reservas aún</h3>
                <p style="color: #6b7280; margin: 1rem 0 2rem 0;">
                    Explora nuestro catálogo y haz tu primera reserva
                </p>
                <a href="index.php" class="btn btn-primary">Ver Salones Disponibles</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>