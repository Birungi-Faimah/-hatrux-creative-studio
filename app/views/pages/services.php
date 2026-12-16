<?php
/**
 * Services page.
 * @var array $services
 * @var array $packages
 */
$services = $services ?? [];
$packages = $packages ?? [];
?>

<!-- ===================== HERO ===================== -->
<section class="relative overflow-hidden bg-navy-950 pt-36 pb-24 text-white">
  <div class="pointer-events-none absolute -left-40 top-0 h-[36rem] w-[36rem] rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">What We Do</span>
    <h1 class="mt-5 font-display text-4xl font-bold text-white md:text-6xl">
      Professional Photography<br>
      <span class="text-gold-gradient">&amp; Videography Services</span>
    </h1>
    <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/65">
      From intimate portrait sessions to large-scale event coverage — we bring the same
      level of professionalism, creativity and care to every single project.
    </p>
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
      <a href="<?= e(url('/book')) ?>" class="btn btn-red">Book a Session</a>
      <a href="<?= e(url('/packages')) ?>" class="btn btn-ghost">View Pricing</a>
    </div>
  </div>
</section>

<!-- ===================== PHOTOGRAPHY SERVICES ===================== -->
<section class="section">
  <div class="container-x">
    <!-- Section header -->
    <div class="reveal mb-14 flex items-center gap-5">
      <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-red-600 text-white shadow-glow">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.4"/><path d="M8 6l1.6-2.4h4.8L16 6" stroke-linecap="round"/></svg>
      </span>
      <div>
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-red-600">Photography</p>
        <h2 class="font-display text-3xl font-bold text-navy-950 md:text-4xl">Photography Services</h2>
      </div>
    </div>

    <div class="space-y-8">
      <?php
      $photoServices = [
        [
          'num'   => '01',
          'title' => 'Portrait & Lifestyle Shoots',
          'sub'   => 'For individuals, couples, or small groups — studio or outdoor',
          'desc'  => 'Capturing personalities, emotions and beautiful real-life moments. Whether it\'s a solo session, a couple\'s shoot or a small group — we create images that feel authentic, natural and stunning.',
          'img'   => 'assets/img/service-events.svg',
          'features' => ['Studio or outdoor locations', '10–30 edited high-resolution photos', 'Professional lighting and direction', 'Online private gallery delivery'],
          'from'  => 'From $40',
        ],
        [
          'num'   => '02',
          'title' => 'Event Photography',
          'sub'   => 'Weddings, birthdays, parties, ceremonies',
          'desc'  => 'From the first look to the last dance — we cover weddings, birthdays, parties and ceremonies with a documentary eye and a cinematic finish. Every detail, every emotion, every moment preserved.',
          'img'   => 'assets/img/service-birthday.svg',
          'features' => ['Half day (4hrs) or full day (8hrs) coverage', '100+ edited high-resolution photos', 'Photo album and instant edits available', 'Same-week gallery delivery'],
          'from'  => 'From $160',
        ],
        [
          'num'   => '03',
          'title' => 'Product & Brand Photography',
          'sub'   => 'For businesses, online stores, content creators',
          'desc'  => 'High-quality images that elevate your brand and attract your audience. From mini brand shoots to full on-location creative productions — we make your products and brand look world-class.',
          'img'   => 'assets/img/service-picnic.svg',
          'features' => ['Mini, standard or on-location shoots', '15–30+ edited product photos', 'White background or lifestyle settings', 'Commercial usage rights included'],
          'from'  => 'From $80',
        ],
      ];
      foreach ($photoServices as $i => $svc):
        $reverse = $i % 2 !== 0;
      ?>
        <article class="reveal card overflow-hidden lg:grid lg:grid-cols-2" style="transition-delay: <?= $i * 100 ?>ms">
          <!-- Image -->
          <div class="relative aspect-[16/10] overflow-hidden bg-navy-900 <?= $reverse ? 'lg:order-2' : '' ?>">
            <img src="<?= e(asset($svc['img'])) ?>" alt="<?= e($svc['title']) ?>"
                 class="h-full w-full object-cover transition-transform duration-[1.2s] hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/60 to-transparent"></div>
            <!-- Number badge -->
            <span class="absolute left-5 top-5 grid h-10 w-10 place-items-center rounded-full bg-red-600 font-display text-sm font-bold text-white shadow-glow">
              <?= e($svc['num']) ?>
            </span>
            <!-- Price badge -->
            <span class="absolute bottom-5 right-5 rounded-full bg-white/95 px-4 py-1.5 text-sm font-bold text-red-600 shadow-lg">
              <?= e($svc['from']) ?>
            </span>
          </div>
          <!-- Content -->
          <div class="p-8 md:p-10 <?= $reverse ? 'lg:order-1' : '' ?>">
            <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-red-600"><?= e($svc['sub']) ?></span>
            <h3 class="mt-3 font-display text-2xl font-bold text-navy-950 md:text-3xl"><?= e($svc['title']) ?></h3>
            <p class="mt-4 text-sm leading-[1.85] text-navy-900/70"><?= e($svc['desc']) ?></p>
            <ul class="mt-6 space-y-2.5">
              <?php foreach ($svc['features'] as $feat): ?>
                <li class="flex items-start gap-2.5 text-sm text-navy-900/75">
                  <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                  <?= e($feat) ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <div class="mt-7 flex flex-wrap gap-3">
              <a href="<?= e(url('/book')) ?>" class="btn btn-red !px-5 !py-3 text-sm">Book This Service</a>
              <a href="<?= e(url('/packages')) ?>" class="btn btn-outline-navy !px-5 !py-3 text-sm">See Pricing</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== VIDEOGRAPHY SERVICES ===================== -->
