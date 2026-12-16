<?php
/** @var array $services @var array $packages */
$hero = [
    'eyebrow' => 'What We Do',
    'heading' => 'Photography for every kind of celebration',
    'lead'    => 'Weddings, birthdays, picnics, tours and everything in between — captured with the same care, the same eye and the same promise to make you look your best.',
    'image'   => 'assets/img/cta-veil.svg',
];
?>
<?php require dirname(__DIR__) . '/partials/page-hero.php'; ?>

<!-- Services grid -->
<section class="section">
  <div class="container-x">
    <div class="grid gap-8 md:grid-cols-2">
      <?php foreach ($services as $i => $service): ?>
        <article class="card card-hover reveal overflow-hidden lg:grid lg:grid-cols-2" style="transition-delay: <?= $i * 80 ?>ms">
          <div class="relative aspect-[16/11] overflow-hidden bg-plum-900 lg:aspect-auto lg:h-full">
            <img src="<?= e(asset($service['image'])) ?>" alt="<?= e($service['title']) ?>"
                 class="h-full w-full object-cover transition-transform duration-[1.2s] group-hover:scale-110">
          </div>
          <div class="p-7 md:p-9">
            <span class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold-600">0<?= $i + 1 ?> — <?= e($service['tagline']) ?></span>
            <h2 class="mt-3 font-display text-3xl font-semibold text-plum-950"><?= e($service['title']) ?></h2>
            <p class="mt-4 text-sm leading-[1.85] text-plum-900/70"><?= e($service['description']) ?></p>
            <ul class="mt-6 space-y-2.5">
              <?php foreach ([
                  'Pre-event styling and shot-list planning',
                  'Professional editing and colour grading',
                  'Private online gallery with full-resolution downloads',
                  'Delivered on time, every single time',
              ] as $point): ?>
                <li class="flex items-start gap-2.5 text-sm text-plum-900/75">
                  <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                  <?= e($point) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="relative overflow-hidden bg-plum-950 py-20 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-gold-500/15 blur-3xl"></div>
  <div class="container-x relative text-center">
    <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold md:text-5xl">
      Not sure which service fits your <span class="italic text-gold-gradient">celebration</span>?
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/70">Tell us about your event and we will build the perfect coverage around it.</p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-gold">Book Your Event</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
