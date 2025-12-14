<?php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

if (isAdmin()) {
    redirect('../admin/index.php');
}

if (!isset($_GET['salon_id'])) {
    redirect('index.php');
}

$conn = getConnection();
$salon_id = intval($_GET['salon_id']);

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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha_evento = $_POST['fecha_evento'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];
    $num_personas = intval($_POST['num_personas']);
    $observaciones = trim($_POST['observaciones']);
    $cliente_id = $_SESSION['user_id'];
    
    // Validaciones
    if (empty($fecha_evento) || empty($hora_inicio) || empty($hora_fin) || $num_personas < 1) {
        $error = 'Por favor completa todos los campos requeridos';
    } elseif ($num_personas > $salon['capacidad']) {
        $error = 'El número de personas excede la capacidad del salón (' . $salon['capacidad'] . ')';
    } elseif (strtotime($fecha_evento) < strtotime(date('Y-m-d'))) {
        $error = 'La fecha del evento no puede ser en el pasado';
    } elseif ($hora_inicio >= $hora_fin) {
        $error = 'La hora de inicio debe ser anterior a la hora de fin';
    } else {
        // Verificar disponibilidad
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM reservas 
                               WHERE salon_id = ? 
                               AND fecha_evento = ? 
                               AND estado IN ('pendiente', 'confirmada')
                               AND ((hora_inicio < ? AND hora_fin > ?) 
                                    OR (hora_inicio < ? AND hora_fin > ?)
                                    OR (hora_inicio >= ? AND hora_fin <= ?))");
        $stmt->bind_param("isssssss", $salon_id, $fecha_evento, $hora_fin, $hora_inicio, $hora_fin, $hora_inicio, $hora_inicio, $hora_fin);
        $stmt->execute();
        $disponibilidad = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($disponibilidad['total'] > 0) {
            $error = 'El salón no está disponible en el horario seleccionado';
        } else {
            // Crear reserva
            $stmt = $conn->prepare("INSERT INTO reservas (salon_id, cliente_id, fecha_evento, hora_inicio, hora_fin, num_personas, observaciones) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssis", $salon_id, $cliente_id, $fecha_evento, $hora_inicio, $hora_fin, $num_personas, $observaciones);
            
            if ($stmt->execute()) {
                $success = 'Reserva enviada exitosamente. El administrador la revisará pronto.';
            } else {
                $error = 'Error al procesar la reserva. Intenta nuevamente.';
            }
            $stmt->close();
        }
    }
}

$pageTitle = 'Reservar - ' . $salon['nombre'];
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <a href="salon_detalle.php?id=<?php echo $salon['id']; ?>" class="btn btn-primary btn-sm" style="margin-bottom: 1rem;">
            ← Volver al Salón
        </a>
        
        <div class="card-header">
            <h2>📅 Reservar: <?php echo htmlspecialchars($salon['nombre']); ?></h2>
        </div>
        
        <div style="background: var(--light); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <p style="margin: 0;"><strong>Capacidad:</strong> <?php echo $salon['capacidad']; ?> personas</p>
            <p style="margin: 0.5rem 0 0 0;"><strong>Precio:</strong> $<?php echo number_format($salon['precio_hora'], 2); ?> por hora</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
                <div style="margin-top: 1rem;">
                    <a href="mis_reservas.php" class="btn btn-primary">Ver Mis Reservas</a>
                    <a href="index.php" class="btn btn-success">Volver al Catálogo</a>
                </div>
            </div>
        <?php else: ?>
            <form method="POST" action="" id="reservaForm">
                <div class="form-group">
                    <label for="fecha_evento">Fecha del Evento *</label>
                    <input type="date" id="fecha_evento" name="fecha_evento" class="form-control" required
                           min="<?php echo date('Y-m-d'); ?>"
                           value="<?php echo isset($_POST['fecha_evento']) ? $_POST['fecha_evento'] : ''; ?>">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="hora_inicio">Hora de Inicio *</label>
                        <input type="time" id="hora_inicio" name="hora_inicio" class="form-control" required
                               value="<?php echo isset($_POST['hora_inicio']) ? $_POST['hora_inicio'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="hora_fin">Hora de Fin *</label>
                        <input type="time" id="hora_fin" name="hora_fin" class="form-control" required
                               value="<?php echo isset($_POST['hora_fin']) ? $_POST['hora_fin'] : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="num_personas">Número de Personas *</label>
                    <input type="number" id="num_personas" name="num_personas" class="form-control" required
                           min="1" max="<?php echo $salon['capacidad']; ?>"
                           value="<?php echo isset($_POST['num_personas']) ? $_POST['num_personas'] : ''; ?>">
                    <small style="color: #6b7280;">Capacidad máxima: <?php echo $salon['capacidad']; ?> personas</small>
                </div>
                
                <div class="form-group">
                    <label for="observaciones">Observaciones o Solicitudes Especiales</label>
                    <textarea id="observaciones" name="observaciones" class="form-control" rows="4"><?php echo isset($_POST['observaciones']) ? htmlspecialchars($_POST['observaciones']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-success" style="width: 100%; font-size: 1.1rem;">
                    ✅ Enviar Solicitud de Reserva
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>