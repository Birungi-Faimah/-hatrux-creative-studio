<?php
/**
 * About page.
 *
 * @var array $values
 * @var array $stats
 * @var array $testimonials
 */
$values       = $values ?? [];
$stats        = $stats ?? [];
$testimonials = $testimonials ?? [];
$hero = [
    'eyebrow' => 'About Hatimuh',
    'heading' => 'We photograph people, not events',
    'lead'    => 'Founded in 2015 in Dar es Salaam, Hatimuh is a team of photographers who believe every celebration deserves to be remembered with honesty, warmth and true craft.',
    'image'   => 'assets/img/about-story.svg',
];
$valueMeta = [
    'mission' => ['label' => 'Mission', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2z"/>'],
    'vision'  => ['label' => 'Vision',  'icon' => '<path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>'],
    'goal'    => ['label' => 'Goal',    'icon' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4" fill="currentColor"/>'],
];
?>
<?php require dirname(__DIR__) . '/partials/page-hero.php'; ?>

<!-- ===================== OUR STORY ===================== -->
<section class="section relative">
  <div class="container-x grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
    <div class="reveal relative">
      <div class="overflow-hidden rounded-[2.5rem] border border-white/10 shadow-2xl">
        <img src="<?= e(asset('img/about-1.svg')) ?>" alt="Hatimuh studio" class="aspect-[4/5] w-full object-cover">
      </div>
      <div class="absolute -bottom-8 -right-4 hidden w-52 overflow-hidden rounded-2xl border-4 border-ivory shadow-2xl sm:block">
        <img src="<?= e(asset('img/about-2.svg')) ?>" alt="Hatimuh photography" class="aspect-square w-full object-cover">
      </div>
    </div>

    <div class="reveal">
      <span class="eyebrow">Our Story</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        Ten years of making people feel <span class="italic text-gold-600">like royalty</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-plum-900/75">
        Hatimuh started with one camera, one borrowed lens and a simple belief: people look their
        best when they feel looked after. Today we are a full studio covering weddings, corporate
        galas, birthdays, picnics and journeys across Tanzania — and every booking still begins
        the same way, with a conversation.
      </p>
      <p class="mt-4 text-base leading-relaxed text-plum-900/75">
        We arrive early, we listen carefully, and we plan the shots that matter before the lights
        come on. That is the whole difference between a set of photographs and a story you will
        tell for the rest of your life.
      </p>

      <div class="mt-9 grid gap-5 sm:grid-cols-2">
        <?php foreach ([
            ['title' => 'Locally rooted', 'body' => 'Based in Dar es Salaam, working all over Tanzania.'],
            ['title' => 'Genuinely caring', 'body' => 'A small team that treats every client like family.'],
            ['title' => 'Artistically trained', 'body' => 'Editorial-level editing and colour grading on every gallery.'],
            ['title' => 'Reliable to the day', 'body' => 'We arrive early, we deliver on time, always.'],
        ] as $point): ?>
          <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <div>
              <p class="text-sm font-semibold text-plum-950"><?= e($point['title']) ?></p>
              <p class="mt-1 text-sm text-plum-900/65"><?= e($point['body']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ===================== MISSION / VISION / GOAL ===================== -->
<section class="section relative overflow-hidden bg-cream/60">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Why We Exist</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        Our Mission, Vision &amp; <span class="italic text-gold-600">Goal</span>
      </h2>
      <p class="mt-5 text-base leading-relaxed text-plum-800/70">
        Photography is not our job — it is our craft, our purpose, and our promise to you.
      </p>
    </div>

    <div class="mt-14 grid gap-6 lg:grid-cols-3">
      <?php foreach ($values as $i => $value):
          $meta = $valueMeta[$value['kind'] ?? 'goal'] ?? $valueMeta['goal'];
      ?>
        <article class="card reveal relative overflow-hidden p-8 md:p-9" style="transition-delay: <?= $i * 110 ?>ms">
          <div class="flex items-center justify-between">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-plum-950 text-gold-300 shadow-lg">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $meta['icon'] ?></svg>
            </span>
            <span class="text-[10px] font-semibold uppercase tracking-[0.24em] text-plum-900/35"><?= e($meta['label']) ?></span>
          </div>
          <h3 class="mt-6 font-display text-3xl font-semibold text-plum-950"><?= e($value['title']) ?></h3>
          <p class="mt-4 text-sm leading-[1.8] text-plum-900/75"><?= e($value['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== STATS ===================== -->
<section class="relative overflow-hidden bg-plum-950 py-20 text-white">
  <div class="pointer-events-none absolute -left-32 top-0 h-80 w-80 rounded-full bg-plum-700/40 blur-3xl"></div>
  <div class="container-x relative">
    <div class="grid gap-10 text-center sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($stats as $stat): ?>
        <div class="reveal">
          <p class="font-display text-5xl font-semibold text-gold-gradient"><?= e($stat['value']) ?></p>
          <p class="mt-3 text-xs uppercase tracking-[0.2em] text-white/55"><?= e($stat['label']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="section relative overflow-hidden">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center">
      <span class="eyebrow eyebrow-center justify-center">Client Love</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        Kind words from <span class="italic text-gold-600">happy queens</span>
      </h2>
    </div>

    <div class="relative mt-12">
      <div class="snap-x-track pb-2" data-testimonial-track>
        <?php foreach ($testimonials as $t): ?>
          <figure class="snap-item w-[85vw] max-w-md sm:w-[420px]">
            <div class="flex h-full flex-col rounded-[2rem] border border-plum-900/10 bg-white p-7 shadow-sm transition hover:border-gold-300/50 hover:shadow-soft">
              <div class="flex items-center gap-1 text-gold-400">
                <?php for ($i = 0; $i < (int) ($t['rating'] ?? 5); $i++): ?>
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
                <?php endfor; ?>
              </div>
              <blockquote class="mt-5 flex-1 font-display text-xl leading-relaxed text-plum-900/85">“<?= e($t['quote']) ?>”</blockquote>
              <figcaption class="mt-6 flex items-center gap-3 border-t border-plum-900/10 pt-5">
                <img src="<?= e(asset($t['image'])) ?>" alt="" class="h-11 w-11 rounded-full object-cover ring-2 ring-gold-300/40">
                <div>
                  <p class="text-sm font-semibold text-plum-950"><?= e($t['client_name']) ?></p>
                  <p class="text-xs text-plum-900/50"><?= e($t['client_role']) ?></p>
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

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-plum-950 py-20 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-gold-500/15 blur-3xl"></div>
  <div class="container-x relative text-center">
    <h2 class="mx-auto max-w-2xl font-display text-4xl font-semibold md:text-5xl">
      Let's tell <span class="italic text-gold-gradient">your</span> story
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/70">Tell us about your celebration and we will reply within 24 hours.</p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-gold">Book Your Event</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
