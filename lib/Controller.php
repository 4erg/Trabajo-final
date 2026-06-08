<?php
abstract class Controller
{
    protected function view(string $view, array $data = [], string $title = 'TecnoSoluciones S.A.'): void
    {
        extract($data);
        $pageTitle = $title;
        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/' . $view . '.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    protected function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $this->setFlash('error', 'Solicitud no válida. Intente nuevamente.');
            $this->redirect('index.php');
        }
    }
}
