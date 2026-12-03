<?php

namespace App\Controllers;

/**
 * POST /webhooks/payment - callback payment gateway.
 * Tidak memakai sesi login & dikecualikan dari CSRF, tetapi WAJIB lolos verifikasi signature.
 */
class WebhookController extends BaseController
{
    public function payment()
    {
        $raw       = (string) $this->request->getBody();
        $signature = $this->request->getHeaderLine('X-Signature') ?: null;

        $result = service('paymentService')->handleNotification($raw, $signature);

        return $this->response->setStatusCode($result['status'])->setJSON(['message' => $result['message']]);
    }
}
