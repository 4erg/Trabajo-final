<?php
require_once BASE_PATH . '/lib/Controller.php';
require_once BASE_PATH . '/models/Cliente.php';

class ClienteController extends Controller
{
    private Cliente $clienteModel;

    public function __construct()
    {
        $this->clienteModel = new Cliente();
    }

    public function index(): void
    {
        $this->requireAuth();
        $clientes = $this->clienteModel->all();
        $csrf = $this->csrfToken();
        $this->view('clientes/index', compact('clientes', 'csrf'), 'Gestión de clientes');
    }

    public function create(): void
    {
        $this->requireAuth();
        $cliente = null;
        $csrf = $this->csrfToken();
        $this->view('clientes/form', compact('cliente', 'csrf'), 'Nuevo cliente');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $this->clienteModel->create($_POST);
        $this->setFlash('success', 'Cliente registrado correctamente.');
        $this->redirect('index.php?controller=cliente&action=index');
    }

    public function edit(): void
    {
        $this->requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $cliente = $this->clienteModel->find($id);
        if (!$cliente) {
            $this->setFlash('error', 'Cliente no encontrado.');
            $this->redirect('index.php?controller=cliente&action=index');
        }
        $csrf = $this->csrfToken();
        $this->view('clientes/form', compact('cliente', 'csrf'), 'Editar cliente');
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $this->clienteModel->update($id, $_POST);
        $this->setFlash('success', 'Cliente actualizado correctamente.');
        $this->redirect('index.php?controller=cliente&action=index');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $this->clienteModel->delete($id);
        $this->setFlash('success', 'Cliente eliminado correctamente.');
        $this->redirect('index.php?controller=cliente&action=index');
    }
}
