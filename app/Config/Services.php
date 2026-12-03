<?php

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /*
     * public static function example($getShared = true)
     * {
     *     if ($getShared) {
     *         return static::getSharedInstance('example');
     *     }
     *
     *     return new \CodeIgniter\Example();
     * }
     */

    public static function bookingService(bool $getShared = true): \App\Services\BookingService
    {
        return $getShared ? static::getSharedInstance('bookingService') : new \App\Services\BookingService();
    }

    public static function paymentService(bool $getShared = true): \App\Services\PaymentService
    {
        return $getShared ? static::getSharedInstance('paymentService') : new \App\Services\PaymentService();
    }

    public static function ticketService(bool $getShared = true): \App\Services\TicketService
    {
        return $getShared ? static::getSharedInstance('ticketService') : new \App\Services\TicketService();
    }

    public static function qrcode(bool $getShared = true): \App\Services\QRCodeService
    {
        return $getShared ? static::getSharedInstance('qrcode') : new \App\Services\QRCodeService();
    }

    public static function eticketPdf(bool $getShared = true): \App\Services\ETicketPdfService
    {
        return $getShared ? static::getSharedInstance('eticketPdf') : new \App\Services\ETicketPdfService();
    }

    public static function reportService(bool $getShared = true): \App\Services\ReportService
    {
        return $getShared ? static::getSharedInstance('reportService') : new \App\Services\ReportService();
    }

    public static function notificationService(bool $getShared = true): \App\Services\NotificationService
    {
        return $getShared ? static::getSharedInstance('notificationService') : new \App\Services\NotificationService();
    }
}
