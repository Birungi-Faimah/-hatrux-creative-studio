<?php
/**
 * Gallery page.
 *
 * @var array $gallery
 */
$gallery = $gallery ?? [];
$hero = [
    'eyebrow' => 'Portfolio',
    'heading' => 'The moments we live for',
    'lead'    => 'Weddings, galas, birthdays, picnics and journeys — a look inside the celebrations Hatimuh has been trusted to capture.',
    'image'   => 'assets/img/gallery-3.svg',
];
$categories = array_values(array_unique(array_filter(array_column($gallery, 'category'))));
?>
<?php require dirname(__DIR__) . '/partials/page-hero.php'; ?>

<!-- ===================== FILTERS + GRID ===================== -->
<section class="section relative">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Our Work</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        Browse by <span class="italic text-gold-600">occasion</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-plum-800/70">
        Every frame below was made on a real day, for a real celebration. Tap a filter to see
        a single kind of magic.
      </p>
    </div>

    <!-- Filters -->
    <div class="mt-10 flex flex-wrap justify-center gap-2 reveal" data-gallery-filters>
      <button type="button" data-filter="all" class="rounded-full bg-plum-950 px-5 py-2.5 text-sm font-medium text-white transition">All</button>
      <?php foreach ($categories as $category): ?>
        <button type="button" data-filter="<?= e($category) ?>" class="rounded-full border border-plum-900/15 px-5 py-2.5 text-sm font-medium text-plum-900/70 transition hover:border-plum-900/40 hover:text-plum-900"><?= e($category) ?></button>
      <?php endforeach; ?>
    </div>

    <!-- Grid -->
    <div class="mt-10 grid auto-rows-[200px] grid-cols-2 gap-4 sm:auto-rows-[260px] md:grid-cols-3 lg:grid-cols-4" data-gallery-grid>
      <?php foreach ($gallery as $i => $item):
          $spans = ['sm:row-span-2', '', 'sm:row-span-2 sm:col-span-2', '', 'sm:row-span-2', '', 'sm:row-span-2 sm:col-span-2', ''];
          $span  = $spans[$i % count($spans)];
      ?>
        <figure class="group reveal relative overflow-hidden rounded-3xl bg-plum-900 shadow-sm transition-all duration-500 hover:shadow-2xl <?= $span ?>"
                data-category="<?= e($item['category']) ?>"
                style="transition-delay: <?= ($i % 4) * 80 ?>ms">
          <img src="<?= e(asset($item['image'])) ?>" alt="<?= e($item['title']) ?>"
               class="h-full w-full object-cover transition-transform duration-[1.4s] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-plum-950/85 via-plum-950/10 to-transparent opacity-70 transition-opacity duration-500 group-hover:opacity-95"></div>
          <figcaption class="absolute inset-x-0 bottom-0 translate-y-3 p-4 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
            <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300"><?= e($item['category']) ?></span>
            <p class="mt-1 font-display text-lg font-semibold text-white"><?= e($item['title']) ?></p>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>

    <p class="reveal mt-10 text-center text-sm text-plum-900/55">
      Want to see the full stories behind these frames?
      <a href="<?= e(url('/packages')) ?>" class="font-semibold text-gold-600 underline decoration-gold-300 underline-offset-4">Explore our packages</a>.
    </p>
  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-plum-950 py-20 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-gold-500/15 blur-3xl"></div>
  <div class="container-x relative text-center">
    <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold md:text-5xl">
      Your celebration could be <span class="italic text-gold-gradient">next</span>
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/70">Tell us the date and the dream — we will build the coverage around it.</p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-gold">Book Your Event</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
