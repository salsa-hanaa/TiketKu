<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;

/** Event Management (PRD 4.2) - admin & organizer (hanya event miliknya). */
class EventController extends BaseController
{
    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $model  = model(EventModel::class)->withDetails()->scopeFor($this->user);
        if ($status === 'deleted') {
            $model->onlyDeleted();
        } elseif ($status !== '') {
            $model->where('events.status', $status);
        }

        return $this->render('admin/events/index', [
            'title'  => 'Data Acara',
            'events' => $model->orderBy('events.event_date', 'DESC')->findAll(),
            'status' => $status,
        ]);
    }

    public function show(int $id)
    {
        $event = $this->ownedEvent($id);
        $tickets = model(TicketCategoryModel::class)->forEvent($id);
        foreach ($tickets as &$t) {
            $t['state'] = TicketCategoryModel::saleState($t);
        }
        unset($t);

        return $this->render('admin/events/show', [
            'title'    => $event['event_name'],
            'event'    => $event,
            'tickets'  => $tickets,
            'officers' => model(EventOfficerModel::class)->select('event_officers.*, users.name, users.email')
                ->join('users', 'users.id = event_officers.officer_id')->where('event_id', $id)->findAll(),
            'allOfficers' => model(UserModel::class)->byRole('officer'),
        ]);
    }

    public function new()
    {
        return $this->render('admin/events/form', [
            'title'      => 'Tambah Acara',
            'event'      => null,
            'categories' => model(EventCategoryModel::class)->findAll(),
            'organizers' => model(UserModel::class)->byRole('organizer'),
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules(true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->collect();
        $data['slug']         = model(EventModel::class)->makeSlug($data['event_name']);
        $data['organizer_id'] = $this->user['role'] === 'admin' ? (int) ($this->request->getPost('organizer_id') ?: $this->user['id']) : $this->user['id'];
        $data['status']       = $this->resolveStatus((string) $this->request->getPost('status'), null);
        try {
            $data['poster'] = $this->handlePoster();
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $id = model(EventModel::class)->insert($data);
        log_activity('event.create', "Membuat acara: {$data['event_name']}");

        return redirect()->to("/admin/events/{$id}")->with('success', 'Acara tersimpan. Tambahkan kategori tiket untuk mulai berjualan.');
    }

    public function edit(int $id)
    {
        return $this->render('admin/events/form', [
            'title'      => 'Ubah Acara',
            'event'      => $this->ownedEvent($id),
            'categories' => model(EventCategoryModel::class)->findAll(),
            'organizers' => model(UserModel::class)->byRole('organizer'),
        ]);
    }

    public function update(int $id)
    {
        $event = $this->ownedEvent($id);
        if (! $this->validate($this->rules(false))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->collect();
        if ($data['event_name'] !== $event['event_name']) {
            $data['slug'] = model(EventModel::class)->makeSlug($data['event_name'], $id);
        }
        if ($this->user['role'] === 'admin' && $this->request->getPost('organizer_id')) {
            $data['organizer_id'] = (int) $this->request->getPost('organizer_id');
        }
        $data['status'] = $this->resolveStatus((string) $this->request->getPost('status'), $event);
        try {
            $poster = $this->handlePoster();
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        if ($poster) {
            $this->deletePoster($event['poster']);
            $data['poster'] = $poster;
        }
        model(EventModel::class)->update($id, $data);
        log_activity('event.update', "Mengubah acara #{$id}: {$data['event_name']}");

        return redirect()->to("/admin/events/{$id}")->with('success', 'Perubahan acara disimpan.');
    }

    /** Ubah status cepat: publish/approve, archive, cancel, draft. */
    public function status(int $id)
    {
        $event  = $this->ownedEvent($id);
        $status = $this->resolveStatus((string) $this->request->getPost('status'), $event);
        model(EventModel::class)->update($id, ['status' => $status]);
        log_activity('event.status', "Status acara #{$id} menjadi {$status}");

        return redirect()->back()->with('success', 'Status acara menjadi ' . ucfirst($status) . '.');
    }

    /** Hapus: arsipkan bila sudah ada transaksi, soft delete bila belum (FR-010). */
    public function delete(int $id)
    {
        $event   = $this->ownedEvent($id);
        $hasTrx  = db_connect()->table('bookings')->where('event_id', $id)->countAllResults() > 0;
        if ($hasTrx) {
            model(EventModel::class)->update($id, ['status' => 'archived']);
            log_activity('event.archive', "Mengarsipkan acara #{$id} ({$event['event_name']})");
            return redirect()->to('/admin/events')->with('success', 'Acara memiliki transaksi sehingga diarsipkan (histori tetap tersimpan).');
        }
        model(EventModel::class)->delete($id);
        log_activity('event.delete', "Menghapus acara #{$id} ({$event['event_name']})");

        return redirect()->to('/admin/events')->with('success', 'Acara dihapus.');
    }

    public function restore(int $id)
    {
        $event = $this->ownedEvent($id, true);
        model(EventModel::class)->withDeleted()->update($id, ['deleted_at' => null, 'status' => 'draft']);
        log_activity('event.restore', "Memulihkan acara #{$id}");
        return redirect()->to("/admin/events/{$id}")->with('success', 'Acara dipulihkan sebagai draft.');
    }

    public function assignOfficer(int $id)
    {
        $this->ownedEvent($id);
        $officerId = (int) $this->request->getPost('officer_id');
        $officer   = model(UserModel::class)->findWithRole($officerId);
        if (! $officer || $officer['role_name'] !== 'officer') {
            return redirect()->back()->with('error', 'Petugas tidak valid.');
        }
        $m = model(EventOfficerModel::class);
        if ($m->where(['event_id' => $id, 'officer_id' => $officerId])->countAllResults() === 0) {
            $m->insert(['event_id' => $id, 'officer_id' => $officerId, 'assigned_at' => date('Y-m-d H:i:s')]);
            log_activity('event.officer', "Menugaskan {$officer['name']} ke acara #{$id}");
        }
        return redirect()->back()->with('success', 'Petugas ditugaskan.');
    }

    public function removeOfficer(int $id, int $officerId)
    {
        $this->ownedEvent($id);
        model(EventOfficerModel::class)->where(['event_id' => $id, 'officer_id' => $officerId])->delete();
        log_activity('event.officer', "Melepas petugas #{$officerId} dari acara #{$id}");
        return redirect()->back()->with('success', 'Petugas dilepas dari acara.');
    }

    private function rules(bool $isNew): array
    {
        $cfg   = config('Tiketin');
        $rules = [
            'event_name'  => 'required|min_length[5]|max_length[200]',
            'category_id' => 'required|is_not_unique[event_categories.id]',
            'description' => 'required|min_length[20]',
            'event_date'  => 'required|valid_date[Y-m-d]' . ($isNew ? '|after_today' : ''),
            'start_time'  => 'required|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
            'end_time'    => 'permit_empty|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]',
            'venue'       => 'required|max_length[200]',
            'city'        => 'required|max_length[100]',
            'address'     => 'required|max_length[500]',
        ];
        // Catatan: jangan pakai permit_empty pada file rules (CI4 akan melewati validasi).
        // Aturan file hanya dipasang bila ada file yang benar-benar diunggah.
        $file = $this->request->getFile('poster');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['poster'] = "uploaded[poster]|is_image[poster]|mime_in[poster,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]|max_size[poster,{$cfg->posterMaxSize}]";
        }

        return $rules;
    }

    private function collect(): array
    {
        $p = fn ($k) => trim((string) $this->request->getPost($k));
        return [
            'event_name'  => $p('event_name'),
            'category_id' => (int) $p('category_id'),
            'description' => $p('description'),
            'event_date'  => $p('event_date'),
            'start_time'  => $p('start_time'),
            'end_time'    => $p('end_time') ?: null,
            'venue'       => $p('venue'),
            'city'        => $p('city'),
            'address'     => $p('address'),
        ];
    }

    /** Organizer tidak bisa langsung publish bila persetujuan admin diaktifkan. */
    private function resolveStatus(string $requested, ?array $event): string
    {
        $allowed = ['draft', 'pending', 'published', 'archived', 'cancelled'];
        $status  = in_array($requested, $allowed, true) ? $requested : ($event['status'] ?? 'draft');
        if ($status === 'published' && $this->user['role'] === 'organizer' && config('Tiketin')->requireEventApproval
            && ($event['status'] ?? null) !== 'published') {
            return 'pending';
        }
        return $status;
    }

    /** Upload poster: nama acak, validasi MIME sudah di rules (FR-011). */
    private function handlePoster(): ?string
    {
        $file = $this->request->getFile('poster');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        // Pertahanan berlapis: cek ulang isi file benar-benar gambar & paksa ekstensi dari whitelist
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime    = $file->getMimeType();
        $info    = @getimagesize($file->getTempName());
        if (! isset($allowed[$mime]) || $info === false || ($info['mime'] ?? '') !== $mime) {
            throw new \RuntimeException('File poster bukan gambar yang valid.');
        }
        $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $file->move(FCPATH . 'uploads/posters', $name);
        return $name;
    }

    private function deletePoster(?string $name): void
    {
        if ($name && is_file($p = FCPATH . 'uploads/posters/' . basename($name))) {
            @unlink($p);
        }
    }
}
