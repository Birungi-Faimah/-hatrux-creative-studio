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
            'title'       => 'Hatrux Creative Studio — Kampala Uganda',
            'description' => 'Hatrux Creative Studio is a professional photography and videography studio in Kampala, Uganda. Capturing Vision. Building Brands. Creating Impact.',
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
