<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Services\ReportService;

/** Laporan PDF / Excel (PRD 4.8). */
class ReportController extends BaseController
{
    public function index()
    {
        [$type, $filters] = $this->params();
        return $this->render('admin/reports', [
            'title'   => 'Laporan',
            'types'   => ReportService::TYPES,
            'type'    => $type,
            'filters' => $filters,
            'report'  => service('reportService')->build($type, $filters, $this->user),
            'events'  => model(EventModel::class)->scopeFor($this->user)->orderBy('event_date', 'DESC')->findAll(),
        ]);
    }

    public function export(string $format)
    {
        [$type, $filters] = $this->params();
        $svc    = service('reportService');
        $report = $svc->build($type, $filters, $this->user);
        $name   = 'laporan-' . $type . '-' . date('Ymd-His');
        log_activity('report.export', "Ekspor laporan {$report['title']} ({$format})");

        if ($format === 'excel') {
            return $this->response->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                ->setHeader('Content-Disposition', "attachment; filename=\"{$name}.xlsx\"")->setBody($svc->toExcel($report, $filters));
        }
        return $this->response->setContentType('application/pdf')
            ->setHeader('Content-Disposition', "attachment; filename=\"{$name}.pdf\"")->setBody($svc->toPdf($report, $filters));
    }

    private function params(): array
    {
        $type = (string) ($this->request->getGet('type') ?: 'sales');
        $date = static fn ($v) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? $v : '';
        return [$type, [
            'event_id'  => (int) $this->request->getGet('event_id') ?: '',
            'date_from' => $date($this->request->getGet('date_from')),
            'date_to'   => $date($this->request->getGet('date_to')),
        ]];
    }
}
