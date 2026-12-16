<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use Throwable;

/**
 * Read-mostly site content. Falls back to bundled defaults when the
 * database is not yet configured, so the site always renders.
 */
class Site
{
    private static array $cache = [];

    public static function services(): array
    {
        return self::$cache['services'] ??= self::fromDb(
            'SELECT id, slug, title, tagline, description, icon, image, sort_order FROM services WHERE is_active = 1 ORDER BY sort_order ASC, id ASC',
            self::defaultServices()
        );
    }

    public static function packages(): array
    {
        return self::$cache['packages'] ??= self::fromDb(
            'SELECT id, slug, name, subtitle, price, price_note, duration, features, is_featured, sort_order FROM packages WHERE is_active = 1 ORDER BY sort_order ASC, id ASC',
            self::defaultPackages()
        );
    }

    public static function gallery(): array
    {
        return self::$cache['gallery'] ??= self::fromDb(
            'SELECT id, title, category, image, sort_order FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC, id ASC',
            self::defaultGallery()
        );
    }

    public static function testimonials(): array
    {
        return self::$cache['testimonials'] ??= self::fromDb(
            'SELECT id, client_name, client_role, quote, rating, image, sort_order FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC',
            self::defaultTestimonials()
        );
    }

    public static function stats(): array
    {
        return self::$cache['stats'] ??= self::fromDb(
            'SELECT value, label, sort_order FROM stats WHERE is_active = 1 ORDER BY sort_order ASC, id ASC',
            self::defaultStats()
        );
    }

    public static function faqs(): array
    {
        return self::$cache['faqs'] ??= self::fromDb(
            'SELECT id, question, answer, sort_order FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC',
            self::defaultFaqs()
        );
    }

    public static function values(): array
    {
        return self::$cache['values'] ??= self::fromDb(
            'SELECT id, kind, title, body, sort_order FROM site_values WHERE is_active = 1 ORDER BY sort_order ASC, id ASC',
            self::defaultValues()
        );
    }

    /* ------------------------------------------------------------------ */
    /* Defaults                                                            */
    /* ------------------------------------------------------------------ */

    private static function defaultServices(): array
    {
        return [
            [
                'id' => 1, 'slug' => 'events', 'icon' => 'sparkles',
                'title' => 'Events & Galas',
                'tagline' => 'Corporate launches, weddings, anniversaries',
                'description' => 'From red-carpet arrivals to the last dance — we cover corporate galas, weddings and milestone celebrations with a documentary eye and a cinematic finish.',
                'image' => 'assets/img/service-events.svg',
            ],
            [
                'id' => 2, 'slug' => 'birthdays', 'icon' => 'cake',
                'title' => 'Birthday Parties',
                'tagline' => 'Intimate gatherings and full-blown bashes',
                'description' => 'Cake cutting, confetti, candle-light and that perfect first dance with Grandma. We photograph the laughter you will want to relive for decades.',
                'image' => 'assets/img/service-birthday.svg',
            ],
            [
                'id' => 3, 'slug' => 'picknics', 'icon' => 'leaf',
                'title' => 'Picnics & Getaways',
                'tagline' => 'Open-air celebrations under the sun',
                'description' => 'Golden-hour picnics, rooftop brunches and family getaways. We bring the quiet, warm frames that turn a simple afternoon into a keepsake.',
                'image' => 'assets/img/service-picnic.svg',
            ],
            [
                'id' => 4, 'slug' => 'tours', 'icon' => 'camera',
                'title' => 'Tours & Travel',
                'tagline' => 'Cityscapes, wildlife and far-flung stories',
                'description' => 'Travel documentaries, city tours, safari and diaspora homecoming shoots. We follow the journey and bring back a story worth telling.',
                'image' => 'assets/img/service-tour.svg',
            ],
        ];
    }

