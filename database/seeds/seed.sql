-- Hatimuh — seed data
-- Apply with: php scripts/setup-db.php  (or paste into phpMyAdmin > SQL)
-- Safe to run more than once: rows are matched on their unique slug / email.

USE `hatimuh`;

-- Admin account -----------------------------------------------------------
-- email: admin@hatimuh.co.tz   password: Admin@123
-- Generate a new hash with: php scripts/make-password.php "your-new-password"
INSERT INTO `admin_users` (`name`, `email`, `password_hash`, `is_active`)
VALUES ('Hatimuh Admin', 'admin@hatimuh.co.tz', '$2y$10$GmEY2ktl4f5gvBqqS9UKneSmAC9A0i36SXLV.Lk703RpcdIKgeKSm', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `is_active` = 1;

-- Services ----------------------------------------------------------------
INSERT INTO `services` (`slug`, `title`, `tagline`, `description`, `icon`, `image`, `is_active`, `sort_order`) VALUES
('events', 'Events &amp; Galas', 'Corporate launches, weddings, anniversaries', 'From red-carpet arrivals to the last dance — we cover corporate galas, weddings and milestone celebrations with a documentary eye and a cinematic finish.', 'sparkles', 'assets/img/service-events.svg', 1, 1),
('birthdays', 'Birthday Parties', 'Intimate gatherings and full-blown bashes', 'Cake cutting, confetti, candle-light and that perfect first dance with Grandma. We photograph the laughter you will want to relive for decades.', 'cake', 'assets/img/service-birthday.svg', 1, 2),
('picknics', 'Picnics &amp; Getaways', 'Open-air celebrations under the sun', 'Golden-hour picnics, rooftop brunches and family getaways. We bring the quiet, warm frames that turn a simple afternoon into a keepsake.', 'leaf', 'assets/img/service-picnic.svg', 1, 3),
('tours', 'Tours &amp; Travel', 'Cityscapes, wildlife and far-flung stories', 'Travel documentaries, city tours, safari and diaspora homecoming shoots. We follow the journey and bring back a story worth telling.', 'camera', 'assets/img/service-tour.svg', 1, 4)
ON DUPLICATE KEY UPDATE
    `title` = VALUES(`title`),
    `tagline` = VALUES(`tagline`),
    `description` = VALUES(`description`),
    `icon` = VALUES(`icon`),
    `image` = VALUES(`image`),
    `sort_order` = VALUES(`sort_order`);

-- Packages ----------------------------------------------------------------
INSERT INTO `packages` (`slug`, `name`, `subtitle`, `price`, `price_note`, `duration`, `features`, `is_featured`, `is_active`, `sort_order`) VALUES
('signature', 'Signature', 'For intimate moments', '450,000', 'TZS · from', 'Up to 3 hours', '["1 professional photographer","120+ edited high-resolution photos","Online private gallery","48-hour preview delivery","Print-ready digital files"]', 0, 1, 1),
('royal', 'Royal', 'Our signature experience', '950,000', 'TZS · most chosen', 'Up to 6 hours', '["2 photographers (lead + second shooter)","350+ edited high-resolution photos","Cinematic highlight video (60s)","Custom luxury album print","24-hour preview delivery","Client styling & shot-list planning"]', 1, 1, 2),
('imperial', 'Imperial', 'For the whole celebration', '1,850,000', 'TZS · full coverage', 'Full day / multi-day', '["3 photographers + video crew","Unlimited edited photo collection","Wedding-style highlight film (3 min)","Drone & slow-motion sequences","Custom printed luxury album set","Second shooter & 12-hour coverage","Same-week full gallery delivery"]', 0, 1, 3)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `subtitle` = VALUES(`subtitle`),
    `price` = VALUES(`price`),
    `price_note` = VALUES(`price_note`),
    `duration` = VALUES(`duration`),
    `features` = VALUES(`features`),
    `is_featured` = VALUES(`is_featured`),
    `sort_order` = VALUES(`sort_order`);

-- Gallery -----------------------------------------------------------------
INSERT INTO `gallery` (`slug`, `title`, `category`, `image`, `is_active`, `sort_order`) VALUES
('golden-hour-vows', 'Golden hour vows', 'Events', 'assets/img/gallery-1.svg', 1, 1),
('the-first-dance', 'The first dance', 'Birthdays', 'assets/img/gallery-2.svg', 1, 2),
('family-picnic', 'Family picnic', 'Picnics', 'assets/img/gallery-3.svg', 1, 3),
('city-lights-tour', 'City lights tour', 'Tours', 'assets/img/gallery-4.svg', 1, 4),
('champagne-moment', 'Champagne moment', 'Events', 'assets/img/gallery-5.svg', 1, 5),
('confetti-celebration', 'Confetti celebration', 'Birthdays', 'assets/img/gallery-6.svg', 1, 6),
('safari-light', 'Safari light', 'Tours', 'assets/img/gallery-7.svg', 1, 7),
('sunset-picnic', 'Sunset picnic', 'Picnics', 'assets/img/gallery-8.svg', 1, 8)
ON DUPLICATE KEY UPDATE
    `title` = VALUES(`title`),
    `category` = VALUES(`category`),
    `image` = VALUES(`image`),
    `sort_order` = VALUES(`sort_order`);

-- Testimonials ------------------------------------------------------------
INSERT INTO `testimonials` (`slug`, `client_name`, `client_role`, `quote`, `rating`, `image`, `is_active`, `sort_order`) VALUES
('amina-hassan', 'Amina Hassan', 'Wedding, Dar es Salaam', 'They made me feel like a queen from the very first meeting. Every single photo of our wedding looks like a magazine cover — and my mother still cries at the album.', 5, 'assets/img/avatar-1.svg', 1, 1),
('joseph-mushi', 'Joseph Mushi', 'Corporate gala, 400 guests', 'Four hundred guests, and Hatimuh caught every moment without ever being in the way. The highlight video was played at our company anniversary — it was a hit.', 5, 'assets/img/avatar-2.svg', 1, 2),
('neema-peter', 'Neema Peter', '50th birthday, Zanzibar', 'We came for photos and left with a memory we will pass to our grandchildren. Professional, warm, and incredibly creative with golden-hour shots.', 5, 'assets/img/avatar-3.svg', 1, 3),
('daniel-kileo', 'Daniel Kileo', 'Family tour, Arusha', 'They turned three days of travel into a story. The gallery is stunning and delivery was on time, exactly as promised.', 5, 'assets/img/avatar-4.svg', 1, 4)
ON DUPLICATE KEY UPDATE
    `client_name` = VALUES(`client_name`),
    `client_role` = VALUES(`client_role`),
    `quote` = VALUES(`quote`),
    `rating` = VALUES(`rating`),
    `image` = VALUES(`image`),
    `sort_order` = VALUES(`sort_order`);

-- Stats -------------------------------------------------------------------
INSERT INTO `stats` (`slug`, `value`, `label`, `is_active`, `sort_order`) VALUES
('events-captured', '500+', 'Events captured', 1, 1),
('photos-delivered', '120k', 'Photos delivered', 1, 2),
('years-of-artistry', '10', 'Years of artistry', 1, 3),
('client-rating', '4.9/5', 'Client rating', 1, 4)
ON DUPLICATE KEY UPDATE
    `value` = VALUES(`value`),
    `label` = VALUES(`label`),
    `sort_order` = VALUES(`sort_order`);

-- FAQs --------------------------------------------------------------------
INSERT INTO `faqs` (`slug`, `question`, `answer`, `is_active`, `sort_order`) VALUES
('how-far-in-advance', 'How far in advance should I book?', 'For weekends and peak season (December to February) we recommend booking 4 to 8 weeks ahead. For weekday events we can usually accommodate 7 to 10 days notice. We always keep a few emergency slots open.', 1, 1),
('travel-outside-dar', 'Do you travel outside Dar es Salaam?', 'Absolutely. We cover the whole of Tanzania — Zanzibar, Arusha, Moshi, Tanga and everywhere in between. Travel, accommodation and equipment for our team are included in the quoted price, with no hidden extras.', 1, 2),
('when-do-we-receive-photos', 'When do we receive our photos?', 'A preview gallery is delivered within 24 to 48 hours. Your full edited collection is delivered within 7 to 14 days, depending on the package, and includes high-resolution files ready for printing and sharing.', 1, 3),
('what-should-we-wear', 'What should we wear?', 'You do not need to be a model. We will send you a personalised styling guide after booking — colour palettes, fabrics and shot ideas matched to your event, your outfit and the venue light. Most of our clients say the guide alone was worth the booking.', 1, 4),
('makeup-artists', 'Do you work with professional makeup artists?', 'Yes. We keep a trusted circle of makeup artists and stylists and can coordinate them for you so that the look, the outfit and the photography all speak the same language.', 1, 5),
('deposit-required', 'Is a deposit required?', 'A 50% deposit confirms your date, and the balance is due on the day of the event. Deposits are fully transferable to a new date if you need to reschedule with at least 14 days notice.', 1, 6)
ON DUPLICATE KEY UPDATE
    `question` = VALUES(`question`),
    `answer` = VALUES(`answer`),
    `sort_order` = VALUES(`sort_order`);

-- Mission / vision / goals -------------------------------------------------
INSERT INTO `site_values` (`slug`, `kind`, `title`, `body`, `is_active`, `sort_order`) VALUES
('our-mission', 'mission', 'Our Mission', 'To capture every celebration with the artistry, energy and sincerity it deserves — so that your moments are preserved in breathtaking, timeless photographs that make you look and feel like royalty, forever.', 1, 1),
('our-vision', 'vision', 'Our Vision', 'To become the most trusted and sought-after event photography studio in the region and beyond — the studio people recommend when they want their wedding, birthday, picnic or tour preserved in true magazine quality.', 1, 2),
('our-goals', 'goal', 'Our Goals', 'Deliver the Queen Experience every single time. Tell unforgettable stories in every frame. Attract and care for quality clients. Be on time, every time. And grow through referrals, reviews and real community presence.', 1, 3)
ON DUPLICATE KEY UPDATE
    `kind` = VALUES(`kind`),
    `title` = VALUES(`title`),
    `body` = VALUES(`body`),
    `sort_order` = VALUES(`sort_order`);
