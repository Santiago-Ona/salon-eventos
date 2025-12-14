<?php
require_once '../config/database.php';

// Si ya está logueado, redirigir
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('../admin/index.php');
    } else {
        redirect('../cliente/index.php');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Por favor, completa todos los campos';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT id, nombre, email, password, tipo_usuario FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nombre'] = $user['nombre'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['tipo_usuario'] = $user['tipo_usuario'];
                
                if ($user['tipo_usuario'] === 'admin') {
                    redirect('../admin/index.php');
                } else {
                    redirect('../cliente/index.php');
                }
            } else {
                $error = 'Contraseña incorrecta';
            }
        } else {
            $error = 'Usuario no encontrado';
        }
        
        $stmt->close();
        $conn->close();
    }
}

$pageTitle = 'Iniciar Sesión';
$cssPath = '../assets/css/style.css';
$jsPath = '../assets/js/main.js';
$rootPath = '../';
include '../includes/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 500px; margin: 3rem auto;">
        <div class="card-header">
            <h2>🔐 Iniciar Sesión</h2>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" id="loginForm">
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" class="form-control" required 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Iniciar Sesión</button>
        </form>
        
        <div style="margin-top: 1.5rem; text-align: center;">
            <p>¿No tienes cuenta? <a href="register.php" style="color: var(--primary); font-weight: 600;">Regístrate aquí</a></p>
        </div>
        
        <div style="margin-top: 1rem; padding: 1rem; background: var(--light); border-radius: 8px;">
            <p style="font-size: 0.875rem; margin-bottom: 0.5rem;"><strong>Credenciales de prueba:</strong></p>
            <p style="font-size: 0.875rem; margin: 0;">👨‍💼 Admin: admin@salon.com / password123</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>