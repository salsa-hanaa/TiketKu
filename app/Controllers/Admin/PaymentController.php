<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentLogModel;
use App\Models\PaymentModel;

/** Data & verifikasi pembayaran (admin, organizer untuk acaranya). */
class PaymentController extends BaseController
{
    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $model  = model(PaymentModel::class)->withBooking();
        if ($this->user['role'] === 'organizer') {
            $model->where('events.organizer_id', $this->user['id']);
        }
        if ($status !== '') {
            $model->where('payments.payment_status', $status);
        }

        return $this->render('admin/payments', [
            'title'    => 'Data Pembayaran',
            'payments' => $model->orderBy('payments.created_at', 'DESC')->findAll(500),
            'methods'  => config('Tiketin')->paymentMethods,
            'status'   => $status,
        ]);
    }

    /** Verifikasi manual (transfer bank / konfirmasi manual). */
    public function verify(int $id)
    {
        $payment = $this->scoped($id);
        if ($payment['payment_status'] !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pembayaran Pending yang dapat diverifikasi.');
        }
        $result = service('paymentService')->markPaid($id, $this->user['id']);
        log_activity('payment.verify', "Verifikasi manual {$payment['payment_reference']}: {$result}");

        return redirect()->back()->with('success', 'Pembayaran diverifikasi. ' . (str_contains($result, 'refund') ? 'PERHATIAN: booking sudah tidak pending, perlu refund manual.' : 'E-ticket diterbitkan.'));
    }

    public function reject(int $id)
    {
        $payment = $this->scoped($id);
        service('paymentService')->markFailed($id, 'failed');
        log_activity('payment.reject', "Menolak pembayaran {$payment['payment_reference']}");
        return redirect()->back()->with('success', 'Pembayaran ditandai gagal.');
    }

    /** Log callback gateway (audit) - admin. */
    public function logs()
    {
        return $this->render('admin/payment_logs', [
            'title' => 'Log Callback Pembayaran',
            'logs'  => model(PaymentLogModel::class)->select('payment_logs.*, payments.payment_reference')
                ->join('payments', 'payments.id = payment_logs.payment_id', 'left')->orderBy('payment_logs.id', 'DESC')->findAll(300),
        ]);
    }

    private function scoped(int $id): array
    {
        $p = model(PaymentModel::class)->withBooking()->where('payments.id', $id)->first();
        if (! $p || ($this->user['role'] === 'organizer' && (int) $p['organizer_id'] !== $this->user['id'])) {
            $this->notFound();
        }
        return $p;
    }
}
