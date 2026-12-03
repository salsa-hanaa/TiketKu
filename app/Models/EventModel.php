<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $allowedFields = ['organizer_id','category_id','event_name','slug','description','poster','event_date','start_time','end_time','venue','address','city','status'];

    /** Query dasar event + kategori + organizer + ringkasan harga/stok. */
    public function withDetails()
    {
        $db = $this->db;
        return $this->select('events.*, event_categories.category_name, event_categories.slug AS category_slug, users.name AS organizer_name,
                (SELECT MIN(tc.price) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.status = \'active\' AND tc.deleted_at IS NULL) AS min_price,
                (SELECT COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty),0) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.status = \'active\' AND tc.deleted_at IS NULL) AS available_qty,
                (SELECT COALESCE(SUM(tc.sold_qty),0) FROM ticket_categories tc WHERE tc.event_id = events.id AND tc.deleted_at IS NULL) AS sold_total', false)
            ->join('event_categories', 'event_categories.id = events.category_id', 'left')
            ->join('users', 'users.id = events.organizer_id', 'left');
    }

    /** Event yang tayang untuk publik (published & belum lewat). */
    public function published()
    {
        return $this->withDetails()->where('events.status', 'published')->where('events.event_date >=', date('Y-m-d'));
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->withDetails()->where('events.slug', $slug)->first();
    }

    /**
     * Batasi query sesuai kewenangan user (admin = semua, organizer = miliknya,
     * officer = event yang ditugaskan).
     */
    public function scopeFor(array $user)
    {
        if ($user['role'] === 'organizer') {
            $this->where('events.organizer_id', $user['id']);
        } elseif ($user['role'] === 'officer') {
            $this->whereIn('events.id', static function ($b) use ($user) {
                return $b->select('event_id')->from('event_officers')->where('officer_id', $user['id']);
            });
        }
        return $this;
    }

    public function makeSlug(string $name, ?int $ignoreId = null): string
    {
        helper('text');
        $base = url_title(convert_accented_characters($name), '-', true) ?: 'event';
        $slug = $base;
        $i    = 2;
        while (true) {
            $q = $this->withDeleted()->where('slug', $slug);
            if ($ignoreId) {
                $q->where('id !=', $ignoreId);
            }
            if ($q->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
