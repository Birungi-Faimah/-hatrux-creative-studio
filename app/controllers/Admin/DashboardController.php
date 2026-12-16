<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\AdminUser;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Site;

class DashboardController extends Controller
{
    public function __construct()
    {
        if (!AdminUser::check()) {
            redirect('/admin/login');
        }
    }

    public function index(): void
    {
        $bookings = Booking::all();
        $messages = Message::all();

        $this->view('admin/dashboard', [
            'title'     => 'Dashboard',
            'layout'    => 'layouts/admin',
            'bookings'  => array_slice($bookings, 0, 6),
            'messages'  => array_slice($messages, 0, 6),
            'counts'    => [
                'bookings' => count($bookings),
                'messages' => count($messages),
                'services' => count(Site::services()),
                'packages' => count(Site::packages()),
            ],
        ], 'layouts/admin');
    }

    public function bookings(): void
    {
        $this->view('admin/bookings', [
            'title'    => 'Booking Requests',
            'bookings' => Booking::all(),
        ], 'layouts/admin');
    }

    public function messages(): void
    {
        $this->view('admin/messages', [
            'title'    => 'Messages',
            'messages' => Message::all(),
        ], 'layouts/admin');
    }

    public function packages(): void
    {
        $this->view('admin/packages', [
            'title'    => 'Packages',
            'packages' => Site::packages(),
        ], 'layouts/admin');
    }

    public function updateBooking(array $params): void
    {
        if (!Csrf::verify($_POST['_token'] ?? null)) {
            Session::flash('error', 'Invalid request.');
            redirect('/admin/bookings');
        }

        $id     = (int) ($params['id'] ?? 0);
        $status = (string) ($_POST['status'] ?? '');

        $allowed = ['new', 'contacted', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            Session::flash('error', 'Invalid status.');
            redirect('/admin/bookings');
        }

        Booking::setStatus($id, $status);
        Session::flash('success', 'Booking status updated.');
        redirect('/admin/bookings');
    }
}
