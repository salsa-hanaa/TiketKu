<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ETicketModel;

class CustomerController extends BaseController
{
    public function index()
    {
        $uid = $this->user['id'];

        return $this->render('customer/dashboard', [
            'title'    => 'Dashboard Saya',
            'stats'    => [
                'bookings' => model(BookingModel::class)->where('user_id', $uid)->countAllResults(),
                'pending'  => model(BookingModel::class)->where('user_id', $uid)->where('status', 'pending')->countAllResults(),
                'tickets'  => model(ETicketModel::class)->withDetails()->where('bookings.user_id', $uid)->where('e_tickets.status', 'valid')->countAllResults(),
                'spent'    => (float) (model(BookingModel::class)->selectSum('total_amount', 's')->where('user_id', $uid)->where('status', 'paid')->first()['s'] ?? 0),
            ],
            'upcoming' => model(ETicketModel::class)->withDetails()->where('bookings.user_id', $uid)->where('e_tickets.status', 'valid')
                ->where('events.event_date >=', date('Y-m-d'))->orderBy('events.event_date')->findAll(4),
            'recent'   => model(BookingModel::class)->withEvent()->where('bookings.user_id', $uid)->orderBy('bookings.created_at', 'DESC')->findAll(5),
        ]);
    }
}
