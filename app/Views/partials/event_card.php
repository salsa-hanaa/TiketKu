<?php /** @var array $e */ $ts = strtotime($e['event_date']); $bln = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; ?>
<a href="<?= base_url('events/' . $e['slug']) ?>" class="card event-card text-reset">
  <div class="position-relative">
    <img src="<?= poster_url($e['poster']) ?>" class="poster" alt="<?= esc($e['event_name']) ?>" loading="lazy">
    <div class="date-badge"><div class="d"><?= date('d', $ts) ?></div><div class="m"><?= $bln[(int) date('n', $ts)] ?></div></div>
    <?php if ((int) $e['available_qty'] <= 0): ?><span class="badge text-bg-danger position-absolute top-0 end-0 m-2">Sold Out</span><?php endif ?>
  </div>
  <div class="card-body">
    <span class="badge rounded-pill text-bg-light border mb-2"><?= esc($e['category_name']) ?></span>
    <h6 class="fw-bold mb-2 text-truncate-2" style="min-height:2.4em"><?= esc($e['event_name']) ?></h6>
    <div class="small text-secondary mb-1"><i class="bi bi-geo-alt"></i> <?= esc($e['venue']) ?><?= $e['city'] ? ', ' . esc($e['city']) : '' ?></div>
    <div class="small text-secondary"><i class="bi bi-clock"></i> <?= tgl_indo($e['event_date'], true) ?> · <?= substr($e['start_time'], 0, 5) ?></div>
  </div>
  <div class="card-footer bg-white d-flex justify-content-between align-items-center">
    <span class="small text-secondary">Mulai dari</span>
    <span class="price"><?= $e['min_price'] === null ? '-' : ((float) $e['min_price'] == 0 ? 'Gratis' : rupiah($e['min_price'])) ?></span>
  </div>
</a>
