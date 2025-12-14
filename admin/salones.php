<?php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

$conn = getConnection();
$mensaje = '';
$tipo_mensaje = '';

// Procesar formulario de crear/editar salón
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $capacidad = intval($_POST['capacidad']);
        $precio_hora = floatval($_POST['precio_hora']);
        $servicios = trim($_POST['servicios']);
        
        if ($_POST['accion'] === 'crear') {
            $stmt = $conn->prepare("INSERT INTO salones (nombre, descripcion, capacidad, precio_hora, servicios) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssids", $nombre, $descripcion, $capacidad, $precio_hora, $servicios);
            
            if ($stmt->execute()) {
                $mensaje = 'Salón creado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear el salón';
                $tipo_mensaje = 'danger';
            }
            $stmt->close();
            
        } elseif ($_POST['accion'] === 'editar') {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("UPDATE salones SET nombre = ?, descripcion = ?, capacidad = ?, precio_hora = ?, servicios = ? WHERE id = ?");
            $stmt->bind_param("ssidsi", $nombre, $descripcion, $capacidad, $precio_hora, $servicios, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Salón actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el salón';
                $tipo_mensaje = 'danger';
            }
            $stmt->close();
        }
    }
}

// Cambiar estado del salón (activar/desactivar)
if (isset($_GET['toggle']) && isset($_GET['estado'])) {
    $id = intval($_GET['toggle']);
    $nuevo_estado = $_GET['estado'] === '1' ? 0 : 1;
    $stmt = $conn->prepare("UPDATE salones SET activo = ? WHERE id = ?");
    $stmt->bind_param("ii", $nuevo_estado, $id);
    
    if ($stmt->execute()) {
        $mensaje = $nuevo_estado ? 'Salón activado' : 'Salón desactivado';
        $tipo_mensaje = 'success';
    }
    $stmt->close();
}

// Eliminar salón
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM salones WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $mensaje = 'Salón eliminado exitosamente';
        $tipo_mensaje = 'success';
    } else {
        $mensaje = 'Error al eliminar el salón';
        $tipo_mensaje = 'danger';
    }
    $stmt->close();
}

// Obtener salón para editar
$salon_editar = null;
if (isset($_GET['editar'])) {
    $id = intval($_GET['editar']);
    $stmt = $conn->prepare("SELECT * FROM salones WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $salon_editar = $result->fetch_assoc();
    $stmt->close();
}

// Obtener todos los salones
$salones = $conn->query("SELECT * FROM salones ORDER BY id DESC");

$pageTitle = 'Gestión de Salones';
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>🏛️ Gestión de Salones</h2>
        </div>
        
        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        
        <a href="#nuevo" class="btn btn-primary">➕ Agregar Nuevo Salón</a>
    </div>
    
    <!-- Lista de salones -->
    <div class="card">
        <div class="card-header">
            <h2>📋 Lista de Salones</h2>
        </div>
        
        <?php if ($salones && $salones->num_rows > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Capacidad</th>
                        <th>Precio/Hora</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($salon = $salones->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $salon['id']; ?></td>
                            <td><?php echo htmlspecialchars($salon['nombre']); ?></td>
                            <td>👥 <?php echo $salon['capacidad']; ?></td>
                            <td>$<?php echo number_format($salon['precio_hora'], 2); ?></td>
                            <td>
                                <?php if ($salon['activo']): ?>
                                    <span class="badge badge-confirmada">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-cancelada">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?editar=<?php echo $salon['id']; ?>#editar" class="btn btn-warning btn-sm">✏️ Editar</a>
                                <a href="?toggle=<?php echo $salon['id']; ?>&estado=<?php echo $salon['activo']; ?>" 
                                   class="btn btn-primary btn-sm"
                                   onclick="return confirm('¿Cambiar estado del salón?')">
                                    <?php echo $salon['activo'] ? '🔴 Desactivar' : '🟢 Activar'; ?>
                                </a>
                                <a href="?eliminar=<?php echo $salon['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Estás seguro de eliminar este salón?')">
                                    🗑️ Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #6b7280; padding: 2rem;">No hay salones registrados</p>
        <?php endif; ?>
    </div>
    
    <!-- Formulario para crear/editar salón -->
    <div class="card" id="<?php echo $salon_editar ? 'editar' : 'nuevo'; ?>">
        <div class="card-header">
            <h2><?php echo $salon_editar ? '✏️ Editar Salón' : '➕ Nuevo Salón'; ?></h2>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="accion" value="<?php echo $salon_editar ? 'editar' : 'crear'; ?>">
            <?php if ($salon_editar): ?>
                <input type="hidden" name="id" value="<?php echo $salon_editar['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="nombre">Nombre del Salón *</label>
                <input type="text" id="nombre" name="nombre" class="form-control" required
                       value="<?php echo $salon_editar ? htmlspecialchars($salon_editar['nombre']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción *</label>
                <textarea id="descripcion" name="descripcion" class="form-control" required><?php echo $salon_editar ? htmlspecialchars($salon_editar['descripcion']) : ''; ?></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="capacidad">Capacidad (personas) *</label>
                    <input type="number" id="capacidad" name="capacidad" class="form-control" required min="1"
                           value="<?php echo $salon_editar ? $salon_editar['capacidad'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="precio_hora">Precio por Hora ($) *</label>
                    <input type="number" id="precio_hora" name="precio_hora" class="form-control" required min="0" step="0.01"
                           value="<?php echo $salon_editar ? $salon_editar['precio_hora'] : ''; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="servicios">Servicios (separados por coma)</label>
                <input type="text" id="servicios" name="servicios" class="form-control" 
                       placeholder="WiFi,Aire Acondicionado,Proyector,Audio,Catering"
                       value="<?php echo $salon_editar ? htmlspecialchars($salon_editar['servicios']) : ''; ?>">
                <small style="color: #6b7280;">Ejemplo: WiFi,Aire Acondicionado,Proyector,Audio</small>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <?php echo $salon_editar ? '💾 Actualizar Salón' : '➕ Crear Salón'; ?>
                </button>
                <?php if ($salon_editar): ?>
                    <a href="salones.php" class="btn btn-danger">❌ Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>