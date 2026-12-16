<?php
/**
 * Booking page.
 *
 * @var array $services
 * @var array $packages
 * @var array $errors
 */
$services = $services ?? [];
$packages = $packages ?? [];
$errors   = $errors ?? [];
$hero = [
    'eyebrow' => 'Book Your Event',
    'heading' => 'Reserve your date',
    'lead'    => 'Fill in the form and we will come back within 24 hours with availability, a tailored package and a clear quote — no obligation.',
    'image'   => 'assets/img/cta-veil.svg',
];
$eventTypes = ['Wedding', 'Birthday Party', 'Picnic / Getaway', 'Tour / Travel', 'Corporate Event', 'Anniversary', 'Other'];
?>
<?php require dirname(__DIR__) . '/partials/page-hero.php'; ?>

<!-- ===================== BOOKING ===================== -->
<section id="book" class="section relative">
  <div class="pointer-events-none absolute -right-40 top-10 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>

  <div class="container-x relative grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">

    <!-- Side info -->
    <div class="reveal lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow">Before You Start</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        Three things to <span class="italic text-gold-600">have ready</span>
      </h2>
      <p class="mt-4 text-base leading-relaxed text-plum-900/70">
        Nothing is confirmed until we speak — but the more you tell us now, the sharper the quote
        we send back.
      </p>

      <ul class="mt-8 space-y-5">
        <?php foreach ([
            ['title' => 'The date', 'body' => 'Your event date — plus a backup date if your heart is set elsewhere.'],
            ['title' => 'The place', 'body' => 'The venue or city. We cover the whole of Tanzania, travel included.'],
            ['title' => 'The feeling', 'body' => 'The mood you want in the photographs — formal, joyful, cinematic, raw.'],
        ] as $point): ?>
          <li class="flex items-start gap-4">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-gold-400/40 bg-gold-400/10 font-display text-sm font-semibold text-gold-600"><?= e($point['title'][0]) ?></span>
            <div>
              <p class="font-display text-lg font-semibold text-plum-950"><?= e($point['title']) ?></p>
              <p class="mt-1 text-sm leading-relaxed text-plum-900/65"><?= e($point['body']) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>

      <!-- Package quick picks -->
      <?php if ($packages !== []): ?>
        <div class="mt-10 rounded-[2rem] border border-plum-900/10 bg-white p-6 shadow-sm">
          <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-plum-900/40">Popular packages</p>
          <div class="mt-4 space-y-3">
            <?php foreach ($packages as $package): ?>
              <div class="flex items-center justify-between gap-4 rounded-xl border border-plum-900/8 px-4 py-3">
                <div>
                  <p class="text-sm font-semibold text-plum-950"><?= e($package['name']) ?></p>
                  <p class="text-xs text-plum-900/55"><?= e($package['duration']) ?></p>
                </div>
                <p class="font-display text-lg font-semibold text-gold-600"><?= e($package['price']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
          <a href="<?= e(url('/packages')) ?>" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-gold-600 transition hover:gap-3">
            Compare all packages
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      <?php endif; ?>

      <?php if ($services !== []): ?>
        <div class="mt-6 flex flex-wrap gap-2">
          <?php foreach ($services as $service): ?>
            <span class="rounded-full border border-plum-900/12 px-3.5 py-1.5 text-xs font-medium text-plum-900/65"><?= e($service['title']) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Form -->
    <div class="reveal">
      <div class="rounded-[2rem] border border-plum-900/10 bg-white p-6 shadow-soft md:p-9">

        <?php if ($success = flash('success')): ?>
          <div class="mb-7 flex items-start gap-3 rounded-2xl border border-gold-300/50 bg-gold-50 p-5 text-sm text-plum-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <span><?= e($success) ?></span>
          </div>
        <?php endif; ?>

        <?php if ($failure = flash('error')): ?>
          <div class="mb-7 flex items-start gap-3 rounded-2xl border border-red-300/60 bg-red-50 p-5 text-sm text-red-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.01"/><circle cx="12" cy="12" r="9"/></svg>
            <span><?= e($failure) ?></span>
          </div>
        <?php endif; ?>

        <h2 class="font-display text-3xl font-semibold text-plum-950">Tell us about your event</h2>
        <p class="mt-2 text-sm text-plum-900/60">Fields marked with <span class="text-red-500">*</span> are required.</p>

        <form method="post" action="<?= e(url('/book')) ?>" class="mt-7 space-y-5" novalidate>
          <?= csrf_field() ?>
          <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

          <div class="grid gap-5 sm:grid-cols-2">
            <div>
              <label class="label" for="name">Full name <span class="text-red-500">*</span></label>
              <input class="field <?= isset($errors['name']) ? '!border-red-400' : '' ?>" id="name" name="name" type="text" required value="<?= e(old('name')) ?>" placeholder="Amina Hassan">
              <?php if (isset($errors['name'])): ?>
                <p class="mt-1.5 text-xs text-red-600"><?= e($errors['name']) ?></p>
              <?php endif; ?>
            </div>

            <div>
              <label class="label" for="phone">Phone / WhatsApp <span class="text-red-500">*</span></label>
              <input class="field <?= isset($errors['phone']) ? '!border-red-400' : '' ?>" id="phone" name="phone" type="tel" required value="<?= e(old('phone')) ?>" placeholder="+255 ...">
              <?php if (isset($errors['phone'])): ?>
                <p class="mt-1.5 text-xs text-red-600"><?= e($errors['phone']) ?></p>
              <?php endif; ?>
            </div>

            <div class="sm:col-span-2">
              <label class="label" for="email">Email <span class="text-red-500">*</span></label>
              <input class="field <?= isset($errors['email']) ? '!border-red-400' : '' ?>" id="email" name="email" type="email" required value="<?= e(old('email')) ?>" placeholder="you@email.com">
              <?php if (isset($errors['email'])): ?>
                <p class="mt-1.5 text-xs text-red-600"><?= e($errors['email']) ?></p>
              <?php endif; ?>
            </div>

            <div>
              <label class="label" for="event_type">Event type <span class="text-red-500">*</span></label>
              <select class="field <?= isset($errors['event_type']) ? '!border-red-400' : '' ?>" id="event_type" name="event_type" required>
                <option value="">Choose one…</option>
                <?php foreach ($eventTypes as $type): ?>
                  <option value="<?= e($type) ?>" <?= old('event_type') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($errors['event_type'])): ?>
                <p class="mt-1.5 text-xs text-red-600"><?= e($errors['event_type']) ?></p>
              <?php endif; ?>
            </div>

            <div>
              <label class="label" for="event_date">Event date</label>
              <input class="field <?= isset($errors['event_date']) ? '!border-red-400' : '' ?>" id="event_date" name="event_date" type="date" value="<?= e(old('event_date')) ?>">
              <?php if (isset($errors['event_date'])): ?>
                <p class="mt-1.5 text-xs text-red-600"><?= e($errors['event_date']) ?></p>
              <?php endif; ?>
            </div>

            <div class="sm:col-span-2">
              <label class="label" for="location">Location</label>
              <input class="field" id="location" name="location" type="text" value="<?= e(old('location')) ?>" placeholder="Venue or city">
            </div>

            <div class="sm:col-span-2">
              <label class="label" for="message">Tell us about it</label>
              <textarea class="field" id="message" name="message" rows="5" placeholder="Guest count, mood, must-have shots…"><?= e(old('message')) ?></textarea>
              <?php if (isset($errors['message'])): ?>
                <p class="mt-1.5 text-xs text-red-600"><?= e($errors['message']) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <button type="submit" class="btn btn-gold w-full">
            Request My Quote
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
          </button>
          <p class="text-center text-xs text-plum-900/50">We reply within 24 hours · Your details stay private</p>
        </form>
      </div>
    </div>
  </div>
</section>
