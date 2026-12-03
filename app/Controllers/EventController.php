<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;

/** Halaman publik: daftar & detail acara (FR-016, FR-017, FR-026). */
class EventController extends BaseController
{
    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('category');
        $city     = (string) $this->request->getGet('city');
        $date     = (string) $this->request->getGet('date');
        $sort     = (string) $this->request->getGet('sort');

        $model = model(EventModel::class)->published();
        if ($q !== '') {
            $model->groupStart()->like('events.event_name', $q)->orLike('events.venue', $q)->orLike('events.city', $q)->groupEnd();
        }
        if ($category !== '') {
            $model->where('event_categories.slug', $category);
        }
        if ($city !== '') {
            $model->where('events.city', $city);
        }
        if ($date === 'week') {
            $model->where('events.event_date <=', date('Y-m-d', strtotime('+7 days')));
        } elseif ($date === 'month') {
            $model->where('events.event_date <=', date('Y-m-d', strtotime('+30 days')));
        }
        match ($sort) {
            'price_asc'  => $model->orderBy('min_price', 'ASC'),
            'price_desc' => $model->orderBy('min_price', 'DESC'),
            'popular'    => $model->orderBy('sold_total', 'DESC'),
            default      => $model->orderBy('events.event_date', 'ASC'),
        };

        return $this->render('public/events', [
            'title'      => 'Jelajahi Acara',
            'events'     => $model->paginate(9),
            'pager'      => $model->pager,
            'categories' => model(EventCategoryModel::class)->findAll(),
            'cities'     => model(EventModel::class)->published()->select('events.city')->distinct()->where('events.city IS NOT NULL')->findColumn('city') ?? [],
            'filters'    => compact('q', 'category', 'city', 'date', 'sort'),
        ]);
    }

    public function show(string $slug)
    {
        $event = model(EventModel::class)->findBySlug($slug);
        $canPreview = $event && $this->user && ($this->user['role'] === 'admin' || (int) $event['organizer_id'] === (int) $this->user['id']);
        if (! $event || ($event['status'] !== 'published' && ! $canPreview)) {
            return $this->notFound('Acara tidak ditemukan.');
        }

        $tickets = model(TicketCategoryModel::class)->forEvent((int) $event['id'], true);
        foreach ($tickets as &$t) {
            $t['state'] = TicketCategoryModel::saleState($t);
        }
        unset($t);

        return $this->render('public/event_detail', [
            'title'    => $event['event_name'],
            'event'    => $event,
            'tickets'  => $tickets,
            'isPast'   => $event['event_date'] < date('Y-m-d'),
            'adminFee' => config('Tiketin')->adminFee,
            'related'  => model(EventModel::class)->published()->where('events.category_id', $event['category_id'])->where('events.id !=', $event['id'])->findAll(3),
        ]);
    }
}