    private static function defaultPackages(): array
    {
        return [
            [
                'id' => 1, 'slug' => 'signature', 'name' => 'Signature', 'is_featured' => false, 'sort_order' => 1,
                'subtitle' => 'For intimate moments',
                'price' => '450,000', 'price_note' => 'TZS · from',
                'duration' => 'Up to 3 hours',
                'features' => [
                    '1 professional photographer',
                    '120+ edited high-resolution photos',
                    'Online private gallery',
                    '48-hour preview delivery',
                    'Print-ready digital files',
                ],
            ],
            [
                'id' => 2, 'slug' => 'royal', 'name' => 'Royal', 'is_featured' => true, 'sort_order' => 2,
                'subtitle' => 'Our signature experience',
                'price' => '950,000', 'price_note' => 'TZS · most chosen',
                'duration' => 'Up to 6 hours',
                'features' => [
                    '2 photographers (lead + second shooter)',
                    '350+ edited high-resolution photos',
                    'Cinematic highlight video (60s)',
                    'Custom luxury album print',
                    '24-hour preview delivery',
                    'Client styling & shot-list planning',
                ],
            ],
            [
                'id' => 3, 'slug' => 'imperial', 'name' => 'Imperial', 'is_featured' => false, 'sort_order' => 3,
                'subtitle' => 'For the whole celebration',
                'price' => '1,850,000', 'price_note' => 'TZS · full coverage',
                'duration' => 'Full day / multi-day',
                'features' => [
                    '3 photographers + video crew',
                    'Unlimited edited photo collection',
                    'Wedding-style highlight film (3 min)',
                    'Drone & slow-motion sequences',
                    'Custom printed luxury album set',
                    'Second shooter & 12-hour coverage',
                    'Same-week full gallery delivery',
                ],
            ],
        ];
    }

    private static function defaultGallery(): array
    {
        return [
            ['id' => 1, 'title' => 'Golden hour vows', 'category' => 'Events', 'image' => 'assets/img/gallery-1.svg'],
            ['id' => 2, 'title' => 'The first dance', 'category' => 'Birthdays', 'image' => 'assets/img/gallery-2.svg'],
            ['id' => 3, 'title' => 'Family picnic', 'category' => 'Picnics', 'image' => 'assets/img/gallery-3.svg'],
            ['id' => 4, 'title' => 'City lights tour', 'category' => 'Tours', 'image' => 'assets/img/gallery-4.svg'],
            ['id' => 5, 'title' => 'Champagne moment', 'category' => 'Events', 'image' => 'assets/img/gallery-5.svg'],
            ['id' => 6, 'title' => 'Confetti celebration', 'category' => 'Birthdays', 'image' => 'assets/img/gallery-6.svg'],
            ['id' => 7, 'title' => 'Safari light', 'category' => 'Tours', 'image' => 'assets/img/gallery-7.svg'],
            ['id' => 8, 'title' => 'Sunset picnic', 'category' => 'Picnics', 'image' => 'assets/img/gallery-8.svg'],
        ];
    }

    private static function defaultTestimonials(): array
    {
        return [
            [
                'id' => 1, 'client_name' => 'Amina Hassan', 'client_role' => 'Wedding, Dar es Salaam', 'rating' => 5,
                'quote' => 'They made me feel like a queen from the very first meeting. Every single photo of our wedding looks like a magazine cover — and my mother still cries at the album.',
                'image' => 'assets/img/avatar-1.svg',
            ],
            [
                'id' => 2, 'client_name' => 'Joseph Mushi', 'client_role' => 'Corporate gala, 400 guests', 'rating' => 5,
                'quote' => 'Four hundred guests, and Hatimuh caught every moment without ever being in the way. The highlight video was played at our company anniversary — it was a hit.',
                'image' => 'assets/img/avatar-2.svg',
            ],
            [
                'id' => 3, 'client_name' => 'Neema Peter', 'client_role' => '50th birthday, Zanzibar', 'rating' => 5,
                'quote' => 'We came for photos and left with a memory we will pass to our grandchildren. Professional, warm, and incredibly creative with golden-hour shots.',
                'image' => 'assets/img/avatar-3.svg',
            ],
            [
                'id' => 4, 'client_name' => 'Daniel Kileo', 'client_role' => 'Family tour, Arusha', 'rating' => 5,
                'quote' => 'They turned three days of travel into a story. The gallery is stunning and delivery was on time, exactly as promised.',
                'image' => 'assets/img/avatar-4.svg',
            ],
        ];
    }

