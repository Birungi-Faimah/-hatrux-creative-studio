<?php
/**
 * Packages & pricing page.
 *
 * @var array $packages
 * @var array $faqs
 */
$packages = $packages ?? [];
$faqs     = $faqs ?? [];
$hero = [
    'eyebrow' => 'Packages & Pricing',
    'heading' => 'Clear packages, no surprises',
    'lead'    => 'Choose the coverage that fits your celebration. Every package includes styling guidance, professional editing, travel and a private online gallery.',
    'image'   => 'assets/img/cta-veil.svg',
];
?>
<?php require dirname(__DIR__) . '/partials/page-hero.php'; ?>

<!-- ===================== PACKAGE CARDS ===================== -->
<section class="section relative">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">What You Get</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        Simple, honest <span class="italic text-gold-600">pricing</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-plum-800/70">
        Quoted in Tanzanian shillings. Travel, accommodation and equipment are always included —
        there are no hidden extras at the end of the day.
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
            ? 'border-transparent bg-plum-950 text-white shadow-[0_30px_70px_-25px_rgba(42,23,53,0.7)] lg:-mt-6 lg:pb-10 lg:pt-12'
            : 'border-plum-900/10 bg-white hover:border-gold-300/60 hover:shadow-soft' ?>"
                style="transition-delay: <?= $i * 110 ?>ms">
          <?php if ($featured): ?>
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-r from-gold-200 to-gold-500 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-plum-950 shadow-lg">
              Most chosen
            </span>
          <?php endif; ?>

          <p class="text-xs font-semibold uppercase tracking-[0.2em] <?= $featured ? 'text-gold-300' : 'text-gold-600' ?>"><?= e($package['subtitle']) ?></p>
          <h3 class="mt-3 font-display text-3xl font-semibold <?= $featured ? 'text-white' : 'text-plum-950' ?>"><?= e($package['name']) ?></h3>

          <div class="mt-5 flex items-end gap-2">
            <span class="font-display text-5xl font-semibold <?= $featured ? 'text-gold-gradient' : 'text-plum-900' ?>"><?= e($package['price']) ?></span>
            <span class="pb-2 text-xs <?= $featured ? 'text-white/50' : 'text-plum-900/45' ?>"><?= e($package['price_note']) ?></span>
          </div>
          <p class="mt-2 text-sm <?= $featured ? 'text-white/60' : 'text-plum-900/60' ?>"><?= e($package['duration']) ?></p>

          <div class="divider-gold my-7"></div>

          <ul class="flex-1 space-y-3.5">
            <?php foreach ($features as $feature): ?>
              <li class="flex items-start gap-3 text-sm <?= $featured ? 'text-white/80' : 'text-plum-900/80' ?>">
                <svg class="mt-0.5 h-4 w-4 shrink-0 <?= $featured ? 'text-gold-300' : 'text-gold-500' ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <span><?= e($feature) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <a href="<?= e(url('/book')) ?>" class="btn mt-8 w-full <?= $featured ? 'btn-gold' : 'btn-plum' ?>">
            Choose <?= e($package['name']) ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="reveal mt-8 text-center text-sm text-plum-900/55">
      Need something bespoke? <a href="<?= e(url('/contact')) ?>" class="font-semibold text-gold-600 underline decoration-gold-300 underline-offset-4">Request a custom quote</a>.
    </p>
  </div>
</section>

<!-- ===================== WHAT'S ALWAYS INCLUDED ===================== -->
<section class="section relative overflow-hidden bg-cream/60">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Always Included</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        The <span class="italic text-gold-600">Queen</span> treatment, in every package
      </h2>
    </div>

    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ([
          ['title' => 'Styling guide', 'body' => 'A personalised colour palette, outfit notes and shot list matched to your event and venue.', 'icon' => '<path d="M12 3 3 7.5 12 12l9-4.5L12 3Z"/><path d="M3 12l9 4.5L21 12"/><path d="M3 16.5 12 21l9-4.5"/>'],
          ['title' => 'Travel covered', 'body' => 'Zanzibar, Arusha, Moshi, Tanga — travel and accommodation are part of every quote.', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"/>'],
          ['title' => 'Pro editing', 'body' => 'Colour-graded and retouched to a consistent, magazine-ready standard.', 'icon' => '<path d="m3 16 5-5 4 4 8-8"/><path d="M14 7h6v6"/>'],
          ['title' => 'Private gallery', 'body' => 'An online gallery with full-resolution files, delivered on the date we promised.', 'icon' => '<rect x="3" y="4" width="18" height="16" rx="3"/><path d="m3 16 5-5 4 4 3-3 6 6"/>'],
      ] as $i => $item): ?>
        <article class="card card-hover reveal p-7" style="transition-delay: <?= $i * 90 ?>ms">
          <span class="grid h-12 w-12 place-items-center rounded-2xl bg-plum-950 text-gold-300 shadow-lg">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $item['icon'] ?></svg>
          </span>
          <h3 class="mt-5 font-display text-xl font-semibold text-plum-950"><?= e($item['title']) ?></h3>
          <p class="mt-3 text-sm leading-relaxed text-plum-900/70"><?= e($item['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== FAQ ===================== -->
<section class="section">
  <div class="container-x grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">
    <div class="reveal lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow">FAQ</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        Questions, <span class="italic text-gold-600">answered</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-plum-800/70">
        Still unsure about something? Message us and a real human will reply — usually within a few hours.
      </p>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-plum mt-7">Ask Us Directly</a>
    </div>

    <div class="reveal divide-y divide-plum-900/10 border-y border-plum-900/10">
      <?php foreach ($faqs as $faq): ?>
        <details class="group py-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-left font-display text-xl font-semibold text-plum-950 transition hover:text-gold-600 [&::-webkit-details-marker]:hidden">
            <span><?= e($faq['question']) ?></span>
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-plum-900/15 transition group-open:rotate-45 group-open:border-gold-400 group-open:bg-gold-400 group-open:text-plum-950">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </summary>
          <div class="mt-3 pr-10 text-sm leading-[1.85] text-plum-900/70"><?= e($faq['answer']) ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-plum-950 py-20 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-gold-500/15 blur-3xl"></div>
  <div class="container-x relative text-center">
    <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold md:text-5xl">
      Ready to secure your <span class="italic text-gold-gradient">date</span>?
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/70">Send us your details and we will reply within 24 hours with availability and a tailored quote.</p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-gold">Book Your Event</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
