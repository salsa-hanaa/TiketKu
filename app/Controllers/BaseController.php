<?php

namespace App\Controllers;

use App\Models\EventModel;
use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /** @var \CodeIgniter\HTTP\IncomingRequest */
    protected $request;

    protected ?array $user = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->user = session()->get('user');

        // Kedaluwarsakan booking yang lewat batas waktu (maks. tiap 30 detik).
        // Untuk produksi, jalankan juga cron: php spark bookings:expire
        if (cache('tiketin_expire_check') === null) {
            cache()->save('tiketin_expire_check', 1, 30);
            try {
                service('bookingService')->expireOverdue();
            } catch (\Throwable $e) {
                log_message('error', 'expireOverdue: ' . $e->getMessage());
            }
        }
    }

    /** Render view dengan data user. */
    protected function render(string $view, array $data = []): string
    {
        return view($view, $data + ['authUser' => $this->user]);
    }

    /**
     * Ambil event dan pastikan user berhak mengelolanya (otorisasi berbasis kepemilikan data).
     */
    protected function ownedEvent(int $id, bool $withDeleted = false): array
    {
        $model = model(EventModel::class);
        if ($withDeleted) {
            $model->withDeleted();
        }
        $event = $model->withDetails()->where('events.id', $id)->first();
        if (! $event || ($this->user['role'] === 'organizer' && (int) $event['organizer_id'] !== (int) $this->user['id'])) {
            throw PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }
        return $event;
    }

    protected function notFound(string $msg = 'Data tidak ditemukan.')
    {
        throw PageNotFoundException::forPageNotFound($msg);
    }
}
