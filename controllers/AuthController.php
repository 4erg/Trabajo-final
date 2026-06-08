<?php
require_once BASE_PATH . '/lib/Controller.php';
require_once BASE_PATH . '/models/User.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('index.php?controller=dashboard&action=index');
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                $this->setFlash('success', 'Bienvenido al sistema.');
                $this->redirect('index.php?controller=dashboard&action=index');
            }

            $error = 'Correo o contraseña incorrectos.';
        }

        $csrf = $this->csrfToken();
        $this->view('auth/login', compact('csrf', 'error'), 'Iniciar sesión');
    }

    public function register(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($name === '' || $email === '' || strlen($password) < 6) {
                $error = 'Complete todos los campos. La contraseña debe tener mínimo 6 caracteres.';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'El correo ya está registrado.';
            } else {
                $this->userModel->create($name, $email, $password);
                $this->setFlash('success', 'Usuario registrado correctamente. Ahora puede iniciar sesión.');
                $this->redirect('index.php?controller=auth&action=login');
            }
        }

        $csrf = $this->csrfToken();
        $this->view('auth/register', compact('csrf', 'error'), 'Registro de usuario');
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}
