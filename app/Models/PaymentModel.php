<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['booking_id','payment_reference','payment_method','payment_code','amount','payment_status','verified_by','paid_at','expired_at'];

    public function withBooking()
    {
        return $this->select('payments.*, bookings.booking_code, bookings.customer_name, bookings.status AS booking_status, events.event_name, events.organizer_id')
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->join('events', 'events.id = bookings.event_id');
    }
}
