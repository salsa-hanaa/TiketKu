<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3">Profil Saya</h1>
  <?= $this->include('customer/_nav') ?>
  <?= view('partials/profile_forms', ['profile' => $profile, 'activities' => $activities, 'action' => base_url('customer/profile')]) ?>
</div>
<?= $this->endSection() ?>
