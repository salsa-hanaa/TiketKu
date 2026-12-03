<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

/** Render e-ticket ke PDF (FR-049) menggunakan Dompdf. */
class ETicketPdfService
{
    /** @param list<array> $tickets hasil ETicketModel::withDetails() */
    public function render(array $tickets): string
    {
        $qr = service('qrcode');
        foreach ($tickets as &$t) {
            $t['qr'] = $qr->dataUri($t['qr_token'], 6);
        }
        unset($t);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('pdf/eticket', ['tickets' => $tickets]));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
