<?php
/**
 * About page.
 * @var array $values
 * @var array $stats
 * @var array $testimonials
 */
$values       = $values       ?? [];
$stats        = $stats        ?? [];
$testimonials = $testimonials ?? [];
$valueMeta = [
    'mission' => ['label' => 'Mission', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2z"/>'],
    'vision'  => ['label' => 'Vision',  'icon' => '<path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>'],
    'goal'    => ['label' => 'Goal',    'icon' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4" fill="currentColor"/>'],
];
$offerServices = [
    ['<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',                                                                                    'Portrait & Lifestyle',  'Capturing personalities, emotions and beautiful real-life moments — studio or outdoor.'],
    ['<rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.4"/><path d="M8 6l1.6-2.4h4.8L16 6"/>',                                                    'Event Photography',     'Weddings, birthdays, parties, ceremonies — we capture every detail.'],
    ['<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',                                                    'Product & Brand',       'High-quality images that elevate your brand and attract your audience.'],
    ['<rect x="2" y="6" width="15" height="13" rx="2"/><path d="m17 9 5-3v12l-5-3"/>',                                                                                         'Event Videography',     'Cinematic coverage of your special events from start to finish.'],
    ['<rect x="2" y="2" width="20" height="20" rx="5"/><path d="m10 8 6 4-6 4V8z"/>',                                                                                          'Social Media Reels',    'Engaging short-form content for Instagram, TikTok and YouTube Shorts.'],
    ['<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>',                                                             'Creative Storytelling', 'Turning ideas into powerful visual stories that connect and inspire.'],
];
?>

<!-- ===================== HERO ===================== -->
<section class="relative overflow-hidden bg-navy-950 pt-36 pb-24 text-white">
  <div class="pointer-events-none absolute -left-40 top-0 h-[36rem] w-[36rem] rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 top-1/2 h-80 w-80 -translate-y-1/2 rounded-full bg-navy-700/50 blur-3xl"></div>
  <div class="container-x relative">
    <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
      <div>
        <span class="eyebrow eyebrow-light">About Us</span>
        <h1 class="mt-5 font-display text-4xl font-bold leading-tight text-white md:text-6xl">
          We Capture Moments.<br>
          <span class="text-gold-gradient">We Create Stories.</span>
        </h1>
        <p class="mt-6 max-w-lg text-base leading-relaxed text-white/65">
          Hatrux Creative Studio is a professional photography and videography studio
          based in Kampala, Uganda. We bring your vision to life — from portraits and
          events to brand shoots and cinematic reels.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
          <a href="<?= e(url('/book')) ?>" class="btn btn-red">Book a Session</a>
          <a href="<?= e(url('/services')) ?>" class="btn btn-ghost">Our Services</a>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <?php foreach ($stats as $stat): ?>
          <div class="reveal rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm transition hover:border-red-500/40 hover:bg-white/10">
            <p class="font-display text-4xl font-bold text-gold-gradient"><?= e($stat['value']) ?></p>
            <p class="mt-2 text-xs font-semibold uppercase tracking-[0.18em] text-white/50"><?= e($stat['label']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/../partials/marquee.php'; ?>

<!-- ===================== OUR STORY ===================== -->
<section class="section relative">
  <div class="container-x grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
    <div class="reveal relative">
      <div class="overflow-hidden rounded-[2.5rem] shadow-soft border border-navy-900/10">
        <img src="<?= e(asset('img/about-1.svg')) ?>" alt="Hatrux Creative Studio" class="aspect-[4/5] w-full object-cover">
      </div>
      <div class="absolute -bottom-6 -right-4 hidden w-56 rounded-2xl border border-navy-900/10 bg-white p-5 shadow-2xl sm:block">
        <div class="flex items-center gap-3">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-600 text-white">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          </span>
          <div>
            <p class="text-sm font-bold text-navy-950">100% Satisfaction</p>
            <p class="text-xs text-navy-900/50">Guaranteed</p>
          </div>
        </div>
        <div class="mt-3 flex items-center gap-1">
          <?php for ($i = 0; $i < 5; $i++): ?>
            <svg class="h-3.5 w-3.5 text-red-500" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
          <?php endfor; ?>
          <span class="ml-1 text-xs font-semibold text-navy-900">5.0</span>
        </div>
      </div>
    </div>

    <div class="reveal">
      <span class="eyebrow">Our Story</span>
      <h2 class="mt-4 font-display text-3xl font-bold text-navy-950 md:text-4xl">
        Built on passion.<br><span class="text-red-600">Driven by creativity.</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-navy-900/70">
        Hatrux Creative Studio was born from a simple belief — every moment deserves to be
        captured with intention, skill and heart. We are a team of passionate creatives
        dedicated to delivering world-class photography and videography that tells your story
        the way it deserves to be told.
      </p>
      <p class="mt-4 text-base leading-relaxed text-navy-900/70">
        From intimate portrait sessions to large-scale event coverage, from brand shoots to
        cinematic reels — we bring the same level of professionalism, creativity and care
        to every single project.
      </p>
      <div class="mt-8 grid gap-4 sm:grid-cols-2">
        <?php foreach ([
          ['Professional Quality', 'High-end equipment and creative excellence on every shoot.'],
          ['On Time Delivery',     'We respect your time and always deliver on schedule.'],
          ['Customer Focused',     'Tailored solutions designed around your vision and goals.'],
          ['Creative Excellence',  'Artistic direction and cinematic finishing on every project.'],
        ] as [$title, $body]): ?>
          <div class="flex items-start gap-3 rounded-2xl border border-navy-900/08 bg-cream/60 p-4">
            <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-red-600 text-white">
              <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
            <div>
              <p class="text-sm font-bold text-navy-950"><?= e($title) ?></p>
              <p class="mt-0.5 text-xs leading-relaxed text-navy-900/60"><?= e($body) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ===================== MISSION / VISION / GOAL ===================== -->
<section class="section relative overflow-hidden bg-navy-950 text-white">
  <div class="pointer-events-none absolute -right-40 top-10 h-96 w-96 rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full bg-navy-700/50 blur-3xl"></div>
  <div class="container-x relative">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center eyebrow-light justify-center">Why We Exist</span>
      <h2 class="mt-5 font-display text-4xl font-bold md:text-5xl">
        Our Mission, Vision &amp; <span class="text-gold-gradient">Goal</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-white/60">
        Photography and videography are not just our job — they are our craft, our purpose and our promise.
      </p>
    </div>
    <div class="mt-14 grid gap-6 lg:grid-cols-3">
      <?php foreach ($values as $i => $value):
          $meta = $valueMeta[$value['kind'] ?? 'goal'] ?? $valueMeta['goal'];
      ?>
        <article class="reveal group relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-8 backdrop-blur-sm transition duration-500 hover:border-red-500/50 hover:bg-white/10"
                 style="transition-delay: <?= $i * 110 ?>ms">
          <div class="absolute inset-x-0 top-0 h-1 rounded-t-[2rem] bg-red-600 opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
          <div class="flex items-center justify-between">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-red-600 text-white shadow-glow">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $meta['icon'] ?></svg>
            </span>
            <span class="rounded-full border border-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-white/40"><?= e($meta['label']) ?></span>
          </div>
          <h3 class="mt-6 font-display text-2xl font-bold text-white"><?= e($value['title']) ?></h3>
          <p class="mt-4 text-sm leading-[1.85] text-white/65"><?= e($value['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="reveal mt-10 rounded-[2rem] border border-white/10 bg-white/5 p-8 backdrop-blur-sm">
      <p class="text-center text-xs font-bold uppercase tracking-[0.22em] text-red-400 mb-6">Our Commitments</p>
      <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ([
          'Deliver professional quality every single time',
          'Be on time — every time, no exceptions',
          'Keep clients at the centre of everything we do',
          'Tell unforgettable stories in every frame',
          'Grow through referrals, reviews and real excellence',
          'Keep raising the standard of our craft',
        ] as $goal): ?>
          <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <span class="text-sm leading-relaxed text-white/70"><?= e($goal) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ===================== WHAT WE OFFER ===================== -->
<section class="section">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">What We Offer</span>
      <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
        Photography &amp; <span class="text-red-600">Videography</span>
      </h2>
    </div>
    <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($offerServices as $i => [$icon, $title, $desc]): ?>
        <article class="card card-hover reveal group p-7" style="transition-delay: <?= $i * 80 ?>ms">
          <div class="flex items-start justify-between">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-navy-950 text-white transition-colors duration-300 group-hover:bg-red-600">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg>
            </span>
            <span class="grid h-8 w-8 place-items-center rounded-full border border-navy-900/10 text-navy-900/30 transition group-hover:border-red-500 group-hover:bg-red-600 group-hover:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
            </span>
          </div>
          <h3 class="mt-5 font-display text-xl font-bold text-navy-950"><?= e($title) ?></h3>
          <p class="mt-2 text-sm leading-relaxed text-navy-900/65"><?= e($desc) ?></p>
          <a href="<?= e(url('/services')) ?>" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 transition hover:gap-3">
            Learn more
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="section relative overflow-hidden bg-cream/60">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Client Reviews</span>
      <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
        What Our <span class="text-red-600">Clients Say</span>
      </h2>
    </div>
    <div class="mt-12 grid gap-6 md:grid-cols-2">
      <?php foreach ($testimonials as $i => $t): ?>
        <figure class="reveal card p-7" style="transition-delay: <?= $i * 100 ?>ms">
          <div class="flex items-center gap-1 text-red-500">
            <?php for ($j = 0; $j < (int)($t['rating'] ?? 5); $j++): ?>
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
            <?php endfor; ?>
          </div>
          <blockquote class="mt-4 text-base leading-relaxed text-navy-900/80 italic">"<?= e($t['quote']) ?>"</blockquote>
          <figcaption class="mt-5 flex items-center gap-3 border-t border-navy-900/08 pt-5">
            <img src="<?= e(asset($t['image'])) ?>" alt="" class="h-11 w-11 rounded-full object-cover ring-2 ring-red-500/30">
            <div>
              <p class="text-sm font-bold text-navy-950"><?= e($t['client_name']) ?></p>
              <p class="text-xs text-navy-900/50"><?= e($t['client_role']) ?></p>
            </div>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-navy-950 py-24 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-red-600/15 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Let's Work Together</span>
    <h2 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold md:text-5xl">
      Let's Create Something <span class="text-gold-gradient">Amazing Together</span>
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/65">Whether it's a moment, a brand, or a story — we are here to bring it to life.</p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-red">Book a Session</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
