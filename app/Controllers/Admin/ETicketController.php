<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ETicketModel;
use App\Models\EventModel;

class ETicketController extends BaseController
{
    public function index()
    {
        $eventId = (int) $this->request->getGet('event_id');
        $model   = model(ETicketModel::class)->withDetails();
        if ($this->user['role'] === 'organizer') {
            $model->where('events.organizer_id', $this->user['id']);
        }
        if ($eventId) {
            $model->where('events.id', $eventId);
        }
        return $this->render('admin/etickets', [
            'title'   => 'Data E-Ticket',
            'tickets' => $model->orderBy('e_tickets.issued_at', 'DESC')->findAll(1000),
            'events'  => model(EventModel::class)->scopeFor($this->user)->orderBy('event_date', 'DESC')->findAll(),
            'eventId' => $eventId,
        ]);
    }
}
