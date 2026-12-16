<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Site;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('pages/home', [
            'title'       => 'Premium Event Photography in Dar es Salaam',
            'description' => 'Hatimuh is a premium event photography studio covering weddings, birthday parties, picnics and tours across Tanzania. Make your event unforgettable.',
            'services'    => Site::services(),
            'packages'    => Site::packages(),
            'gallery'     => Site::gallery(),
            'testimonials'=> Site::testimonials(),
            'stats'       => Site::stats(),
            'faqs'        => Site::faqs(),
            'values'      => Site::values(),
        ]);
    }
}
