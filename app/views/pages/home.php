<?php
/**
 * Home / landing page.
 *
 * @var array $services
 * @var array $packages
 * @var array $gallery
 * @var array $testimonials
 * @var array $stats
 * @var array $faqs
 * @var array $values
 * @var array $contact
 */
$services      = $services ?? [];
$packages      = $packages ?? [];
$gallery       = $gallery ?? [];
$testimonials  = $testimonials ?? [];
$stats         = $stats ?? [];
$faqs          = $faqs ?? [];
$values        = $values ?? [];
$contact       = $contact ?? [];
$hasHeroVideo  = is_file(BASE_PATH . '/public/assets/video/hero.mp4');
?>

<!-- ===================== HERO ===================== -->
<section class="relative isolate flex min-h-[100svh] items-center overflow-hidden bg-navy-950" data-hero>
  <div class="absolute inset-0 -z-20 overflow-hidden">
    <img src="<?= e(asset('img/hero-poster.svg')) ?>" alt=""
         class="h-full w-full scale-105 object-cover animate-ken-burns" data-hero-poster>
    <?php if ($hasHeroVideo): ?>
      <video class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-1000"
             autoplay muted loop playsinline preload="none" poster="<?= e(asset('img/hero-poster.svg')) ?>"
             aria-hidden="true" tabindex="-1">
        <source src="<?= e(asset('video/hero.mp4')) ?>" type="video/mp4">
      </video>
    <?php endif; ?>
  </div>

  <div class="absolute inset-0 -z-10 bg-gradient-to-b from-navy-950/90 via-navy-950/60 to-navy-950/95"></div>
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,rgba(192,57,43,0.18),transparent_60%)]"></div>
  <div class="texture-overlay pointer-events-none absolute inset-0 -z-10 opacity-[0.055] mix-blend-overlay"></div>

  <div class="container-x relative py-28 md:py-32">
    <div class="max-w-3xl">
      <span class="eyebrow eyebrow-light animate-fade-in">Kampala, Uganda · Photography &amp; Videography</span>

      <h1 class="mt-6 font-display text-[2.75rem] font-semibold leading-[1.05] text-white animate-fade-up sm:text-6xl lg:text-7xl xl:text-[5.25rem]">
        Capturing Vision.<br class="hidden sm:block">
        <span class="text-red-400 italic">Building Brands.</span>
      </h1>

      <p class="mt-6 max-w-xl text-base leading-relaxed text-white/75 animate-fade-up delay-100 sm:text-lg">
        Hatrux Creative Studio delivers world-class photography and videography for portraits,
        events, brands and reels. We don't just capture moments — we craft visual stories
        that build your identity and leave a lasting impression.
      </p>

      <div class="mt-9 flex flex-col gap-3 animate-fade-up delay-200 sm:flex-row sm:items-center">
        <a href="<?= e(url('/book')) ?>" class="btn btn-red w-full sm:w-auto">
          Book a Session
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?= e(url('/gallery')) ?>" class="btn btn-ghost w-full sm:w-auto">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.4"/><path d="M8 6l1.6-2.4h4.8L16 6" stroke-linecap="round"/></svg>
          View Our Work
        </a>
      </div>

      <div class="mt-12 flex flex-wrap items-center gap-x-8 gap-y-4 text-sm text-white/60 animate-fade-up delay-300">
        <?php foreach (($stats ?? []) as $stat): ?>
          <div>
            <span class="block font-display text-2xl font-semibold text-red-400"><?= e($stat['value']) ?></span>
            <span class="text-xs uppercase tracking-[0.14em]"><?= e($stat['label']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <a href="#services" class="absolute inset-x-0 bottom-7 mx-auto hidden w-max flex-col items-center gap-2 text-white/45 transition hover:text-red-400 md:flex" aria-label="Scroll to services">
    <span class="text-[10px] uppercase tracking-[0.3em]">Scroll</span>
    <span class="relative h-10 w-6 rounded-full border border-current">
      <span class="absolute left-1/2 top-2 h-1.5 w-1.5 -translate-x-1/2 rounded-full bg-current animate-float-slow"></span>
    </span>
  </a>
</section>

<?php require dirname(__DIR__) . '/../partials/marquee.php'; ?>

<!-- ===================== SERVICES ===================== -->
<section id="services" class="section relative overflow-hidden">
  <div class="pointer-events-none absolute -right-40 top-20 h-96 w-96 rounded-full bg-red-600/10 blur-3xl"></div>

  <div class="container-x relative">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">What We Do</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-navy-950 md:text-5xl">
        Every project deserves a <span class="italic text-red-600">story</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-navy-950/70">
        From portrait sessions to full brand campaigns, we bring the same precision, creativity
        and commitment to every frame we capture.
      </p>
    </div>

    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($services as $i => $service): ?>
        <article class="card card-hover group reveal overflow-hidden" style="transition-delay: <?= $i * 90 ?>ms">
          <div class="relative aspect-[4/5] overflow-hidden bg-navy-950">
            <img src="<?= e(asset($service['image'])) ?>" alt="<?= e($service['title']) ?>"
                 class="h-full w-full object-cover transition-transform duration-[1.2s] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-navy-950/10 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-5">
              <span class="text-[10px] font-semibold uppercase tracking-[0.24em] text-red-400">0<?= $i + 1 ?></span>
              <h3 class="mt-1.5 font-display text-2xl font-semibold text-white"><?= e($service['title']) ?></h3>
            </div>
          </div>
          <div class="p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-red-600"><?= e($service['tagline']) ?></p>
            <p class="mt-3 text-sm leading-relaxed text-navy-950/70"><?= e($service['description']) ?></p>
            <a href="<?= e(url('/services')) ?>" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-navy-950 transition group-hover:gap-3 hover:text-red-600">
              Learn more
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== THE HATRUX EXPERIENCE ===================== -->
<section class="section relative overflow-hidden bg-navy-950 text-white">
  <div class="pointer-events-none absolute -left-32 top-1/4 h-96 w-96 rounded-full bg-red-600/15 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 top-0 h-[28rem] w-[28rem] rounded-full bg-white/5 blur-3xl"></div>

  <div class="container-x relative grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
    <div class="reveal">
      <span class="eyebrow eyebrow-light">The Hatrux Experience</span>
      <h2 class="mt-5 font-display text-4xl font-semibold leading-tight md:text-5xl">
        You won't just be photographed.<br>
        <span class="italic text-red-400">You'll be remembered.</span>
      </h2>
      <p class="mt-6 max-w-lg text-base leading-relaxed text-white/70">
        Most studios show up and shoot. We plan, direct and craft every session around your
        brand, your story and your goals — so the final result looks intentional, not accidental.
      </p>

      <ul class="mt-9 space-y-5">
        <?php
        $pillars = [
            ['Creative Direction', 'Every session is planned with a mood board, shot list and clear visual direction tailored to you.'],
            ['Professional Lighting', 'Studio and on-location lighting setups that make every subject look their absolute best.'],
            ['Dual-Camera Coverage', 'Events covered from multiple angles so no key moment is ever missed.'],
            ['Cinematic Post-Production', 'Colour-graded, retouched and delivered to a consistent, broadcast-ready standard.'],
        ];
        foreach ($pillars as $n => $pillar): ?>
          <li class="flex gap-4">
            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full border border-red-500/40 bg-red-500/10 font-display text-sm font-semibold text-red-400"><?= $n + 1 ?></span>
            <div>
              <h3 class="font-display text-xl font-semibold text-white"><?= e($pillar[0]) ?></h3>
              <p class="mt-1 text-sm leading-relaxed text-white/60"><?= e($pillar[1]) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <a href="<?= e(url('/book')) ?>" class="btn btn-red mt-10">
        Reserve Your Date
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
      </a>
    </div>

    <div class="reveal relative">
      <div class="relative overflow-hidden rounded-[2.5rem] border border-white/10 shadow-2xl">
        <img src="<?= e(asset('img/about-1.svg')) ?>" alt="Hatrux Creative Studio" class="aspect-[4/5] w-full object-cover md:aspect-[4/4.4]">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/60 to-transparent"></div>
      </div>
      <div class="absolute -bottom-6 -left-4 hidden max-w-[15rem] rounded-2xl border border-red-500/25 bg-navy-950/95 p-5 shadow-2xl backdrop-blur sm:block">
        <div class="flex items-center gap-1 text-red-400">
          <?php for ($i = 0; $i < 5; $i++): ?>
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
          <?php endfor; ?>
        </div>
        <p class="mt-2 text-sm leading-relaxed text-white/80">
          "Every client leaves with visuals that truly represent their brand."
        </p>
        <p class="mt-2 text-[11px] uppercase tracking-[0.18em] text-red-400/70">Hatrux Creative Studio</p>
      </div>
    </div>
  </div>
</section>

<!-- ===================== MISSION / VISION / GOAL ===================== -->
<section id="values" class="section relative">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Why We Exist</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-navy-950 md:text-5xl">
        Our Mission, Vision &amp; <span class="italic text-red-600">Goal</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-navy-950/70">
        Photography and videography are not our job — they are our craft, our purpose, and our promise to you.
      </p>
    </div>

    <div class="mt-14 grid gap-6 lg:grid-cols-3">
      <?php
      $valueStyles = [
          ['icon' => 'compass', 'label' => 'Mission', 'accent' => 'from-red-50 to-red-100/30',   'border' => 'border-red-400/40'],
          ['icon' => 'eye',    'label' => 'Vision',  'accent' => 'from-navy-50 to-navy-100/30', 'border' => 'border-navy-300/40'],
          ['icon' => 'target', 'label' => 'Goal',    'accent' => 'from-slate-50 to-white',       'border' => 'border-navy-900/10'],
      ];
      foreach ($values as $i => $value):
          $style = $valueStyles[$i] ?? $valueStyles[2];
          $icons = [
              'compass' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2z"/>',
              'eye'     => '<path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
              'target'  => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4" fill="currentColor"/>',
          ];
      ?>
        <article class="card reveal group relative overflow-hidden border-t-2 <?= $style['border'] ?>" style="transition-delay: <?= $i * 110 ?>ms">
          <div class="absolute inset-0 bg-gradient-to-br <?= $style['accent'] ?> opacity-60 transition-opacity duration-500 group-hover:opacity-100"></div>
          <div class="relative p-8 md:p-9">
            <div class="flex items-center justify-between">
              <span class="grid h-12 w-12 place-items-center rounded-2xl bg-navy-950 text-red-400 shadow-lg">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $icons[$style['icon']] ?? $icons['target'] ?></svg>
              </span>
              <span class="text-[10px] font-semibold uppercase tracking-[0.24em] text-navy-950/35"><?= e($style['label']) ?></span>
            </div>
            <h3 class="mt-6 font-display text-3xl font-semibold text-navy-950"><?= e($value['title']) ?></h3>
            <p class="mt-4 text-sm leading-[1.8] text-navy-950/75"><?= e($value['body']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="reveal mt-8 grid gap-4 rounded-[2rem] border border-navy-950/10 bg-white/60 p-7 sm:grid-cols-2 lg:grid-cols-3 md:p-9">
      <?php
      $goals = [
          'Deliver the Hatrux Experience every single time',
          'Tell unforgettable stories in every frame',
          'Attract and care for quality clients',
          'Be on time, every time — no exceptions',
          'Grow through referrals, reviews and real presence',
          'Keep raising the standard of the craft',
      ];
      foreach ($goals as $goal): ?>
        <div class="flex items-start gap-3">
          <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          <span class="text-sm leading-relaxed text-navy-950/80"><?= e($goal) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== GALLERY ===================== -->
<section id="gallery" class="section relative overflow-hidden bg-slate-50">
  <div class="container-x">
    <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end reveal">
      <div class="max-w-xl">
        <span class="eyebrow">Portfolio</span>
        <h2 class="mt-5 font-display text-4xl font-semibold text-navy-950 md:text-5xl">
          Moments we were <span class="italic text-red-600">trusted</span> to capture
        </h2>
      </div>
      <a href="<?= e(url('/gallery')) ?>" class="btn btn-navy shrink-0">
        Full Gallery
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
      </a>
    </div>

    <div class="mt-10 flex flex-wrap gap-2 reveal" data-gallery-filters>
      <button type="button" data-filter="all" class="rounded-full bg-navy-950 px-5 py-2.5 text-sm font-medium text-white transition">All</button>
      <?php foreach (array_unique(array_column($gallery, 'category')) as $category): ?>
        <button type="button" data-filter="<?= e($category) ?>" class="rounded-full border border-navy-950/15 px-5 py-2.5 text-sm font-medium text-navy-950/70 transition hover:border-navy-950/40 hover:text-navy-950"><?= e($category) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="mt-8 grid auto-rows-[190px] grid-cols-2 gap-4 sm:auto-rows-[240px] md:grid-cols-3 lg:grid-cols-4" data-gallery-grid>
      <?php foreach ($gallery as $i => $item): ?>
        <?php
        $spans = ['sm:row-span-2', '', 'sm:row-span-2 sm:col-span-2', '', 'sm:row-span-2', '', 'sm:row-span-2 sm:col-span-2', ''];
        $span  = $spans[$i % count($spans)];
        ?>
        <figure class="group reveal relative overflow-hidden rounded-3xl bg-navy-950 shadow-sm transition-all duration-500 hover:shadow-2xl <?= $span ?>"
                data-category="<?= e($item['category']) ?>"
                style="transition-delay: <?= ($i % 4) * 80 ?>ms">
          <img src="<?= e(asset($item['image'])) ?>" alt="<?= e($item['title']) ?>"
               class="h-full w-full object-cover transition-transform duration-[1.4s] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-navy-950/10 to-transparent opacity-70 transition-opacity duration-500 group-hover:opacity-95"></div>
          <figcaption class="absolute inset-x-0 bottom-0 translate-y-3 p-4 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
            <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-red-400"><?= e($item['category']) ?></span>
            <p class="mt-1 font-display text-lg font-semibold text-white"><?= e($item['title']) ?></p>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== PACKAGES ===================== -->
<section id="packages" class="section relative">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Packages</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-navy-950 md:text-5xl">
        Simple, honest <span class="italic text-red-600">pricing</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-navy-950/70">
        Every package includes professional editing and a private online gallery.
        Pricing available in USD, KWD and UGX.
      </p>
    </div>

    <div class="mt-14 grid items-start gap-6 lg:grid-cols-3">
      <?php foreach ($packages as $i => $package):
          $featured = !empty($package['is_featured']);
          $features = is_array($package['features'])
              ? $package['features']
              : (json_decode((string) $package['features'], true) ?: []);
      ?>
        <article class="reveal relative flex flex-col rounded-[2rem] border p-8 transition-all duration-500 <?= $featured
            ? 'border-transparent bg-navy-950 text-white shadow-[0_30px_70px_-25px_rgba(10,22,40,0.7)] lg:-mt-6 lg:pb-10 lg:pt-12'
            : 'border-navy-950/10 bg-white hover:border-red-300/60 hover:shadow-soft' ?>"
                style="transition-delay: <?= $i * 110 ?>ms">
          <?php if ($featured): ?>
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-red-600 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-white shadow-lg">
              Most chosen
            </span>
          <?php endif; ?>

          <p class="text-xs font-semibold uppercase tracking-[0.2em] <?= $featured ? 'text-red-400' : 'text-red-600' ?>"><?= e($package['subtitle']) ?></p>
          <h3 class="mt-3 font-display text-3xl font-semibold <?= $featured ? 'text-white' : 'text-navy-950' ?>"><?= e($package['name']) ?></h3>

          <div class="mt-5 flex items-end gap-2">
            <span class="font-display text-5xl font-semibold <?= $featured ? 'text-red-400' : 'text-navy-950' ?>"><?= e($package['price']) ?></span>
            <span class="pb-2 text-xs <?= $featured ? 'text-white/50' : 'text-navy-950/45' ?>"><?= e($package['price_note']) ?></span>
          </div>
          <p class="mt-2 text-sm <?= $featured ? 'text-white/60' : 'text-navy-950/60' ?>"><?= e($package['duration']) ?></p>

          <div class="my-7 border-t <?= $featured ? 'border-white/10' : 'border-navy-950/10' ?>"></div>

          <ul class="flex-1 space-y-3.5">
            <?php foreach ($features as $feature): ?>
              <li class="flex items-start gap-3 text-sm <?= $featured ? 'text-white/80' : 'text-navy-950/80' ?>">
                <svg class="mt-0.5 h-4 w-4 shrink-0 <?= $featured ? 'text-red-400' : 'text-red-600' ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <span><?= e($feature) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <a href="<?= e(url('/book')) ?>" class="btn mt-8 w-full <?= $featured ? 'btn-red' : 'btn-navy' ?>">
            Choose <?= e($package['name']) ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="reveal mt-8 text-center text-sm text-navy-950/55">
      Need something bespoke? <a href="<?= e(url('/contact')) ?>" class="font-semibold text-red-600 underline decoration-red-300 underline-offset-4">Request a custom quote</a>.
    </p>
  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="section relative overflow-hidden bg-navy-950 text-white">
  <div class="pointer-events-none absolute -right-40 top-10 h-96 w-96 rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="container-x relative">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center eyebrow-light justify-center">Client Love</span>
      <h2 class="mt-5 font-display text-4xl font-semibold md:text-5xl">
        Kind words from <span class="italic text-red-400">happy clients</span>
      </h2>
    </div>

    <div class="relative mt-12">
      <div class="snap-x-track pb-2" data-testimonial-track>
        <?php foreach ($testimonials as $t): ?>
          <figure class="snap-item w-[85vw] max-w-md sm:w-[420px]">
            <div class="flex h-full flex-col rounded-[2rem] border border-white/10 bg-white/[0.04] p-7 backdrop-blur-sm transition hover:border-red-500/40">
              <div class="flex items-center gap-1 text-red-400">
                <?php for ($i = 0; $i < (int) ($t['rating'] ?? 5); $i++): ?>
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
                <?php endfor; ?>
              </div>
              <blockquote class="mt-5 flex-1 font-display text-xl leading-relaxed text-white/90">“<?= e($t['quote']) ?>”</blockquote>
              <figcaption class="mt-6 flex items-center gap-3 border-t border-white/10 pt-5">
                <img src="<?= e(asset($t['image'])) ?>" alt="" class="h-11 w-11 rounded-full object-cover ring-2 ring-red-400/40">
                <div>
                  <p class="text-sm font-semibold text-white"><?= e($t['client_name']) ?></p>
                  <p class="text-xs text-white/50"><?= e($t['client_role']) ?></p>
                </div>
              </figcaption>
            </div>
          </figure>
        <?php endforeach; ?>
      </div>

      <div class="mt-6 flex justify-center gap-2" data-testimonial-dots></div>
    </div>
  </div>
</section>

<!-- ===================== FAQ ===================== -->
<section id="faq" class="section">
  <div class="container-x grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">
    <div class="reveal lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow">FAQ</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-navy-950 md:text-5xl">
        Questions, <span class="italic text-red-600">answered</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-navy-950/70">
        Still unsure about something? Message us and a real human will reply — usually within a few hours.
      </p>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-navy mt-7">Ask Us Directly</a>
    </div>

    <div class="reveal divide-y divide-navy-950/10 border-y border-navy-950/10">
      <?php foreach ($faqs as $faq): ?>
        <details class="group py-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-left font-display text-xl font-semibold text-navy-950 transition hover:text-red-600 [&::-webkit-details-marker]:hidden">
            <span><?= e($faq['question']) ?></span>
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-navy-950/15 transition group-open:rotate-45 group-open:border-red-500 group-open:bg-red-500 group-open:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </summary>
          <div class="mt-3 pr-10 text-sm leading-[1.85] text-navy-950/70"><?= e($faq['answer']) ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== BOOKING CTA ===================== -->
<section id="book" class="relative overflow-hidden bg-navy-950 text-white">
  <div class="absolute inset-0 -z-10">
    <img src="<?= e(asset('img/cta-veil.svg')) ?>" alt="" class="h-full w-full object-cover opacity-20">
  </div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950 via-navy-950/85 to-navy-950/60"></div>

  <div class="container-x section relative">
    <div class="grid items-center gap-12 lg:grid-cols-2">
      <div class="reveal">
        <span class="eyebrow eyebrow-light">Book a Session</span>
        <h2 class="mt-5 font-display text-4xl font-semibold leading-tight md:text-5xl">
          Let's create something<br><span class="italic text-red-400">remarkable</span>
        </h2>
        <p class="mt-5 max-w-lg text-base leading-relaxed text-white/70">
          Tell us about your project. We'll reply within 24 hours with availability,
          a tailored package and a quote — no obligation, no pressure.
        </p>

        <ul class="mt-8 space-y-3 text-sm text-white/75">
          <?php foreach ([
              'Free consultation and creative brief planning',
              '50% deposit confirms your booking — transferable once',
              'Delivered in 7–14 days with private online gallery',
          ] as $point): ?>
            <li class="flex items-start gap-3">
              <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
              <?= e($point) ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Form -->
      <div class="reveal">
        <?php $bookingErrors = $bookingErrors ?? []; ?>
        <form method="post" action="<?= e(url('/book')) ?>" class="rounded-[2rem] border border-white/12 bg-white/[0.06] p-6 backdrop-blur-xl md:p-8" novalidate>
          <?= csrf_field() ?>
          <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

          <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-1">
              <label class="label !text-white/60" for="name">Full name</label>
              <input class="field !border-white/15 !bg-white/10 !text-white !placeholder-white/35" id="name" name="name" type="text" required value="<?= e(old('name')) ?>" placeholder="Your name">
              <?php if (isset($bookingErrors['name'])): ?>
                <p class="mt-1.5 text-xs text-red-300"><?= e($bookingErrors['name']) ?></p>
              <?php endif; ?>
            </div>
            <div class="sm:col-span-1">
              <label class="label !text-white/60" for="phone">Phone / WhatsApp</label>
              <input class="field !border-white/15 !bg-white/10 !text-white !placeholder-white/35" id="phone" name="phone" type="tel" required value="<?= e(old('phone')) ?>" placeholder="+255 ...">
              <?php if (isset($bookingErrors['phone'])): ?>
                <p class="mt-1.5 text-xs text-red-300"><?= e($bookingErrors['phone']) ?></p>
              <?php endif; ?>
            </div>

            <div class="sm:col-span-2">
              <label class="label !text-white/60" for="email">Email</label>
              <input class="field !border-white/15 !bg-white/10 !text-white !placeholder-white/35" id="email" name="email" type="email" required value="<?= e(old('email')) ?>" placeholder="you@email.com">
              <?php if (isset($bookingErrors['email'])): ?>
                <p class="mt-1.5 text-xs text-red-300"><?= e($bookingErrors['email']) ?></p>
              <?php endif; ?>
            </div>

            <div>
              <label class="label !text-white/60" for="event_type">Event type</label>
              <select class="field !border-white/15 !bg-white/10 !text-white" id="event_type" name="event_type" required>
                <option value="" class="bg-navy-950">Choose one…</option>
                <?php foreach (['Portrait Session', 'Event Photography', 'Brand Photography', 'Event Videography', 'Reels / Short Video', 'Creative Storytelling', 'Other'] as $type): ?>
                  <option value="<?= e($type) ?>" class="bg-navy-950"><?= e($type) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div>
              <label class="label !text-white/60" for="event_date">Event date</label>
              <input class="field !border-white/15 !bg-white/10 !text-white" id="event_date" name="event_date" type="date" value="<?= e(old('event_date')) ?>">
              <?php if (isset($bookingErrors['event_date'])): ?>
                <p class="mt-1.5 text-xs text-red-300"><?= e($bookingErrors['event_date']) ?></p>
              <?php endif; ?>
            </div>

            <div class="sm:col-span-2">
              <label class="label !text-white/60" for="location">Location</label>
              <input class="field !border-white/15 !bg-white/10 !text-white !placeholder-white/35" id="location" name="location" type="text" value="<?= e(old('location')) ?>" placeholder="Venue or city">
            </div>

            <div class="sm:col-span-2">
              <label class="label !text-white/60" for="message">Tell us about it</label>
              <textarea class="field !border-white/15 !bg-white/10 !text-white !placeholder-white/35" id="message" name="message" rows="4" placeholder="Guest count, mood, must-have shots…"><?= e(old('message')) ?></textarea>
            </div>
          </div>

          <button type="submit" class="btn btn-red mt-6 w-full">
            Request My Quote
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
          </button>
          <p class="mt-3 text-center text-xs text-white/45">We reply within 24 hours · Your details stay private</p>
        </form>
      </div>
    </div>
  </div>
</section>
