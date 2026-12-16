<?php
/**
 * Gallery page.
 * @var array $gallery
 */
$gallery    = $gallery ?? [];
$categories = array_values(array_unique(array_filter(array_column($gallery, 'category'))));
?>

<!-- ===================== HERO ===================== -->
<section class="relative overflow-hidden bg-navy-950 pt-36 pb-24 text-white">
  <div class="pointer-events-none absolute -left-40 top-0 h-[36rem] w-[36rem] rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Our Portfolio</span>
    <h1 class="mt-5 font-display text-4xl font-bold text-white md:text-6xl">
      Moments We Were <span class="text-gold-gradient">Lucky</span> to Capture
    </h1>
    <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/65">
      Portraits, events, brand shoots and cinematic reels — every frame tells a real story.
      Browse our work and see what we can create together.
    </p>
    <!-- Stats strip -->
    <div class="mt-10 flex flex-wrap items-center justify-center gap-6">
      <?php foreach ([['300+','Events Covered'],['50k+','Photos Delivered'],['200+','Happy Clients'],['100%','Satisfaction']] as [$val,$label]): ?>
        <div class="text-center">
          <p class="font-display text-3xl font-bold text-gold-gradient"><?= e($val) ?></p>
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-white/45"><?= e($label) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/../partials/marquee.php'; ?>

<!-- ===================== FILTERS + GRID ===================== -->
<section class="section relative">
  <div class="container-x">

    <!-- Header + filters -->
    <div class="reveal flex flex-col items-center gap-6 text-center mb-10">
      <div>
        <span class="eyebrow eyebrow-center justify-center">Browse Our Work</span>
        <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
          Filter by <span class="text-red-600">Category</span>
        </h2>
      </div>

      <!-- Filter buttons -->
      <div class="flex flex-wrap justify-center gap-2" data-gallery-filters>
        <button type="button" data-filter="all"
                class="rounded-full bg-navy-950 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-600">
          All Work
        </button>
        <?php foreach ($categories as $category): ?>
          <button type="button" data-filter="<?= e($category) ?>"
                  class="rounded-full border border-navy-900/15 px-5 py-2.5 text-sm font-semibold text-navy-900/70 transition hover:border-red-500 hover:bg-red-600 hover:text-white">
            <?= e($category) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Masonry grid -->
    <div class="grid auto-rows-[200px] grid-cols-2 gap-4 sm:auto-rows-[260px] md:grid-cols-3 lg:grid-cols-4"
         data-gallery-grid>
      <?php foreach ($gallery as $i => $item):
          $spans = [
              'sm:row-span-2',
              '',
              'sm:row-span-2 sm:col-span-2',
              '',
              'sm:row-span-2',
              '',
              'sm:row-span-2 sm:col-span-2',
              '',
          ];
          $span = $spans[$i % count($spans)];
      ?>
        <figure class="group reveal relative overflow-hidden rounded-3xl bg-navy-900 shadow-sm transition-all duration-500 hover:shadow-2xl <?= $span ?>"
                data-category="<?= e($item['category']) ?>"
                style="transition-delay: <?= ($i % 4) * 80 ?>ms">

          <img src="<?= e(asset($item['image'])) ?>"
               alt="<?= e($item['title']) ?>"
               class="h-full w-full object-cover transition-transform duration-[1.4s] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">

          <!-- Gradient overlay -->
          <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-navy-950/20 to-transparent opacity-60 transition-opacity duration-500 group-hover:opacity-100"></div>

          <!-- Red top accent on hover -->
          <div class="absolute inset-x-0 top-0 h-1 bg-red-600 scale-x-0 transition-transform duration-500 group-hover:scale-x-100 origin-left"></div>

          <!-- Caption -->
          <figcaption class="absolute inset-x-0 bottom-0 translate-y-3 p-5 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
            <span class="inline-block rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-white">
              <?= e($item['category']) ?>
            </span>
            <p class="mt-2 font-display text-lg font-bold text-white"><?= e($item['title']) ?></p>
          </figcaption>

          <!-- Zoom icon -->
          <div class="absolute right-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-white/10 text-white opacity-0 backdrop-blur-sm transition-all duration-500 group-hover:opacity-100">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/><path d="M11 8v6M8 11h6"/></svg>
          </div>
        </figure>
      <?php endforeach; ?>
    </div>

    <!-- Empty state -->
    <?php if (empty($gallery)): ?>
      <div class="py-20 text-center">
        <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-navy-950/5">
          <svg class="h-10 w-10 text-navy-900/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="m3 16 5-5 4 4 3-3 6 6"/></svg>
        </div>
        <p class="mt-4 text-navy-900/50">Gallery coming soon — check back shortly.</p>
      </div>
    <?php endif; ?>

    <p class="reveal mt-10 text-center text-sm text-navy-900/55">
      Want to see your story in our portfolio?
      <a href="<?= e(url('/book')) ?>" class="font-bold text-red-600 underline underline-offset-4 hover:text-red-700">Book a session →</a>
    </p>
  </div>
</section>

<!-- ===================== SERVICES STRIP ===================== -->
<section class="section bg-cream/60">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center mb-10">
      <span class="eyebrow eyebrow-center justify-center">What We Shoot</span>
      <h2 class="mt-4 font-display text-3xl font-bold text-navy-950">
        Every Type of <span class="text-red-600">Creative Work</span>
      </h2>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ([
        ['📸', 'Portrait & Lifestyle',   'Individuals, couples and small groups — studio or outdoor.'],
        ['🎉', 'Event Photography',       'Weddings, birthdays, parties and ceremonies.'],
        ['🛍️', 'Product & Brand',         'High-quality images that elevate your brand.'],
        ['🎬', 'Event Videography',       'Cinematic coverage from start to finish.'],
        ['📱', 'Social Media Reels',      'Instagram, TikTok and YouTube short-form content.'],
        ['✨', 'Creative Storytelling',   'Powerful visual stories that connect and inspire.'],
      ] as $i => [$emoji, $title, $desc]): ?>
        <div class="reveal flex items-center gap-4 rounded-2xl border border-navy-900/10 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:border-red-500/30"
             style="transition-delay: <?= $i * 70 ?>ms">
          <span class="text-2xl"><?= $emoji ?></span>
          <div>
            <p class="font-bold text-navy-950"><?= e($title) ?></p>
            <p class="text-xs text-navy-900/55"><?= e($desc) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-navy-950 py-24 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-red-600/15 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Your Turn</span>
    <h2 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold md:text-5xl">
      Your Story Could Be <span class="text-gold-gradient">Next</span>
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/65">
      Tell us the date and the vision — we will build the perfect coverage around it.
    </p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-red">Book a Session</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
