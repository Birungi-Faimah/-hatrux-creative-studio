<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Booking;
use App\Models\Site;

class BookingController extends Controller
{
    public function index(): void
    {
        $this->view('pages/book', [
            'title'       => 'Book Your Event',
            'description' => 'Book a photography or videography session with Hatrux Creative Studio — we reply within 24 hours.',
            'services'    => Site::services(),
            'packages'    => Site::packages(),
            'errors'      => Session::get('form_errors', []),
        ]);
    }

    public function store(): void
    {
        $data = array_map(
            static fn($value) => is_string($value) ? trim($value) : $value,
            $_POST
        );

        // Honeypot — bots fill this, humans never see it.
        if (!empty($data['website'])) {
            Session::flash('success', 'Thank you! Your request has been received.');
            redirect('/book');
        }

        if (!Csrf::verify($data['_token'] ?? null)) {
            Session::flashInput($_POST);
            Session::flash('error', 'Your session expired. Please try again.');
            redirect('/book');
        }

        $validator = (new Validator($data))
            ->required('name', 'Name')
            ->minLength('name', 2, 'Name')
            ->required('email', 'Email')
            ->email('email')
            ->required('phone', 'Phone number')
            ->phone('phone')
            ->required('event_type', 'Event type')
            ->in('event_type', ['Portrait & Lifestyle', 'Wedding', 'Birthday Party', 'Corporate Event', 'Product & Brand Shoot', 'Event Videography', 'Social Media Reels', 'Anniversary', 'Other'], 'event type')
            ->date('event_date', 'event date')
            ->maxLength('message', 2000, 'Message');

        $errors = $validator->errors();

        // Date must be in the future.
        if (!empty($data['event_date']) && strtotime($data['event_date']) < strtotime(date('Y-m-d'))) {
            $errors['event_date'] = 'Please choose a date in the future.';
        }

        if ($errors !== []) {
            Session::flashInput($_POST);
            Session::set('form_errors', $errors);
            Session::flash('error', 'Please check the highlighted fields.');
            redirect('/book');
        }

        Booking::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'event_type' => $data['event_type'],
            'event_date' => $data['event_date'] ?? '',
            'location'   => $data['location'] ?? '',
            'message'    => $data['message'] ?? '',
        ]);

        Session::flash('success', 'Thank you! Your request has been received — we will reply within 24 hours with a tailored quote.');
        redirect('/book');
    }
}
