<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/** Laporan (PRD 4.8) + statistik dashboard. Data dibatasi sesuai kewenangan user. */
class ReportService
{
    public const TYPES = [
        'events'     => 'Daftar Acara',
        'sales'      => 'Penjualan Tiket',
        'payments'   => 'Transaksi Pembayaran',
        'revenue'    => 'Pendapatan per Acara',
        'categories' => 'Penjualan per Kategori Tiket',
        'attendees'  => 'Daftar Peserta',
        'attendance' => 'Kehadiran Peserta',
    ];

    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    protected function scope($builder, array $user, string $eventAlias = 'e')
    {
        if ($user['role'] === 'organizer') {
            $builder->where("{$eventAlias}.organizer_id", $user['id']);
        }
        return $builder;
    }

    protected function applyFilters($b, array $f, string $dateCol, string $eventCol = 'e.id')
    {
        if (! empty($f['event_id'])) {
            $b->where($eventCol, (int) $f['event_id']);
        }
        if (! empty($f['date_from'])) {
            $b->where("{$dateCol} >=", $f['date_from'] . ' 00:00:00');
        }
        if (! empty($f['date_to'])) {
            $b->where("{$dateCol} <=", $f['date_to'] . ' 23:59:59');
        }
        return $b;
    }

    /** @return array{title:string, columns:list<string>, rows:list<list<mixed>>, money:list<int>, totals:?list<mixed>} */
    public function build(string $type, array $filters, array $user): array
    {
        if (! isset(self::TYPES[$type])) {
            $type = 'sales';
        }
        $title = self::TYPES[$type];
        $money = [];
        $totals = null;

        switch ($type) {
            case 'events':
                $b = $this->db->table('events e')
                    ->select('e.event_name, c.category_name, u.name AS organizer, e.event_date, e.venue, e.status,
                        COALESCE(SUM(t.quota),0) AS quota, COALESCE(SUM(t.sold_qty),0) AS sold', false)
                    ->join('event_categories c', 'c.id = e.category_id', 'left')
                    ->join('users u', 'u.id = e.organizer_id', 'left')
                    ->join('ticket_categories t', 't.event_id = e.id AND t.deleted_at IS NULL', 'left')
                    ->where('e.deleted_at', null)->groupBy('e.id')->orderBy('e.event_date', 'DESC');
                $this->applyFilters($this->scope($b, $user), $filters, 'e.event_date');
                $columns = ['Nama Acara', 'Kategori', 'Organizer', 'Tanggal', 'Lokasi', 'Status', 'Kuota', 'Terjual'];
                $rows = array_map(static fn ($r) => [$r['event_name'], $r['category_name'], $r['organizer'], tgl_indo($r['event_date']), $r['venue'], ucfirst($r['status']), (int) $r['quota'], (int) $r['sold']], $b->get()->getResultArray());
                break;

            case 'sales':
                $b = $this->db->table('bookings b')
                    ->select('b.booking_code, b.paid_at, e.event_name, b.customer_name, SUM(i.quantity) AS qty, b.subtotal, b.admin_fee, b.total_amount', false)
                    ->join('events e', 'e.id = b.event_id')
                    ->join('booking_items i', 'i.booking_id = b.id')
                    ->where('b.status', 'paid')->groupBy('b.id')->orderBy('b.paid_at', 'DESC');
                $this->applyFilters($this->scope($b, $user), $filters, 'b.paid_at');
                $columns = ['Kode Booking', 'Tanggal Bayar', 'Acara', 'Pemesan', 'Jumlah Tiket', 'Subtotal', 'Biaya Admin', 'Total'];
                $money = [5, 6, 7];
                $data = $b->get()->getResultArray();
                $rows = array_map(static fn ($r) => [$r['booking_code'], tgl_jam($r['paid_at']), $r['event_name'], $r['customer_name'], (int) $r['qty'], (float) $r['subtotal'], (float) $r['admin_fee'], (float) $r['total_amount']], $data);
                $totals = ['TOTAL', '', '', '', array_sum(array_column($rows, 4)), array_sum(array_column($rows, 5)), array_sum(array_column($rows, 6)), array_sum(array_column($rows, 7))];
                break;

            case 'payments':
                $b = $this->db->table('payments p')
                    ->select('p.payment_reference, b.booking_code, e.event_name, p.payment_method, p.amount, p.payment_status, p.created_at, p.paid_at')
                    ->join('bookings b', 'b.id = p.booking_id')
                    ->join('events e', 'e.id = b.event_id')
                    ->orderBy('p.created_at', 'DESC');
                $this->applyFilters($this->scope($b, $user), $filters, 'p.created_at');
                $columns = ['Referensi', 'Kode Booking', 'Acara', 'Metode', 'Nominal', 'Status', 'Dibuat', 'Dibayar'];
                $money = [4];
                $rows = array_map(static fn ($r) => [$r['payment_reference'], $r['booking_code'], $r['event_name'], $r['payment_method'], (float) $r['amount'], ucfirst($r['payment_status']), tgl_jam($r['created_at']), tgl_jam($r['paid_at'])], $b->get()->getResultArray());
                break;

            case 'revenue':
                $b = $this->db->table('events e')
                    ->select("e.event_name, e.event_date, COUNT(DISTINCT b.id) AS trx,
                        COALESCE(SUM(b.subtotal),0) AS gross, COALESCE(SUM(b.admin_fee),0) AS fee, COALESCE(SUM(b.total_amount),0) AS total", false)
                    ->join('bookings b', "b.event_id = e.id AND b.status = 'paid'", 'left')
                    ->where('e.deleted_at', null)->groupBy('e.id')->orderBy('total', 'DESC');
                $this->scope($b, $user);
                if (! empty($filters['event_id'])) {
                    $b->where('e.id', (int) $filters['event_id']);
                }
                if (! empty($filters['date_from'])) {
                    $b->where('e.event_date >=', $filters['date_from']);
                }
                if (! empty($filters['date_to'])) {
                    $b->where('e.event_date <=', $filters['date_to']);
                }
                $columns = ['Acara', 'Tanggal Acara', 'Transaksi', 'Penjualan Tiket', 'Biaya Admin', 'Total Pendapatan'];
                $money = [3, 4, 5];
                $rows = array_map(static fn ($r) => [$r['event_name'], tgl_indo($r['event_date']), (int) $r['trx'], (float) $r['gross'], (float) $r['fee'], (float) $r['total']], $b->get()->getResultArray());
                $totals = ['TOTAL', '', array_sum(array_column($rows, 2)), array_sum(array_column($rows, 3)), array_sum(array_column($rows, 4)), array_sum(array_column($rows, 5))];
                break;

            case 'categories':
                $b = $this->db->table('ticket_categories t')
                    ->select("e.event_name, t.ticket_name, t.price, t.quota, t.sold_qty, t.reserved_qty,
                        (SELECT COALESCE(SUM(i.subtotal),0) FROM booking_items i JOIN bookings bb ON bb.id = i.booking_id WHERE i.ticket_category_id = t.id AND bb.status = 'paid') AS revenue", false)
                    ->join('events e', 'e.id = t.event_id')
                    ->where('t.deleted_at', null)->orderBy('e.event_date', 'DESC')->orderBy('t.price');
                $this->scope($b, $user);
                if (! empty($filters['event_id'])) {
                    $b->where('e.id', (int) $filters['event_id']);
                }
                $columns = ['Acara', 'Kategori Tiket', 'Harga', 'Kuota', 'Terjual', 'Direservasi', 'Sisa', 'Pendapatan'];
                $money = [2, 7];
                $rows = array_map(static fn ($r) => [$r['event_name'], $r['ticket_name'], (float) $r['price'], (int) $r['quota'], (int) $r['sold_qty'], (int) $r['reserved_qty'], max(0, $r['quota'] - $r['sold_qty'] - $r['reserved_qty']), (float) $r['revenue']], $b->get()->getResultArray());
                $totals = ['TOTAL', '', '', array_sum(array_column($rows, 3)), array_sum(array_column($rows, 4)), array_sum(array_column($rows, 5)), array_sum(array_column($rows, 6)), array_sum(array_column($rows, 7))];
                break;

            case 'attendees':
            case 'attendance':
                if ($type === 'attendees') {
                    $b = $this->db->table('e_tickets t')
                        ->select('t.ticket_code, t.attendee_name, t.attendee_email, e.event_name, i.ticket_name, b.booking_code, t.status, t.used_at')
                        ->join('booking_items i', 'i.id = t.booking_item_id')
                        ->join('bookings b', 'b.id = i.booking_id')
                        ->join('events e', 'e.id = b.event_id')
                        ->orderBy('e.event_date', 'DESC')->orderBy('t.attendee_name');
                    $this->applyFilters($this->scope($b, $user), $filters, 't.issued_at');
                    $columns = ['Kode Tiket', 'Nama Peserta', 'Email', 'Acara', 'Kategori', 'Kode Booking', 'Status', 'Waktu Check-in'];
                    $rows = array_map(static fn ($r) => [$r['ticket_code'], $r['attendee_name'], $r['attendee_email'], $r['event_name'], $r['ticket_name'], $r['booking_code'], ucfirst($r['status']), tgl_jam($r['used_at'])], $b->get()->getResultArray());
                } else {
                    $b = $this->db->table('events e')
                        ->select("e.event_name, e.event_date,
                            SUM(CASE WHEN t.status IN ('valid','used') THEN 1 ELSE 0 END) AS issued,
                            SUM(CASE WHEN t.status = 'used' THEN 1 ELSE 0 END) AS present", false)
                        ->join('bookings b', 'b.event_id = e.id')
                        ->join('booking_items i', 'i.booking_id = b.id')
                        ->join('e_tickets t', 't.booking_item_id = i.id')
                        ->groupBy('e.id')->orderBy('e.event_date', 'DESC');
                    $this->applyFilters($this->scope($b, $user), $filters, 'e.event_date');
                    $columns = ['Acara', 'Tanggal', 'Tiket Terbit', 'Hadir', 'Belum Hadir', 'Kehadiran (%)'];
                    $rows = array_map(static fn ($r) => [$r['event_name'], tgl_indo($r['event_date']), (int) $r['issued'], (int) $r['present'], (int) $r['issued'] - (int) $r['present'], $r['issued'] > 0 ? round($r['present'] / $r['issued'] * 100, 1) : 0], $b->get()->getResultArray());
                }
                break;
        }

        return compact('title', 'columns', 'rows', 'money', 'totals');
    }

    public function toPdf(array $report, array $filters): string
    {
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('pdf/report', ['report' => $report, 'filters' => $filters]));
        $dompdf->setPaper('A4', count($report['columns']) > 6 ? 'landscape' : 'portrait');
        $dompdf->render();
        return $dompdf->output();
    }

    public function toExcel(array $report, array $filters): string
    {
        $sheet = ($book = new Spreadsheet())->getActiveSheet();
        $sheet->setTitle(mb_substr($report['title'], 0, 31));
        $sheet->setCellValue('A1', 'TiketKu - Laporan ' . $report['title']);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $period = (! empty($filters['date_from']) || ! empty($filters['date_to']))
            ? 'Periode: ' . (($filters['date_from'] ?? '') ?: '...') . ' s/d ' . (($filters['date_to'] ?? '') ?: '...') : 'Periode: semua';
        $sheet->setCellValue('A2', $period . ' | Dicetak: ' . date('d-m-Y H:i'));

        $row = 4;
        foreach ($report['columns'] as $i => $c) {
            $sheet->setCellValue([$i + 1, $row], $c);
        }
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($report['columns']));
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('123B72');

        $all = $report['rows'];
        if ($report['totals']) {
            $all[] = $report['totals'];
        }
        foreach ($all as $r) {
            $row++;
            foreach (array_values($r) as $i => $v) {
                $sheet->setCellValue([$i + 1, $row], $v);
            }
        }
        if ($report['totals']) {
            $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getFont()->setBold(true);
        }
        foreach ($report['money'] as $m) {
            $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($m + 1);
            $sheet->getStyle("{$col}5:{$col}{$row}")->getNumberFormat()->setFormatCode('"Rp"#,##0');
        }
        foreach (range(1, count($report['columns'])) as $i) {
            $sheet->getColumnDimensionByColumn($i)->setAutoSize(true);
        }

        $tmp = tempnam(sys_get_temp_dir(), 'rpt');
        (new Xlsx($book))->save($tmp);
        $out = file_get_contents($tmp);
        @unlink($tmp);
        return $out;
    }

    /** Statistik dashboard admin/organizer (FR-068). */
    public function dashboard(array $user): array
    {
        $ev = fn () => $this->scope($this->db->table('events e')->where('e.deleted_at', null), $user);
        $bk = fn () => $this->scope($this->db->table('bookings b')->join('events e', 'e.id = b.event_id'), $user);

        $stats = [
            'events'      => $ev()->countAllResults(),
            'events_live' => $ev()->where('e.status', 'published')->where('e.event_date >=', date('Y-m-d'))->countAllResults(),
            'sold'        => (int) ($this->scope($this->db->table('ticket_categories t')->selectSum('t.sold_qty', 's')->join('events e', 'e.id = t.event_id')->where('t.deleted_at', null), $user)->get()->getRow()->s ?? 0),
            'available'   => (int) ($this->scope($this->db->table('ticket_categories t')->select('SUM(t.quota - t.reserved_qty - t.sold_qty) AS s', false)->join('events e', 'e.id = t.event_id')->where('t.deleted_at', null)->where('t.status', 'active'), $user)->get()->getRow()->s ?? 0),
            'trx'         => $bk()->where('b.status', 'paid')->countAllResults(),
            'pending'     => $bk()->where('b.status', 'pending')->countAllResults(),
            'revenue'     => (float) ($bk()->selectSum('b.total_amount', 's')->where('b.status', 'paid')->get()->getRow()->s ?? 0),
            'checked_in'  => (int) ($this->scope($this->db->table('check_ins c')->join('events e', 'e.id = c.event_id')->where('c.status', 'success'), $user)->countAllResults()),
        ];

        // Grafik penjualan 14 hari terakhir
        $rows = $bk()->select('DATE(b.paid_at) AS d, SUM(b.total_amount) AS total, COUNT(*) AS n', false)
            ->where('b.status', 'paid')->where('b.paid_at >=', date('Y-m-d', strtotime('-13 days')))
            ->groupBy('DATE(b.paid_at)')->get()->getResultArray();
        $byDay = array_column($rows, null, 'd');
        $chart = ['labels' => [], 'revenue' => [], 'count' => []];
        for ($i = 13; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $chart['labels'][]  = date('d/m', strtotime($d));
            $chart['revenue'][] = (float) ($byDay[$d]['total'] ?? 0);
            $chart['count'][]   = (int) ($byDay[$d]['n'] ?? 0);
        }

        $recent = $bk()->select('b.booking_code, b.customer_name, b.total_amount, b.status, b.created_at, e.event_name')
            ->orderBy('b.created_at', 'DESC')->limit(8)->get()->getResultArray();

        $popular = $this->scope($this->db->table('events e')
            ->select('e.event_name, e.slug, e.event_date, COALESCE(SUM(t.sold_qty),0) AS sold, COALESCE(SUM(t.quota),0) AS quota', false)
            ->join('ticket_categories t', 't.event_id = e.id AND t.deleted_at IS NULL', 'left')
            ->where('e.deleted_at', null)->groupBy('e.id')->orderBy('sold', 'DESC')->limit(5), $user)->get()->getResultArray();

        return compact('stats', 'chart', 'recent', 'popular');
    }
}
