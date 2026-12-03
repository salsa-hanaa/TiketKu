<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

/** Audit log aktivitas (NFR-015) & pengaturan aplikasi - Super Admin. */
class LogController extends BaseController
{
    public function index()
    {
        return $this->render('admin/activity_logs', [
            'title' => 'Log Aktivitas',
            'logs'  => model(ActivityLogModel::class)->select('activity_logs.*, users.name')
                ->join('users', 'users.id = activity_logs.user_id', 'left')->orderBy('activity_logs.id', 'DESC')->findAll(500),
        ]);
    }

    public function settings()
    {
        return $this->render('admin/settings', ['title' => 'Pengaturan', 'config' => config('Tiketin')]);
    }
}
