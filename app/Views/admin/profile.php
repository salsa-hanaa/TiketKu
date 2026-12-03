<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?= view('partials/profile_forms', ['profile' => $profile, 'activities' => $activities, 'action' => base_url('admin/profile')]) ?>
<?= $this->endSection() ?>
