<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

final class PDFGeneratorService
{
    private Dompdf $dompdf;

    public function __construct()
    {
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isRemoteEnabled', true);
        $this->dompdf = new Dompdf($options);
    }

    public function generarReporteMantenimiento(array $data): string
    {
        $html = $this->renderizarVistaPDF($data);
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        return $this->dompdf->output();
    }

    private function renderizarVistaPDF(array $data): string
    {
        extract($data); // $reporte, $actividades, $mediciones, $repuestos, $checklist
        ob_start();
        include __DIR__ . '/../../../views/mantenimientos/reporte_pdf.php';
        return ob_get_clean();
    }
}