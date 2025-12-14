<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $salon_id = intval($_POST['salon_id']);
    $fecha = $_POST['fecha'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];
    
    $conn = getConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM reservas 
                           WHERE salon_id = ? 
                           AND fecha_evento = ? 
                           AND estado IN ('pendiente', 'confirmada')
                           AND ((hora_inicio < ? AND hora_fin > ?) 
                                OR (hora_inicio < ? AND hora_fin > ?)
                                OR (hora_inicio >= ? AND hora_fin <= ?))");
    $stmt->bind_param("isssssss", $salon_id, $fecha, $hora_fin, $hora_inicio, $hora_fin, $hora_inicio, $hora_inicio, $hora_fin);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    $disponible = $result['total'] == 0;
    
    echo json_encode([
        'disponible' => $disponible,
        'mensaje' => $disponible ? 'El salón está disponible' : 'El salón no está disponible en ese horario'
    ]);
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['disponible' => false, 'mensaje' => 'Método no permitido']);
}
?>