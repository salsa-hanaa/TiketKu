<?php

namespace App\Controllers;

use App\Models\ETicketModel;

/** E-ticket milik customer (FR-048, FR-049). */
class ETicketController extends BaseController
{
    public function index()
    {
        $filter = $this->request->getGet('filter') === 'past' ? 'past' : 'upcoming';
        $model  = model(ETicketModel::class)->withDetails()->where('bookings.user_id', $this->user['id'])->where('bookings.status', 'paid');
        $filter === 'past'
            ? $model->groupStart()->where('events.event_date <', date('Y-m-d'))->orWhere('e_tickets.status', 'used')->groupEnd()->orderBy('events.event_date', 'DESC')
            : $model->where('events.event_date >=', date('Y-m-d'))->where('e_tickets.status', 'valid')->orderBy('events.event_date', 'ASC');

        return $this->render('customer/tickets', ['title' => 'Tiket Saya', 'tickets' => $model->findAll(), 'filter' => $filter]);
    }

    public function show(string $code)
    {
        $ticket = $this->ownTicket($code);

        return $this->render('customer/ticket_detail', [
            'title'  => 'E-Ticket ' . $ticket['ticket_code'],
            'ticket' => $ticket,
            'qr'     => $ticket['status'] === 'valid' ? service('qrcode')->dataUri($ticket['qr_token'], 8) : null,
        ]);
    }

    public function pdf(string $code)
    {
        $ticket = $this->ownTicket($code);
        if ($ticket['status'] === 'cancelled') {
            return redirect()->back()->with('error', 'Tiket sudah dibatalkan.');
        }

        return $this->response->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $ticket['ticket_code'] . '.pdf"')
            ->setBody(service('eticketPdf')->render([$ticket]));
    }

    private function ownTicket(string $code): array
    {
        $ticket = model(ETicketModel::class)->withDetails()->where('e_tickets.ticket_code', $code)->first();
        if (! $ticket || (int) $ticket['user_id'] !== (int) $this->user['id']) {
            $this->notFound('Tiket tidak ditemukan.');
        }
        return $ticket;
    }
}
