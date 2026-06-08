<?php
require_once BASE_PATH . '/lib/Controller.php';
require_once BASE_PATH . '/lib/SimplePDF.php';
require_once BASE_PATH . '/models/Cliente.php';
require_once BASE_PATH . '/models/Proyecto.php';

class ReporteController extends Controller
{
    public function clientes(): void
    {
        $this->requireAuth();
        $clientes = (new Cliente())->all();

        $pdf = new SimplePDF('Reporte de Clientes - TecnoSoluciones S.A.', 'L');
        $meta = [
            ['label' => 'Generado', 'value' => date('d/m/Y H:i:s')],
            ['label' => 'Usuario', 'value' => $_SESSION['user']['name'] ?? 'Administrador'],
            ['label' => 'Total de clientes', 'value' => (string) count($clientes)],
        ];
        $columns = [
            ['label' => 'ID', 'width' => 36, 'align' => 'center'],
            ['label' => 'Cliente', 'width' => 205, 'align' => 'left'],
            ['label' => 'RUC', 'width' => 92, 'align' => 'center'],
            ['label' => 'Correo', 'width' => 220, 'align' => 'left'],
            ['label' => 'Telefono', 'width' => 95, 'align' => 'center'],
            ['label' => 'Estado', 'width' => 88, 'align' => 'center', 'type' => 'status'],
        ];
        $rows = [];
        foreach ($clientes as $c) {
            $rows[] = [
                $c['id'],
                $c['nombre'],
                $c['ruc'],
                $c['email'],
                $c['telefono'],
                $c['estado'],
            ];
        }

        $pdf->renderTableReport($meta, $columns, $rows, 'reporte_clientes.pdf');
    }

    public function proyectos(): void
    {
        $this->requireAuth();
        $proyectos = (new Proyecto())->all();

        $pdf = new SimplePDF('Reporte de Proyectos - TecnoSoluciones S.A.', 'L');
        $meta = [
            ['label' => 'Generado', 'value' => date('d/m/Y H:i:s')],
            ['label' => 'Usuario', 'value' => $_SESSION['user']['name'] ?? 'Administrador'],
            ['label' => 'Total de proyectos', 'value' => (string) count($proyectos)],
        ];
        $columns = [
            ['label' => 'ID', 'width' => 36, 'align' => 'center'],
            ['label' => 'Proyecto', 'width' => 210, 'align' => 'left'],
            ['label' => 'Cliente', 'width' => 185, 'align' => 'left'],
            ['label' => 'Estado', 'width' => 90, 'align' => 'center', 'type' => 'status'],
            ['label' => 'Inicio', 'width' => 75, 'align' => 'center'],
            ['label' => 'Fin', 'width' => 75, 'align' => 'center'],
            ['label' => 'Presupuesto', 'width' => 105, 'align' => 'right'],
        ];
        $rows = [];
        foreach ($proyectos as $p) {
            $rows[] = [
                $p['id'],
                $p['nombre'],
                $p['cliente_nombre'],
                $p['estado'],
                $p['fecha_inicio'],
                $p['fecha_fin'],
                'S/ ' . number_format((float) $p['presupuesto'], 2),
            ];
        }

        $pdf->renderTableReport($meta, $columns, $rows, 'reporte_proyectos.pdf');
    }
}