<section class="section bg-cream/60">
  <div class="container-x">
    <!-- Section header -->
    <div class="reveal mb-14 flex items-center gap-5">
      <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-navy-950 text-white">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="15" height="13" rx="2"/><path d="m17 9 5-3v12l-5-3"/></svg>
      </span>
      <div>
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-red-600">Videography</p>
        <h2 class="font-display text-3xl font-bold text-navy-950 md:text-4xl">Videography Services</h2>
      </div>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
      <?php
      $videoServices = [
        [
          'num'   => '04',
          'emoji' => '🎬',
          'title' => 'Event Videography',
          'sub'   => 'Weddings, birthdays, ceremonies',
          'desc'  => 'Cinematic coverage of your special events from start to finish. Includes highlight video and full event coverage. Half day (4hrs) or full day (8hrs) packages available.',
          'features' => ['Half day $350 · Full day $700', 'Highlight video included', 'Full event coverage', 'Professional cinematic editing'],
          'from'  => 'From $350',
        ],
        [
          'num'   => '05',
          'emoji' => '📱',
          'title' => 'Social Media Reels',
          'sub'   => 'Instagram, TikTok, YouTube Shorts',
          'desc'  => 'Engaging short-form content for Instagram Reels, TikTok and YouTube Shorts. Single reels, packages and monthly bundles available for consistent content creation.',
          'features' => ['1 Reel $80 · 3 Reels $200', 'Monthly bundle $500 (9 reels)', '20 branded photos included in bundle', 'Platform-optimised formats'],
          'from'  => 'From $80',
        ],
        [
          'num'   => '06',
          'emoji' => '✨',
          'title' => 'Creative Storytelling',
          'sub'   => 'Brand films & visual stories',
          'desc'  => 'Turning ideas into powerful visual stories that connect and inspire. Brand films, documentaries and creative productions tailored to your vision and audience.',
          'features' => ['Custom concept development', 'Professional script and direction', 'Cinematic colour grading', 'Multiple format deliverables'],
          'from'  => 'Custom quote',
        ],
      ];
      foreach ($videoServices as $i => $svc):
      ?>
        <article class="reveal card card-hover group p-8" style="transition-delay: <?= $i * 100 ?>ms">
          <!-- Top accent -->
          <div class="absolute inset-x-0 top-0 h-1 rounded-t-[2rem] bg-red-600 scale-x-0 transition-transform duration-500 group-hover:scale-x-100 origin-left"></div>

          <div class="flex items-start justify-between">
            <span class="text-3xl"><?= $svc['emoji'] ?></span>
            <span class="rounded-full bg-red-600/10 px-3 py-1 text-xs font-bold text-red-600"><?= e($svc['from']) ?></span>
          </div>

          <span class="mt-4 block text-[10px] font-bold uppercase tracking-[0.2em] text-red-600"><?= e($svc['sub']) ?></span>
          <h3 class="mt-2 font-display text-2xl font-bold text-navy-950"><?= e($svc['title']) ?></h3>
          <p class="mt-3 text-sm leading-relaxed text-navy-900/65"><?= e($svc['desc']) ?></p>

          <ul class="mt-5 space-y-2">
            <?php foreach ($svc['features'] as $feat): ?>
              <li class="flex items-start gap-2 text-sm text-navy-900/70">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <?= e($feat) ?>
              </li>
            <?php endforeach; ?>
          </ul>

          <a href="<?= e(url('/book')) ?>" class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-red-600 transition hover:gap-3">
            Book this service
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== WHY CHOOSE US ===================== -->
<section class="section relative overflow-hidden bg-navy-950 text-white">
  <div class="pointer-events-none absolute -right-40 top-10 h-96 w-96 rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="container-x relative">
    <div class="reveal mx-auto max-w-2xl text-center mb-12">
      <span class="eyebrow eyebrow-center eyebrow-light justify-center">Why Hatrux</span>
      <h2 class="mt-4 font-display text-4xl font-bold md:text-5xl">
        Why Choose <span class="text-gold-gradient">Us</span>
      </h2>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ([
        ['🏆', 'Professional Quality',  'High-end equipment and creative excellence on every project.'],
        ['⏰', 'On Time Delivery',       'We respect your time and always deliver on schedule.'],
        ['🤝', 'Customer Focused',       'Tailored solutions designed around your vision and goals.'],
        ['✅', '100% Satisfaction',      'Your satisfaction is our priority — guaranteed every time.'],
      ] as $i => [$emoji, $title, $desc]): ?>
        <div class="reveal rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm transition hover:border-red-500/40 hover:bg-white/10"
             style="transition-delay: <?= $i * 80 ?>ms">
          <span class="text-3xl"><?= $emoji ?></span>
          <h3 class="mt-4 font-display text-lg font-bold text-white"><?= e($title) ?></h3>
          <p class="mt-2 text-sm leading-relaxed text-white/60"><?= e($desc) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== PACKAGES PREVIEW ===================== -->
