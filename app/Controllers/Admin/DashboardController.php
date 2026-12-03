<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CheckInModel;
use App\Models\EventModel;

class DashboardController extends BaseController
{
    public function index()
    {
        if ($this->user['role'] === 'officer') {
            $events = model(EventModel::class)->withDetails()->scopeFor($this->user)
                ->where('events.event_date >=', date('Y-m-d', strtotime('-1 day')))->orderBy('events.event_date')->findAll();
            return $this->render('admin/dashboard_officer', [
                'title'   => 'Dashboard Petugas',
                'events'  => $events,
                'history' => model(CheckInModel::class)->select('check_ins.*, events.event_name, e_tickets.attendee_name, e_tickets.ticket_code')
                    ->join('events', 'events.id = check_ins.event_id')->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id', 'left')
                    ->where('check_ins.officer_id', $this->user['id'])->orderBy('check_ins.id', 'DESC')->findAll(10),
            ]);
        }

        $data = service('reportService')->dashboard($this->user);
        $data['title'] = $this->user['role'] === 'admin' ? 'Dashboard Admin' : 'Dashboard Organizer';
        $data['pendingApproval'] = $this->user['role'] === 'admin'
            ? model(EventModel::class)->where('status', 'pending')->countAllResults() : 0;

        return $this->render('admin/dashboard', $data);
    }
}
