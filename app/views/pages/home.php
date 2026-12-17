<?php
/**
 * Home page.
 * @var array $services
 * @var array $packages
 * @var array $gallery
 * @var array $testimonials
 * @var array $stats
 * @var array $faqs
 * @var array $values
 */
$services     = $services     ?? [];
$packages     = $packages     ?? [];
$gallery      = $gallery      ?? [];
$testimonials = $testimonials ?? [];
$stats        = $stats        ?? [];
$faqs         = $faqs         ?? [];
$values       = $values       ?? [];
$hasHeroVideo = is_file(BASE_PATH . '/public/assets/video/hero.mp4');
?>

<!-- ===================== HERO ===================== -->
<section class="relative isolate flex min-h-[100svh] items-center overflow-hidden bg-navy-950" data-hero>

  <!-- Background -->
  <div class="absolute inset-0 -z-20 overflow-hidden">
    <img src="<?= e(asset('img/hero-poster.svg')) ?>" alt=""
         class="h-full w-full scale-105 object-cover animate-ken-burns" data-hero-poster>
    <?php if ($hasHeroVideo): ?>
      <video class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-1000"
             autoplay muted loop playsinline preload="none"
             poster="<?= e(asset('img/hero-poster.svg')) ?>" aria-hidden="true" tabindex="-1">
        <source src="<?= e(asset('video/hero.mp4')) ?>" type="video/mp4">
      </video>
    <?php endif; ?>
  </div>

  <!-- Overlays -->
  <div class="absolute inset-0 -z-10 bg-gradient-to-br from-navy-950/95 via-navy-950/75 to-navy-950/90"></div>
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_80%_60%_at_60%_40%,rgba(192,57,43,0.12),transparent)]"></div>
  <div class="texture-overlay pointer-events-none absolute inset-0 -z-10 opacity-[0.04] mix-blend-overlay"></div>

  <!-- Content -->
  <div class="container-x relative py-32 md:py-40">
    <div class="grid items-center gap-16 lg:grid-cols-2">

      <!-- Left: Text -->
      <div>
        <span class="eyebrow eyebrow-light animate-fade-in">Kampala, Uganda · Est. 2020</span>

        <h1 class="mt-6 font-display text-5xl font-bold leading-[1.0] text-white animate-fade-up sm:text-6xl lg:text-7xl">
          We Capture.<br>
          We Create.<br>
          <span class="text-red-400">We Deliver.</span>
        </h1>

        <p class="mt-7 max-w-lg text-lg leading-relaxed text-white/65 animate-fade-up delay-100">
          Hatrux Creative Studio is a professional photography and videography studio
          in Kampala, Uganda. From portraits to brand campaigns — we craft visuals
          that make your brand impossible to ignore.
        </p>

        <div class="mt-10 flex flex-wrap gap-4 animate-fade-up delay-200">
          <a href="<?= e(url('/book')) ?>" class="btn btn-red">
            Book a Session
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
          </a>
          <a href="<?= e(url('/gallery')) ?>" class="btn btn-ghost">
            View Our Work
          </a>
        </div>

        <!-- Stats -->
        <div class="mt-14 grid grid-cols-2 gap-6 border-t border-white/10 pt-10 sm:grid-cols-4 animate-fade-up delay-300">
          <?php foreach ($stats as $stat): ?>
            <div>
              <p class="font-display text-3xl font-bold text-red-400"><?= e($stat['value']) ?></p>
              <p class="mt-1 text-xs font-semibold uppercase tracking-[0.16em] text-white/45"><?= e($stat['label']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right: Service badges -->
      <div class="hidden lg:grid grid-cols-2 gap-4 animate-fade-up delay-200">
        <?php
        $badges = [
          ['Portrait Photography',   '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
          ['Event Photography',      '<rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.4"/><path d="M8 6l1.6-2.4h4.8L16 6"/>'],
          ['Brand & Product Shoots', '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>'],
          ['Cinematic Reels',        '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="m10 8 6 4-6 4V8z"/>'],
          ['Event Videography',      '<rect x="2" y="6" width="15" height="13" rx="2"/><path d="m17 9 5-3v12l-5-3"/>'],
          ['Creative Storytelling',  '<path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>'],
        ];
        foreach ($badges as $i => [$label, $icon]):
          $featured = $i === 0;
        ?>
          <div class="flex items-center gap-3 rounded-2xl border <?= $featured ? 'border-red-500/40 bg-red-600/10' : 'border-white/10 bg-white/5' ?> p-4 backdrop-blur-sm transition hover:border-red-500/50 hover:bg-white/10">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl <?= $featured ? 'bg-red-600' : 'bg-white/10' ?> text-white">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg>
            </span>
            <span class="text-sm font-semibold text-white/80"><?= e($label) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>

  <!-- Scroll cue -->
  <a href="#services"
     class="absolute inset-x-0 bottom-8 mx-auto hidden w-max flex-col items-center gap-2 text-white/35 transition hover:text-red-400 md:flex"
     aria-label="Scroll down">
    <span class="text-[10px] uppercase tracking-[0.3em]">Scroll</span>
    <span class="relative h-10 w-6 rounded-full border border-current">
      <span class="absolute left-1/2 top-2 h-1.5 w-1.5 -translate-x-1/2 rounded-full bg-current animate-float-slow"></span>
    </span>
  </a>
</section>

<?php require dirname(__DIR__) . '/../partials/marquee.php'; ?>

<!-- ===================== SERVICES ===================== -->
<section id="services" class="section">
  <div class="container-x">

    <div class="reveal flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
      <div>
        <span class="eyebrow">What We Do</span>
        <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
          Six ways we can<br><span class="text-red-600">work together</span>
        </h2>
      </div>
      <a href="<?= e(url('/services')) ?>" class="btn btn-outline-navy shrink-0">
        All Services
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
      </a>
    </div>

    <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($services as $i => $service): ?>
        <article class="card card-hover group reveal relative overflow-hidden" style="transition-delay: <?= $i * 80 ?>ms">
          <div class="relative aspect-[4/3] overflow-hidden bg-navy-950">
            <img src="<?= e(asset($service['image'])) ?>" alt="<?= e($service['title']) ?>"
                 class="h-full w-full object-cover transition-transform duration-[1.2s] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-navy-950/20 to-transparent"></div>
            <span class="absolute left-5 top-5 grid h-9 w-9 place-items-center rounded-full bg-red-600 font-display text-sm font-bold text-white">
              <?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?>
            </span>
            <div class="absolute inset-x-0 bottom-0 p-5">
              <h3 class="font-display text-xl font-bold text-white"><?= e($service['title']) ?></h3>
            </div>
          </div>
          <div class="p-6">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600"><?= e($service['tagline']) ?></p>
            <p class="mt-2 text-sm leading-relaxed text-navy-950/65"><?= e($service['description']) ?></p>
            <a href="<?= e(url('/services')) ?>"
               class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-navy-950 transition group-hover:gap-3 hover:text-red-600">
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
  <div class="pointer-events-none absolute -left-40 top-0 h-[36rem] w-[36rem] rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>

  <div class="container-x relative grid items-center gap-16 lg:grid-cols-2 lg:gap-24">

    <!-- Image -->
    <div class="reveal relative order-2 lg:order-1">
      <div class="overflow-hidden rounded-[2.5rem] border border-white/10 shadow-2xl">
        <img src="<?= e(asset('img/about-1.svg')) ?>" alt="Hatrux Creative Studio"
             class="aspect-[4/5] w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/50 to-transparent"></div>
      </div>
      <!-- Floating badge -->
      <div class="absolute -bottom-6 -right-4 hidden w-56 rounded-2xl border border-red-500/25 bg-navy-950/95 p-5 shadow-2xl backdrop-blur sm:block">
        <div class="flex items-center gap-1 text-red-400">
          <?php for ($i = 0; $i < 5; $i++): ?>
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
          <?php endfor; ?>
        </div>
        <p class="mt-2 text-sm leading-relaxed text-white/80">"Every client leaves with visuals that truly represent their brand."</p>
        <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.2em] text-red-400/70">Hatrux Creative Studio</p>
      </div>
    </div>

    <!-- Text -->
    <div class="reveal order-1 lg:order-2">
      <span class="eyebrow eyebrow-light">Why Choose Us</span>
      <h2 class="mt-5 font-display text-4xl font-bold leading-tight md:text-5xl">
        We don't just show up<br>
        <span class="text-red-400">and shoot.</span>
      </h2>
      <p class="mt-6 max-w-lg text-base leading-relaxed text-white/65">
        Every session is planned, directed and crafted around your brand, your story
        and your goals — so the final result looks intentional, not accidental.
      </p>

      <ul class="mt-10 space-y-6">
        <?php foreach ([
          ['Creative Direction',      'Every session starts with a mood board, shot list and clear visual direction.'],
          ['Professional Lighting',   'Studio and on-location setups that make every subject look their absolute best.'],
          ['Dual-Camera Coverage',    'Events covered from multiple angles so no key moment is ever missed.'],
          ['Cinematic Post-Production','Colour-graded and delivered to a consistent, broadcast-ready standard.'],
        ] as $n => [$title, $body]): ?>
          <li class="flex gap-4">
            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-red-600 font-display text-sm font-bold text-white">
              <?= $n + 1 ?>
            </span>
            <div>
              <h3 class="font-display text-lg font-bold text-white"><?= e($title) ?></h3>
              <p class="mt-1 text-sm leading-relaxed text-white/55"><?= e($body) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="mt-10 flex flex-wrap gap-4">
        <a href="<?= e(url('/about')) ?>" class="btn btn-red">Our Story</a>
        <a href="<?= e(url('/book')) ?>" class="btn btn-ghost">Book a Session</a>
      </div>
    </div>

  </div>
</section>

<!-- ===================== GALLERY ===================== -->
<section id="gallery" class="section bg-slate-50">
  <div class="container-x">

    <div class="reveal flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
      <div>
        <span class="eyebrow">Portfolio</span>
        <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
          Moments we were<br><span class="text-red-600">trusted to capture</span>
        </h2>
      </div>
      <a href="<?= e(url('/gallery')) ?>" class="btn btn-navy shrink-0">
        Full Gallery
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
      </a>
    </div>

    <!-- Filter buttons -->
    <div class="mt-8 flex flex-wrap gap-2 reveal" data-gallery-filters>
      <button type="button" data-filter="all"
              class="rounded-full bg-navy-950 px-5 py-2.5 text-sm font-bold text-white transition">All</button>
      <?php foreach (array_unique(array_column($gallery, 'category')) as $cat): ?>
        <button type="button" data-filter="<?= e($cat) ?>"
                class="rounded-full border border-navy-950/15 px-5 py-2.5 text-sm font-semibold text-navy-950/65 transition hover:border-navy-950/40 hover:text-navy-950">
          <?= e($cat) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- Grid -->
    <div class="mt-6 grid auto-rows-[200px] grid-cols-2 gap-4 sm:auto-rows-[240px] md:grid-cols-3 lg:grid-cols-4"
         data-gallery-grid>
      <?php
      $spans = ['sm:row-span-2','','sm:row-span-2 sm:col-span-2','','sm:row-span-2','','sm:row-span-2 sm:col-span-2',''];
      foreach ($gallery as $i => $item):
        $span = $spans[$i % count($spans)];
      ?>
        <figure class="group reveal relative overflow-hidden rounded-3xl bg-navy-950 shadow-sm transition-all duration-500 hover:shadow-2xl <?= $span ?>"
                data-category="<?= e($item['category']) ?>"
                style="transition-delay: <?= ($i % 4) * 80 ?>ms">
          <img src="<?= e(asset($item['image'])) ?>" alt="<?= e($item['title']) ?>"
               class="h-full w-full object-cover transition-transform duration-[1.4s] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-navy-950/10 to-transparent opacity-60 transition-opacity duration-500 group-hover:opacity-100"></div>
          <figcaption class="absolute inset-x-0 bottom-0 translate-y-3 p-5 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
            <span class="inline-block rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-white"><?= e($item['category']) ?></span>
            <p class="mt-2 font-display text-lg font-bold text-white"><?= e($item['title']) ?></p>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ===================== PACKAGES ===================== -->
<section id="packages" class="section">
  <div class="container-x">

    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Pricing</span>
      <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
        Simple, honest <span class="text-red-600">pricing</span>
      </h2>
      <p class="mt-4 text-base leading-relaxed text-navy-950/60">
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
        <article class="reveal relative flex flex-col rounded-[2rem] border p-8 transition-all duration-500
                        <?= $featured
                            ? 'border-transparent bg-navy-950 text-white shadow-[0_30px_70px_-25px_rgba(10,22,40,0.7)] lg:-mt-6 lg:pb-10 lg:pt-12'
                            : 'border-navy-950/10 bg-white hover:border-red-300/50 hover:shadow-soft' ?>"
                style="transition-delay: <?= $i * 110 ?>ms">

          <?php if ($featured): ?>
            <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-red-600 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-white shadow-lg">
              Most Popular
            </span>
          <?php endif; ?>

          <p class="text-xs font-bold uppercase tracking-[0.2em] <?= $featured ? 'text-red-400' : 'text-red-600' ?>"><?= e($package['subtitle']) ?></p>
          <h3 class="mt-3 font-display text-3xl font-bold <?= $featured ? 'text-white' : 'text-navy-950' ?>"><?= e($package['name']) ?></h3>

          <div class="mt-5 flex items-end gap-2">
            <span class="font-display text-5xl font-bold <?= $featured ? 'text-red-400' : 'text-navy-950' ?>"><?= e($package['price']) ?></span>
            <span class="pb-2 text-xs <?= $featured ? 'text-white/45' : 'text-navy-950/40' ?>"><?= e($package['price_note']) ?></span>
          </div>
          <p class="mt-1 text-sm <?= $featured ? 'text-white/55' : 'text-navy-950/55' ?>"><?= e($package['duration']) ?></p>

          <div class="my-7 border-t <?= $featured ? 'border-white/10' : 'border-navy-950/10' ?>"></div>

          <ul class="flex-1 space-y-3.5">
            <?php foreach ($features as $feature): ?>
              <li class="flex items-start gap-3 text-sm <?= $featured ? 'text-white/75' : 'text-navy-950/75' ?>">
                <svg class="mt-0.5 h-4 w-4 shrink-0 <?= $featured ? 'text-red-400' : 'text-red-600' ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <?= e($feature) ?>
              </li>
            <?php endforeach; ?>
          </ul>

          <a href="<?= e(url('/book')) ?>" class="btn mt-8 w-full <?= $featured ? 'btn-red' : 'btn-navy' ?>">
            Choose <?= e($package['name']) ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="reveal mt-8 text-center text-sm text-navy-950/50">
      Need something custom?
      <a href="<?= e(url('/contact')) ?>" class="font-bold text-red-600 underline underline-offset-4">Request a quote →</a>
    </p>

  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="section relative overflow-hidden bg-navy-950 text-white">
  <div class="pointer-events-none absolute -right-40 top-10 h-96 w-96 rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="container-x relative">

    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center eyebrow-light justify-center">Client Love</span>
      <h2 class="mt-4 font-display text-4xl font-bold md:text-5xl">
        Kind words from <span class="text-red-400">happy clients</span>
      </h2>
    </div>

    <div class="relative mt-12">
      <div class="snap-x-track pb-2" data-testimonial-track>
        <?php foreach ($testimonials as $t): ?>
          <figure class="snap-item w-[85vw] max-w-md sm:w-[420px]">
            <div class="flex h-full flex-col rounded-[2rem] border border-white/10 bg-white/[0.04] p-7 backdrop-blur-sm transition hover:border-red-500/40">
              <div class="flex items-center gap-1 text-red-400">
                <?php for ($i = 0; $i < (int)($t['rating'] ?? 5); $i++): ?>
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
                <?php endfor; ?>
              </div>
              <blockquote class="mt-5 flex-1 font-display text-xl leading-relaxed text-white/85">"<?= e($t['quote']) ?>"</blockquote>
              <figcaption class="mt-6 flex items-center gap-3 border-t border-white/10 pt-5">
                <img src="<?= e(asset($t['image'])) ?>" alt="" class="h-11 w-11 rounded-full object-cover ring-2 ring-red-400/40">
                <div>
                  <p class="text-sm font-bold text-white"><?= e($t['client_name']) ?></p>
                  <p class="text-xs text-white/45"><?= e($t['client_role']) ?></p>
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
      <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
        Questions, <span class="text-red-600">answered</span>
      </h2>
      <p class="mt-4 text-base leading-relaxed text-navy-950/60">
        Still unsure? Message us and a real person will reply within a few hours.
      </p>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-navy mt-7">Ask Us Directly</a>
    </div>

    <div class="reveal divide-y divide-navy-950/10 border-y border-navy-950/10">
      <?php foreach ($faqs as $faq): ?>
        <details class="group py-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-left font-display text-xl font-bold text-navy-950 transition hover:text-red-600 [&::-webkit-details-marker]:hidden">
            <span><?= e($faq['question']) ?></span>
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-navy-950/15 transition group-open:rotate-45 group-open:border-red-500 group-open:bg-red-600 group-open:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </summary>
          <div class="mt-3 pr-10 text-sm leading-[1.85] text-navy-950/65"><?= e($faq['answer']) ?></div>
        </details>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-navy-950 py-28 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-96 w-96 rounded-full bg-red-600/15 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Ready to Start?</span>
    <h2 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold md:text-5xl">
      Let's create something<br><span class="text-red-400">remarkable together</span>
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-white/60">
      Tell us about your project. We reply within 24 hours with availability,
      a tailored package and a clear quote — no obligation, no pressure.
    </p>
    <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-red">
        Book a Session
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
      </a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
    <div class="mt-10 flex flex-wrap items-center justify-center gap-8 text-sm text-white/40">
      <span class="flex items-center gap-2">
        <svg class="h-4 w-4 text-red-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        Free consultation
      </span>
      <span class="flex items-center gap-2">
        <svg class="h-4 w-4 text-red-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        Reply within 24 hours
      </span>
      <span class="flex items-center gap-2">
        <svg class="h-4 w-4 text-red-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        No hidden charges
      </span>
      <span class="flex items-center gap-2">
        <svg class="h-4 w-4 text-red-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        100% satisfaction guaranteed
      </span>
    </div>
  </div>
</section>
