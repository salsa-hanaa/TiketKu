<!doctype html>
<html><head><meta charset="utf-8"><style>
  @page { margin: 26px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5px; color: #0F172A; }
  h1 { font-size: 16px; color: #123B72; margin: 0; } .meta { color: #64748B; margin: 4px 0 12px; }
  table { width: 100%; border-collapse: collapse; } th { background: #123B72; color: #fff; text-align: left; padding: 6px; font-size: 9px; }
  td { padding: 5px 6px; border-bottom: 1px solid #E2E8F0; } tr:nth-child(even) td { background: #F8FAFC; }
  .r { text-align: right; } tfoot td { font-weight: bold; background: #FEF3C7 !important; }
</style></head><body>
<h1>TiketKu — Laporan <?= esc($report['title']) ?></h1>
<div class="meta">Periode: <?= esc($filters['date_from'] ?? '' ?: 'awal') ?> s/d <?= esc($filters['date_to'] ?? '' ?: 'sekarang') ?> · Dicetak: <?= tgl_jam(date('Y-m-d H:i:s')) ?> · Oleh: <?= esc(current_user()['name'] ?? '-') ?></div>
<table>
  <thead><tr><th>No</th><?php foreach ($report['columns'] as $c): ?><th><?= esc($c) ?></th><?php endforeach ?></tr></thead>
  <tbody><?php foreach ($report['rows'] as $n => $r): ?><tr><td><?= $n + 1 ?></td><?php foreach (array_values($r) as $i => $v): $m = in_array($i, $report['money'], true); ?><td class="<?= $m ? 'r' : '' ?>"><?= $m ? rupiah($v) : esc((string) $v) ?></td><?php endforeach ?></tr><?php endforeach ?>
  <?php if (! $report['rows']): ?><tr><td colspan="<?= count($report['columns']) + 1 ?>" style="text-align:center">Tidak ada data.</td></tr><?php endif ?></tbody>
  <?php if ($report['totals']): ?><tfoot><tr><td></td><?php foreach (array_values($report['totals']) as $i => $v): $m = in_array($i, $report['money'], true); ?><td class="<?= $m ? 'r' : '' ?>"><?= $m ? rupiah($v) : esc((string) $v) ?></td><?php endforeach ?></tr></tfoot><?php endif ?>
</table>
</body></html>
