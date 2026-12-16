-- Hatrux Creative Studio — seed data
USE `hatimuh`;

-- Admin account -----------------------------------------------------------
-- email: admin@hatrux.studio   password: Admin@123
INSERT INTO `admin_users` (`name`, `email`, `password_hash`, `is_active`)
VALUES ('Hatrux Admin', 'admin@hatrux.studio', '$2y$10$GmEY2ktl4f5gvBqqS9UKneSmAC9A0i36SXLV.Lk703RpcdIKgeKSm', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `is_active` = 1;

-- Services ----------------------------------------------------------------
INSERT INTO `services` (`slug`, `title`, `tagline`, `description`, `icon`, `image`, `is_active`, `sort_order`) VALUES
('portrait-lifestyle', 'Portrait & Lifestyle', 'For individuals, couples &amp; small groups', 'Capturing personalities, emotions and beautiful real-life moments — studio or outdoor. We bring out the best version of you in every frame.', 'user', 'assets/img/service-events.svg', 1, 1),
('event-photography', 'Event Photography', 'Weddings, birthdays, parties, ceremonies', 'From the first look to the last dance — we cover weddings, birthdays, parties and ceremonies with a documentary eye and a cinematic finish.', 'calendar', 'assets/img/service-birthday.svg', 1, 2),
('product-brand', 'Product &amp; Brand', 'For businesses &amp; content creators', 'High-quality images that elevate your brand and attract your audience. From mini brand shoots to full on-location creative productions.', 'shopping-bag', 'assets/img/service-picnic.svg', 1, 3),
('event-videography', 'Event Videography', 'Cinematic coverage start to finish', 'Full cinematic coverage of your special events — weddings, birthdays, ceremonies. Includes highlight video and full event coverage.', 'video', 'assets/img/service-tour.svg', 1, 4),
('social-media-reels', 'Social Media Reels', 'Instagram, TikTok, YouTube Shorts', 'Engaging short-form content for Instagram Reels, TikTok and YouTube Shorts. Single reels, packages and monthly bundles available.', 'film', 'assets/img/service-events.svg', 1, 5),
('creative-storytelling', 'Creative Storytelling', 'Turning ideas into powerful visual stories', 'We turn your ideas into powerful visual stories that connect and inspire — brand films, documentaries and creative productions.', 'sparkles', 'assets/img/service-birthday.svg', 1, 6)
ON DUPLICATE KEY UPDATE
    `title` = VALUES(`title`), `tagline` = VALUES(`tagline`),
    `description` = VALUES(`description`), `icon` = VALUES(`icon`),
    `image` = VALUES(`image`), `sort_order` = VALUES(`sort_order`);

-- Packages ----------------------------------------------------------------
INSERT INTO `packages` (`slug`, `name`, `subtitle`, `price`, `price_note`, `duration`, `features`, `is_featured`, `is_active`, `sort_order`) VALUES
('basic', 'Basic', 'Portrait &amp; Lifestyle', '$40', 'USD · from', '1 hour', '["1 professional photographer","10 edited high-resolution photos","Online private gallery","48-hour delivery","Print-ready digital files"]', 0, 1, 1),
('standard', 'Standard', 'Most popular choice', '$80', 'USD · most chosen', '2 hours', '["1 professional photographer","20 edited high-resolution photos","1 short reel included","Online private gallery","24-hour preview delivery","Print-ready digital files"]', 1, 1, 2),
('premium', 'Premium', 'Full creative experience', '$160', 'USD · full package', '3 hours', '["1 professional photographer","30 edited high-resolution photos","2 reels + short video","Online private gallery","Same-day preview delivery","Print-ready digital files","Client styling consultation"]', 0, 1, 3)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`), `subtitle` = VALUES(`subtitle`),
    `price` = VALUES(`price`), `price_note` = VALUES(`price_note`),
    `duration` = VALUES(`duration`), `features` = VALUES(`features`),
    `is_featured` = VALUES(`is_featured`), `sort_order` = VALUES(`sort_order`);

-- Gallery -----------------------------------------------------------------
INSERT INTO `gallery` (`slug`, `title`, `category`, `image`, `is_active`, `sort_order`) VALUES
('portrait-session-1', 'Portrait session', 'Portrait', 'assets/img/gallery-1.svg', 1, 1),
('wedding-ceremony', 'Wedding ceremony', 'Events', 'assets/img/gallery-2.svg', 1, 2),
('brand-shoot', 'Brand shoot', 'Brand', 'assets/img/gallery-3.svg', 1, 3),
('event-coverage', 'Event coverage', 'Events', 'assets/img/gallery-4.svg', 1, 4),
('lifestyle-shoot', 'Lifestyle shoot', 'Portrait', 'assets/img/gallery-5.svg', 1, 5),
('birthday-party', 'Birthday party', 'Events', 'assets/img/gallery-6.svg', 1, 6),
('product-photography', 'Product photography', 'Brand', 'assets/img/gallery-7.svg', 1, 7),
('creative-reel', 'Creative reel', 'Video', 'assets/img/gallery-8.svg', 1, 8)
ON DUPLICATE KEY UPDATE
    `title` = VALUES(`title`), `category` = VALUES(`category`),
    `image` = VALUES(`image`), `sort_order` = VALUES(`sort_order`);

-- Testimonials ------------------------------------------------------------
INSERT INTO `testimonials` (`slug`, `client_name`, `client_role`, `quote`, `rating`, `image`, `is_active`, `sort_order`) VALUES
('amina-k', 'Amina K.', 'Wedding, Kampala', 'Hatrux captured every emotion of our wedding day perfectly. The photos look like they belong in a magazine. Absolutely professional and creative.', 5, 'assets/img/avatar-1.svg', 1, 1),
('joseph-m', 'Joseph M.', 'Corporate Event, 300 guests', 'They covered our entire corporate gala without missing a single moment. The highlight video was a hit at our annual review. Highly recommended.', 5, 'assets/img/avatar-2.svg', 1, 2),
('neema-p', 'Neema P.', 'Brand Shoot, Kampala', 'Our product photos have never looked this good. Sales went up after we updated our social media with the Hatrux brand shoot. Worth every shilling.', 5, 'assets/img/avatar-3.svg', 1, 3),
('daniel-k', 'Daniel K.', 'Birthday Party', 'On time, professional and incredibly talented. The reels they made for my birthday went viral on Instagram. Will book again for sure.', 5, 'assets/img/avatar-4.svg', 1, 4)
ON DUPLICATE KEY UPDATE
    `client_name` = VALUES(`client_name`), `client_role` = VALUES(`client_role`),
    `quote` = VALUES(`quote`), `rating` = VALUES(`rating`),
    `image` = VALUES(`image`), `sort_order` = VALUES(`sort_order`);

-- Stats -------------------------------------------------------------------
INSERT INTO `stats` (`slug`, `value`, `label`, `is_active`, `sort_order`) VALUES
('events-covered', '300+', 'Events covered', 1, 1),
('photos-delivered', '50k+', 'Photos delivered', 1, 2),
('happy-clients', '200+', 'Happy clients', 1, 3),
('satisfaction', '100%', 'Satisfaction guaranteed', 1, 4)
ON DUPLICATE KEY UPDATE
    `value` = VALUES(`value`), `label` = VALUES(`label`),
    `sort_order` = VALUES(`sort_order`);

-- FAQs --------------------------------------------------------------------
INSERT INTO `faqs` (`slug`, `question`, `answer`, `is_active`, `sort_order`) VALUES
('how-to-book', 'How do I book a session?', 'Simply fill out the booking form on our website or send us a message on WhatsApp at +965 41131988. We will get back to you within 24 hours with availability and a tailored quote.', 1, 1),
('travel-outside-kampala', 'Do you travel outside Kampala?', 'Yes. We cover all of Uganda and can travel internationally. Travel and accommodation costs are included in your quote with no hidden extras.', 1, 2),
('how-long-for-photos', 'How long until we receive our photos?', 'A preview gallery is delivered within 24 to 48 hours. Your full edited collection is ready within 7 to 14 days depending on the package.', 1, 3),
('currencies-accepted', 'What currencies do you accept?', 'We accept USD (Dollars), KWD (Kuwaiti Dinar) and UGX (Ugandan Shillings). All prices are listed in all three currencies on our packages page.', 1, 4),
('deposit-required', 'Is a deposit required to confirm a booking?', 'Yes, a 50% deposit confirms your date. The balance is due on the day of the shoot. Deposits are transferable to a new date with at least 7 days notice.', 1, 5),
('what-is-included', 'What is included in every package?', 'Every package includes professional editing, an online private gallery, and print-ready digital files. Higher packages include reels, videos and styling consultations.', 1, 6)
ON DUPLICATE KEY UPDATE
    `question` = VALUES(`question`), `answer` = VALUES(`answer`),
    `sort_order` = VALUES(`sort_order`);

-- Mission / Vision / Goals ------------------------------------------------
INSERT INTO `site_values` (`slug`, `kind`, `title`, `body`, `is_active`, `sort_order`) VALUES
('our-mission', 'mission', 'Our Mission', 'To capture every moment with artistry, precision and sincerity — delivering professional photography and videography that brings your vision to life and builds your brand with impact.', 1, 1),
('our-vision', 'vision', 'Our Vision', 'To become the most trusted creative studio in the region — the team people call when they want their story told with quality, creativity and professionalism.', 1, 2),
('our-goals', 'goal', 'Our Goals', 'Deliver professional quality every single time. Be on time, every time. Keep clients at the centre of everything we do. Grow through referrals, reviews and real creative excellence.', 1, 3)
ON DUPLICATE KEY UPDATE
    `kind` = VALUES(`kind`), `title` = VALUES(`title`),
    `body` = VALUES(`body`), `sort_order` = VALUES(`sort_order`);
