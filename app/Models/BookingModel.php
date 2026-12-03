<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['booking_code','user_id','event_id','customer_name','customer_email','customer_phone','booking_date','subtotal','admin_fee','discount','total_amount','status','expired_at','paid_at'];

    public function withEvent()
    {
        return $this->select('bookings.*, events.event_name, events.slug AS event_slug, events.event_date, events.start_time, events.venue, events.organizer_id, events.poster, users.name AS user_name')
            ->join('events', 'events.id = bookings.event_id')
            ->join('users', 'users.id = bookings.user_id');
    }

    public function findByCode(string $code): ?array
    {
        return $this->withEvent()->where('bookings.booking_code', $code)->first();
    }

    /** Batasi booking sesuai kewenangan pengelola. */
    public function scopeFor(array $user)
    {
        if ($user['role'] === 'organizer') {
            $this->where('events.organizer_id', $user['id']);
        }
        return $this;
    }
}
