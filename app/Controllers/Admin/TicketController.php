<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TicketCategoryModel;

/** Ticket Management (PRD 4.3): kategori, harga, kuota, periode, batas pembelian. */
class TicketController extends BaseController
{
    public function new(int $eventId)
    {
        return $this->render('admin/tickets/form', ['title' => 'Tambah Kategori Tiket', 'event' => $this->ownedEvent($eventId), 'ticket' => null]);
    }

    public function create(int $eventId)
    {
        $event = $this->ownedEvent($eventId);
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->collect() + ['event_id' => $eventId];
        if ($err = $this->checkPeriod($data, $event)) {
            return redirect()->back()->withInput()->with('error', $err);
        }
        model(TicketCategoryModel::class)->insert($data);
        log_activity('ticket.create', "Kategori tiket {$data['ticket_name']} untuk acara #{$eventId}");

        return redirect()->to("/admin/events/{$eventId}")->with('success', 'Kategori tiket ditambahkan.');
    }

    public function edit(int $id)
    {
        $ticket = $this->ownedTicket($id);
        return $this->render('admin/tickets/form', ['title' => 'Ubah Kategori Tiket', 'event' => $this->ownedEvent((int) $ticket['event_id']), 'ticket' => $ticket]);
    }

    public function update(int $id)
    {
        $ticket = $this->ownedTicket($id);
        $event  = $this->ownedEvent((int) $ticket['event_id']);
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->collect();
        $used = (int) $ticket['sold_qty'] + (int) $ticket['reserved_qty'];
        if ($data['quota'] < $used) {
            return redirect()->back()->withInput()->with('error', "Kuota tidak boleh lebih kecil dari tiket terjual + direservasi ({$used}).");
        }
        if ($used > 0 && (float) $data['price'] !== (float) $ticket['price']) {
            // harga transaksi lama aman karena snapshot di booking_items
            log_activity('ticket.price', "Harga {$ticket['ticket_name']} diubah dari {$ticket['price']} ke {$data['price']}");
        }
        if ($err = $this->checkPeriod($data, $event)) {
            return redirect()->back()->withInput()->with('error', $err);
        }
        model(TicketCategoryModel::class)->update($id, $data);
        log_activity('ticket.update', "Mengubah kategori tiket #{$id}");

        return redirect()->to("/admin/events/{$ticket['event_id']}")->with('success', 'Kategori tiket diperbarui.');
    }

    public function toggle(int $id)
    {
        $ticket = $this->ownedTicket($id);
        $status = $ticket['status'] === 'active' ? 'inactive' : 'active';
        model(TicketCategoryModel::class)->update($id, ['status' => $status]);
        log_activity('ticket.toggle', "Kategori tiket #{$id} menjadi {$status}");
        return redirect()->back()->with('success', 'Status kategori tiket: ' . ($status === 'active' ? 'Aktif' : 'Nonaktif'));
    }

    public function delete(int $id)
    {
        $ticket = $this->ownedTicket($id);
        if ((int) $ticket['sold_qty'] + (int) $ticket['reserved_qty'] > 0) {
            return redirect()->back()->with('error', 'Kategori sudah memiliki transaksi. Nonaktifkan saja.');
        }
        model(TicketCategoryModel::class)->delete($id);
        log_activity('ticket.delete', "Menghapus kategori tiket #{$id}");
        return redirect()->back()->with('success', 'Kategori tiket dihapus.');
    }

    private function ownedTicket(int $id): array
    {
        $ticket = model(TicketCategoryModel::class)->find($id);
        if (! $ticket) {
            $this->notFound();
        }
        $this->ownedEvent((int) $ticket['event_id']);
        return $ticket;
    }

    private function rules(): array
    {
        return [
            'ticket_name'   => 'required|max_length[100]',
            'description'   => 'permit_empty|max_length[255]',
            'price'         => 'required|decimal|greater_than_equal_to[0]',
            'quota'         => 'required|is_natural_no_zero',
            'max_per_order' => 'required|is_natural_no_zero|less_than_equal_to[50]',
            'sale_start'    => 'required|valid_date',
            'sale_end'      => 'required|valid_date',
            'status'        => 'required|in_list[active,inactive]',
        ];
    }

    private function collect(): array
    {
        $p = fn ($k) => trim((string) $this->request->getPost($k));
        return [
            'ticket_name'   => $p('ticket_name'),
            'description'   => $p('description') ?: null,
            'price'         => (float) $p('price'),
            'quota'         => (int) $p('quota'),
            'max_per_order' => (int) $p('max_per_order'),
            'sale_start'    => date('Y-m-d H:i:s', strtotime($p('sale_start'))),
            'sale_end'      => date('Y-m-d H:i:s', strtotime($p('sale_end'))),
            'status'        => $p('status'),
        ];
    }

    private function checkPeriod(array $d, array $event): ?string
    {
        if ($d['sale_end'] <= $d['sale_start']) {
            return 'Akhir penjualan harus setelah awal penjualan.';
        }
        if ($d['sale_end'] > $event['event_date'] . ' ' . $event['start_time']) {
            return 'Penjualan harus berakhir sebelum acara dimulai.';
        }
        return null;
    }
}
