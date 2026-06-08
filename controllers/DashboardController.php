<?php
require_once BASE_PATH . '/lib/Controller.php';
require_once BASE_PATH . '/models/Cliente.php';
require_once BASE_PATH . '/models/Proyecto.php';

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $clienteModel = new Cliente();
        $proyectoModel = new Proyecto();

        $stats = [
            'clientes' => $clienteModel->countAll(),
            'proyectos' => $proyectoModel->countAll(),
            'enProceso' => $proyectoModel->countByEstado('En proceso'),
            'presupuesto' => $proyectoModel->totalPresupuesto(),
        ];

        $proyectos = array_slice($proyectoModel->all(), 0, 6);
        $estados = $proyectoModel->byEstado();

        $this->view('dashboard/index', compact('stats', 'proyectos', 'estados'), 'Panel principal');
    }
}
