<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Message;
use App\Models\Subscriber;
use App\Models\Site;

class PageController extends Controller
{
    public function services(): void
    {
        $this->view('pages/services', [
            'title'       => 'Event Photography Services',
            'description' => 'Professional photography and videography services by Hatrux Creative Studio — portrait, events, brand and video.',
            'services'    => Site::services(),
            'packages'    => Site::packages(),
        ]);
    }

    public function gallery(): void
    {
        $this->view('pages/gallery', [
            'title'       => 'Gallery',
            'description' => 'Our portfolio — portraits, events, brand shoots and videography by Hatrux Creative Studio, Kampala.',
            'gallery'     => Site::gallery(),
        ]);
    }

    public function packages(): void
    {
        $this->view('pages/packages', [
            'title'       => 'Packages & Pricing',
            'description' => 'Photography and videography packages with transparent pricing in USD, KWD and UGX.',
            'packages'    => Site::packages(),
            'faqs'        => Site::faqs(),
        ]);
    }

    public function about(): void
    {
        $this->view('pages/about', [
            'title'       => 'About Hatrux Creative Studio',
            'description' => 'The mission, vision and goals behind Hatrux Creative Studio — capturing vision, building brands, creating impact.',
            'values'      => Site::values(),
            'stats'       => Site::stats(),
            'testimonials'=> Site::testimonials(),
        ]);
    }

    public function contact(): void
    {
        $this->view('pages/contact', [
            'title'       => 'Contact Us',
            'description' => 'Contact Hatrux Creative Studio — bookings, quotes and questions. We reply within 24 hours.',
            'contact'     => config('app.contact'),
            'social'      => config('app.social'),
        ]);
    }

    /* ------------------------------------------------------------------ */

    public function submitContact(): void
    {
        $data = $this->requestData();

        if (!Csrf::verify($data['_token'] ?? null)) {
            $this->fail('Your session expired. Please try again.', 'contact', 419);
        }

        $validator = (new Validator($data))
            ->required('name', 'Name')
            ->required('email', 'Email')
            ->email('email')
            ->required('message', 'Message')
            ->minLength('message', 10, 'Message')
            ->maxLength('message', 2000, 'Message');

        if ($validator->fails()) {
            $this->fail('Please check the highlighted fields.', 'contact', 422, $validator->errors());
        }

        Message::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'subject' => $data['subject'] ?? null,
            'body'    => $data['message'],
        ]);

        Session::flash('success', 'Thank you! Your message has been received — we will reply within 24 hours.');
        redirect('/contact');
    }

    public function subscribe(): void
    {
        $data = $this->requestData();
        $isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

        if (!Csrf::verify($data['_token'] ?? null)) {
            if ($isAjax) {
                $this->json(['ok' => false, 'message' => 'Session expired. Please refresh and try again.'], 419);
            }
            $this->fail('Session expired. Please try again.', '/', 419);
        }

        $email = trim((string) ($data['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if ($isAjax) {
                $this->json(['ok' => false, 'message' => 'Please enter a valid email address.'], 422);
            }
            $this->fail('Please enter a valid email address.', '/', 422);
        }

        $ok = Subscriber::subscribe($email);

        if ($isAjax) {
            $this->json([
                'ok'      => $ok,
                'message' => $ok ? 'You are on the list — welcome to the family!' : 'Something went wrong. Please try again.',
            ], $ok ? 200 : 500);
        }

        Session::flash($ok ? 'success' : 'error', $ok ? 'You are on the list — welcome!' : 'Something went wrong. Please try again.');
        redirect('/');
    }

    /* ------------------------------------------------------------------ */

    protected function requestData(): array
    {
        return array_map(
            static fn($value) => is_string($value) ? trim($value) : $value,
            $_POST
        );
    }

    protected function fail(string $message, string $redirect, int $status = 302, array $errors = []): never
    {
        Session::flashInput($_POST);
        Session::flash('error', $message);
        Session::set('form_errors', $errors);
        if ($status === 419 || $status === 422) {
            // Re-render the originating form with errors.
            $this->view('pages/contact', [
                'title'   => 'Contact Us',
                'contact' => config('app.contact'),
                'social'  => config('app.social'),
                'errors'  => $errors,
                'status'  => $status,
            ]);
            exit;
        }
        redirect($redirect);
    }
}
