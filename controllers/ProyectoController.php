<?php
require_once BASE_PATH . '/lib/Controller.php';
require_once BASE_PATH . '/models/Proyecto.php';
require_once BASE_PATH . '/models/Cliente.php';

class ProyectoController extends Controller
{
    private Proyecto $proyectoModel;
    private Cliente $clienteModel;

    public function __construct()
    {
        $this->proyectoModel = new Proyecto();
        $this->clienteModel = new Cliente();
    }

    public function index(): void
    {
        $this->requireAuth();
        $proyectos = $this->proyectoModel->all();
        $csrf = $this->csrfToken();
        $this->view('proyectos/index', compact('proyectos', 'csrf'), 'Gestión de proyectos');
    }

    public function create(): void
    {
        $this->requireAuth();
        $proyecto = null;
        $clientes = $this->clienteModel->active();
        $csrf = $this->csrfToken();
        $this->view('proyectos/form', compact('proyecto', 'clientes', 'csrf'), 'Nuevo proyecto');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $this->proyectoModel->create($_POST);
        $this->setFlash('success', 'Proyecto registrado correctamente.');
        $this->redirect('index.php?controller=proyecto&action=index');
    }

    public function edit(): void
    {
        $this->requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $proyecto = $this->proyectoModel->find($id);
        if (!$proyecto) {
            $this->setFlash('error', 'Proyecto no encontrado.');
            $this->redirect('index.php?controller=proyecto&action=index');
        }
        $clientes = $this->clienteModel->active();
        $csrf = $this->csrfToken();
        $this->view('proyectos/form', compact('proyecto', 'clientes', 'csrf'), 'Editar proyecto');
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $this->proyectoModel->update($id, $_POST);
        $this->setFlash('success', 'Proyecto actualizado correctamente.');
        $this->redirect('index.php?controller=proyecto&action=index');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $this->proyectoModel->delete($id);
        $this->setFlash('success', 'Proyecto eliminado correctamente.');
        $this->redirect('index.php?controller=proyecto&action=index');
    }
}
