<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        $events = model(EventModel::class);

        return $this->render('public/home', [
            'title'      => 'Pesan Tiket Acara Online',
            'categories' => model(EventCategoryModel::class)->orderBy('id')->findAll(),
            'popular'    => $events->published()->orderBy('sold_total', 'DESC')->findAll(6),
            'latest'     => model(EventModel::class)->published()->orderBy('events.created_at', 'DESC')->findAll(6),
            'cities'     => model(EventModel::class)->published()->select('events.city')->distinct()->where('events.city IS NOT NULL')->findColumn('city') ?? [],
        ]);
    }
}