<?php if (!empty($packages)): ?>
<section class="section">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center mb-12">
      <span class="eyebrow eyebrow-center justify-center">Pricing</span>
      <h2 class="mt-4 font-display text-4xl font-bold text-navy-950">
        Simple, Honest <span class="text-red-600">Pricing</span>
      </h2>
      <p class="mt-4 text-base text-navy-900/60">Starting prices in USD. Also available in KWD and UGX.</p>
    </div>
    <div class="grid gap-6 lg:grid-cols-3">
      <?php foreach ($packages as $i => $package):
          $featured = !empty($package['is_featured']);
          $features = is_array($package['features'])
              ? $package['features']
              : (json_decode((string)$package['features'], true) ?: []);
      ?>
        <article class="reveal relative flex flex-col rounded-[2rem] border p-8 transition-all duration-500 <?= $featured
            ? 'border-transparent bg-navy-950 text-white shadow-[0_30px_70px_-25px_rgba(10,22,40,0.7)] lg:-mt-4 lg:pb-10 lg:pt-10'
            : 'border-navy-900/10 bg-white hover:border-red-500/30 hover:shadow-soft' ?>"
                 style="transition-delay: <?= $i * 110 ?>ms">
          <?php if ($featured): ?>
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-red-600 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-white shadow-lg">
              Most Popular
            </span>
          <?php endif; ?>
          <p class="text-xs font-bold uppercase tracking-[0.2em] <?= $featured ? 'text-red-400' : 'text-red-600' ?>"><?= e($package['subtitle']) ?></p>
          <h3 class="mt-3 font-display text-3xl font-bold <?= $featured ? 'text-white' : 'text-navy-950' ?>"><?= e($package['name']) ?></h3>
          <div class="mt-4 flex items-end gap-2">
            <span class="font-display text-5xl font-bold <?= $featured ? 'text-gold-gradient' : 'text-navy-900' ?>"><?= e($package['price']) ?></span>
            <span class="pb-2 text-xs <?= $featured ? 'text-white/50' : 'text-navy-900/45' ?>"><?= e($package['price_note']) ?></span>
          </div>
          <p class="mt-1 text-sm <?= $featured ? 'text-white/60' : 'text-navy-900/60' ?>"><?= e($package['duration']) ?></p>
          <div class="divider-gold my-6"></div>
          <ul class="flex-1 space-y-3">
            <?php foreach ($features as $feature): ?>
              <li class="flex items-start gap-3 text-sm <?= $featured ? 'text-white/80' : 'text-navy-900/80' ?>">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-<?= $featured ? '400' : '600' ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <?= e($feature) ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= e(url('/book')) ?>" class="btn mt-7 w-full <?= $featured ? 'btn-red' : 'btn-navy' ?>">
            Choose <?= e($package['name']) ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="reveal mt-8 text-center text-sm text-navy-900/55">
      Need a custom package?
      <a href="<?= e(url('/contact')) ?>" class="font-bold text-red-600 underline underline-offset-4 hover:text-red-700">Request a custom quote →</a>
    </p>
  </div>
</section>
<?php endif; ?>

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-navy-950 py-24 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-red-600/15 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Get Started</span>
    <h2 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold md:text-5xl">
      Let's Create Something <span class="text-gold-gradient">Amazing Together</span>
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/65">
      Whether it's a moment, a brand, or a story — we are here to bring it to life.
    </p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-red">Book a Session</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
