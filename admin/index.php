<?php
require_once '../config/database.php';

// Verificar que sea administrador
if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

$conn = getConnection();

// Obtener estadísticas
$stats = [];

// Total de salones
$result = $conn->query("SELECT COUNT(*) as total FROM salones WHERE activo = 1");
$stats['salones'] = $result->fetch_assoc()['total'];

// Total de reservas pendientes
$result = $conn->query("SELECT COUNT(*) as total FROM reservas WHERE estado = 'pendiente'");
$stats['pendientes'] = $result->fetch_assoc()['total'];

// Total de reservas confirmadas
$result = $conn->query("SELECT COUNT(*) as total FROM reservas WHERE estado = 'confirmada'");
$stats['confirmadas'] = $result->fetch_assoc()['total'];

// Total de clientes
$result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo_usuario = 'cliente'");
$stats['clientes'] = $result->fetch_assoc()['total'];

// Últimas reservas
$query = "SELECT r.*, s.nombre as salon_nombre, u.nombre as cliente_nombre, u.email as cliente_email 
          FROM reservas r 
          JOIN salones s ON r.salon_id = s.id 
          JOIN usuarios u ON r.cliente_id = u.id 
          ORDER BY r.fecha_reserva DESC LIMIT 5";
$reservas_recientes = $conn->query($query);

$pageTitle = 'Panel de Administración';
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>📊 Panel de Administración</h2>
        </div>
        <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></p>
    </div>
    
    <!-- Estadísticas -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div style="font-size: 3rem;">🏛️</div>
            <h3 style="color: white; margin: 1rem 0;">Salones Activos</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin: 0;"><?php echo $stats['salones']; ?></p>
        </div>
        
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <div style="font-size: 3rem;">⏳</div>
            <h3 style="color: white; margin: 1rem 0;">Reservas Pendientes</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin: 0;"><?php echo $stats['pendientes']; ?></p>
        </div>
        
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <div style="font-size: 3rem;">✅</div>
            <h3 style="color: white; margin: 1rem 0;">Reservas Confirmadas</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin: 0;"><?php echo $stats['confirmadas']; ?></p>
        </div>
        
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
            <div style="font-size: 3rem;">👥</div>
            <h3 style="color: white; margin: 1rem 0;">Clientes Registrados</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin: 0;"><?php echo $stats['clientes']; ?></p>
        </div>
    </div>
    
    <!-- Accesos rápidos -->
    <div class="card">
        <div class="card-header">
            <h2>⚡ Accesos Rápidos</h2>
        </div>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="salones.php" class="btn btn-primary">📋 Gestionar Salones</a>
            <a href="reservas.php" class="btn btn-success">📅 Ver Todas las Reservas</a>
            <a href="salones.php#nuevo" class="btn btn-warning">➕ Agregar Nuevo Salón</a>
        </div>
    </div>
    
    <!-- Últimas reservas -->
    <div class="card">
        <div class="card-header">
            <h2>🕒 Últimas Reservas</h2>
        </div>
        <?php if ($reservas_recientes && $reservas_recientes->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Salón</th>
                        <th>Fecha Evento</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($reserva = $reservas_recientes->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $reserva['id']; ?></td>
                            <td><?php echo htmlspecialchars($reserva['cliente_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($reserva['salon_nombre']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($reserva['fecha_evento'])); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $reserva['estado']; ?>">
                                    <?php echo ucfirst($reserva['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="reservas.php#reserva-<?php echo $reserva['id']; ?>" class="btn btn-primary btn-sm">Ver</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #6b7280; padding: 2rem;">No hay reservas recientes</p>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>