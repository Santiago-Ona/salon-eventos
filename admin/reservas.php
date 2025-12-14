<?php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

$conn = getConnection();
$mensaje = '';
$tipo_mensaje = '';

// Cambiar estado de reserva
if (isset($_GET['estado']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $nuevo_estado = $_GET['estado'];
    
    if (in_array($nuevo_estado, ['confirmada', 'rechazada', 'cancelada'])) {
        $stmt = $conn->prepare("UPDATE reservas SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $nuevo_estado, $id);
        
        if ($stmt->execute()) {
            $mensaje = 'Estado de reserva actualizado';
            $tipo_mensaje = 'success';
        } else {
            $mensaje = 'Error al actualizar el estado';
            $tipo_mensaje = 'danger';
        }
        $stmt->close();
    }
}

// Obtener todas las reservas
$query = "SELECT r.*, s.nombre as salon_nombre, u.nombre as cliente_nombre, u.email as cliente_email, u.telefono as cliente_telefono 
          FROM reservas r 
          JOIN salones s ON r.salon_id = s.id 
          JOIN usuarios u ON r.cliente_id = u.id 
          ORDER BY r.fecha_evento DESC, r.hora_inicio DESC";
$reservas = $conn->query($query);

$pageTitle = 'Gestión de Reservas';
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>📅 Gestión de Reservas</h2>
        </div>
        
        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        
        <p>Administra todas las reservas de los salones</p>
    </div>
    
    <?php if ($reservas && $reservas->num_rows > 0): ?>
        <?php while ($reserva = $reservas->fetch_assoc()): ?>
            <div class="card" id="reserva-<?php echo $reserva['id']; ?>">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div>
                        <h3 style="margin-bottom: 0.5rem;">
                            Reserva #<?php echo $reserva['id']; ?> - <?php echo htmlspecialchars($reserva['salon_nombre']); ?>
                        </h3>
                        <span class="badge badge-<?php echo $reserva['estado']; ?>">
                            <?php echo ucfirst($reserva['estado']); ?>
                        </span>
                    </div>
                    <div style="text-align: right; color: #6b7280; font-size: 0.875rem;">
                        Fecha de solicitud: <?php echo date('d/m/Y H:i', strtotime($reserva['fecha_reserva'])); ?>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 1.5rem 0;">
                    <div>
                        <h4 style="color: var(--primary); margin-bottom: 0.5rem;">👤 Información del Cliente</h4>
                        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($reserva['cliente_nombre']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($reserva['cliente_email']); ?></p>
                        <p><strong>Teléfono:</strong> <?php echo $reserva['cliente_telefono'] ? htmlspecialchars($reserva['cliente_telefono']) : 'No proporcionado'; ?></p>
                    </div>
                    
                    <div>
                        <h4 style="color: var(--primary); margin-bottom: 0.5rem;">📅 Detalles del Evento</h4>
                        <p><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($reserva['fecha_evento'])); ?></p>
                        <p><strong>Horario:</strong> <?php echo date('H:i', strtotime($reserva['hora_inicio'])); ?> - <?php echo date('H:i', strtotime($reserva['hora_fin'])); ?></p>
                        <p><strong>Número de personas:</strong> <?php echo $reserva['num_personas']; ?></p>
                    </div>
                </div>
                
                <?php if ($reserva['observaciones']): ?>
                    <div style="background: var(--light); padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                        <h4 style="margin-bottom: 0.5rem;">📝 Observaciones</h4>
                        <p style="margin: 0;"><?php echo nl2br(htmlspecialchars($reserva['observaciones'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($reserva['estado'] === 'pendiente'): ?>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <a href="?id=<?php echo $reserva['id']; ?>&estado=confirmada" 
                           class="btn btn-success"
                           onclick="return confirm('¿Confirmar esta reserva?')">
                            ✅ Confirmar Reserva
                        </a>
                        <a href="?id=<?php echo $reserva['id']; ?>&estado=rechazada" 
                           class="btn btn-danger"
                           onclick="return confirm('¿Rechazar esta reserva?')">
                            ❌ Rechazar Reserva
                        </a>
                    </div>
                <?php elseif ($reserva['estado'] === 'confirmada'): ?>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <a href="?id=<?php echo $reserva['id']; ?>&estado=cancelada" 
                           class="btn btn-warning"
                           onclick="return confirm('¿Cancelar esta reserva?')">
                            🚫 Cancelar Reserva
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <p style="text-align: center; color: #6b7280; padding: 2rem;">No hay reservas registradas</p>
        </div>
    <?php endif; ?>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>