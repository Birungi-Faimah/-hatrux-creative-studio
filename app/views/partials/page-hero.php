<?php
/**
 * Inner page hero.
 * @var string $eyebrow
 * @var string $heading
 * @var string $lead
 * @var string $image
 */
$hero     = $hero ?? [];
$eyebrow  = $hero['eyebrow'] ?? '';
$heading  = $hero['heading'] ?? '';
$lead     = $hero['lead'] ?? '';
$image    = $hero['image'] ?? 'assets/img/cta-veil.svg';
?>
<section class="relative isolate flex min-h-[52vh] items-end overflow-hidden bg-plum-950 pt-28 pb-14 md:min-h-[60vh] md:pt-36 md:pb-20">
  <div class="absolute inset-0 -z-20">
    <img src="<?= e(asset($image)) ?>" alt="" class="h-full w-full object-cover opacity-45">
  </div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-t from-plum-950 via-plum-950/80 to-plum-950/70"></div>
  <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,rgba(227,177,59,0.18),transparent_60%)]"></div>
  <div class="texture-overlay pointer-events-none absolute inset-0 -z-10 opacity-[0.05] mix-blend-overlay"></div>

  <div class="container-x relative">
    <?php if ($eyebrow !== ''): ?>
      <span class="eyebrow eyebrow-light animate-fade-in"><?= e($eyebrow) ?></span>
    <?php endif; ?>
    <h1 class="mt-5 max-w-3xl font-display text-4xl font-semibold leading-[1.08] text-white animate-fade-up sm:text-5xl lg:text-6xl">
      <?= e($heading) ?>
    </h1>
    <?php if ($lead !== ''): ?>
      <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/70 animate-fade-up delay-100 md:text-lg">
        <?= e($lead) ?>
      </p>
    <?php endif; ?>
  </div>
</section>