    private static function defaultStats(): array
    {
        return [
            ['id' => 1, 'value' => '500+', 'label' => 'Events captured'],
            ['id' => 2, 'value' => '120k', 'label' => 'Photos delivered'],
            ['id' => 3, 'value' => '10', 'label' => 'Years of artistry'],
            ['id' => 4, 'value' => '4.9/5', 'label' => 'Client rating'],
        ];
    }

    private static function defaultFaqs(): array
    {
        return [
            [
                'id' => 1, 'question' => 'How far in advance should I book?',
                'answer' => 'For weekends and peak season (December to February) we recommend booking 4 to 8 weeks ahead. For weekday events we can usually accommodate 7 to 10 days notice. We always keep a few emergency slots open.',
            ],
            [
                'id' => 2, 'question' => 'Do you travel outside Dar es Salaam?',
                'answer' => 'Absolutely. We cover the whole of Tanzania — Zanzibar, Arusha, Moshi, Tanga and everywhere in between. Travel, accommodation and equipment for our team are included in the quoted price, with no hidden extras.',
            ],
            [
                'id' => 3, 'question' => 'When do we receive our photos?',
                'answer' => 'A preview gallery is delivered within 24 to 48 hours. Your full edited collection is delivered within 7 to 14 days, depending on the package, and includes high-resolution files ready for printing and sharing.',
            ],
            [
                'id' => 4, 'question' => 'What should we wear?',
                'answer' => 'You do not need to be a model. We will send you a personalised styling guide after booking — colour palettes, fabrics and shot ideas matched to your event, your outfit and the venue light. Most of our clients say the guide alone was worth the booking.',
            ],
            [
                'id' => 5, 'question' => 'Do you work with professional makeup artists?',
                'answer' => 'Yes. We keep a trusted circle of makeup artists and stylists and can coordinate them for you so that the look, the outfit and the photography all speak the same language.',
            ],
            [
                'id' => 6, 'question' => 'Is a deposit required?',
                'answer' => 'A 50% deposit confirms your date, and the balance is due on the day of the event. Deposits are fully transferable to a new date if you need to reschedule with at least 14 days notice.',
            ],
        ];
    }

    private static function defaultValues(): array
    {
        return [
            [
                'id' => 1, 'kind' => 'mission',
                'title' => 'Our Mission',
                'body' => 'To capture every celebration with the artistry, energy and sincerity it deserves — so that your moments are preserved in breathtaking, timeless photographs that make you look and feel like royalty, forever.',
            ],
            [
                'id' => 2, 'kind' => 'vision',
                'title' => 'Our Vision',
                'body' => 'To become the most trusted and sought-after event photography studio in the region and beyond — the studio people recommend when they want their wedding, birthday, picnic or tour preserved in true magazine quality.',
            ],
            [
                'id' => 3, 'kind' => 'goal',
                'title' => 'Our Goals',
                'body' => 'Deliver the Queen Experience every single time. Tell unforgettable stories in every frame. Attract and care for quality clients. Be on time, every time. And grow through referrals, reviews and real community presence.',
            ],
        ];
    }

    /* ------------------------------------------------------------------ */

    /**
     * Run a query, falling back to defaults when the database is unavailable.
     */
    private static function fromDb(string $sql, array $fallback): array
    {
        try {
            $rows = Database::instance()->fetchAll($sql);
            return $rows === [] ? $fallback : $rows;
        } catch (Throwable) {
            return $fallback;
        }
    }
}
