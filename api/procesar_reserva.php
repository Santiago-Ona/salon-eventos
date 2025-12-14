<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $salon_id = intval($_POST['salon_id']);
    $fecha_evento = $_POST['fecha_evento'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];
    $num_personas = intval($_POST['num_personas']);
    $observaciones = trim($_POST['observaciones']);
    $cliente_id = $_SESSION['user_id'];
    
    $conn = getConnection();
    
    // Verificar disponibilidad nuevamente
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
        echo json_encode(['success' => false, 'mensaje' => 'El salón no está disponible']);
        exit;
    }
    
    // Crear reserva
    $stmt = $conn->prepare("INSERT INTO reservas (salon_id, cliente_id, fecha_evento, hora_inicio, hora_fin, num_personas, observaciones) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssis", $salon_id, $cliente_id, $fecha_evento, $hora_inicio, $hora_fin, $num_personas, $observaciones);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'mensaje' => 'Reserva creada exitosamente']);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Error al crear la reserva']);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'mensaje' => 'Acceso no autorizado']);
}
?>