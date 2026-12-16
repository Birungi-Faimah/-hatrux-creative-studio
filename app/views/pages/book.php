<?php
/**
 * Booking page.
 * @var array $services
 * @var array $packages
 * @var array $errors
 */
$services   = $services ?? [];
$packages   = $packages ?? [];
$errors     = $errors   ?? [];
$eventTypes = [
    'Portrait & Lifestyle',
    'Wedding',
    'Birthday Party',
    'Corporate Event',
    'Product & Brand Shoot',
    'Event Videography',
    'Social Media Reels',
    'Anniversary',
    'Other',
];
?>

<!-- ===================== HERO ===================== -->
<section class="relative overflow-hidden bg-navy-950 pt-36 pb-24 text-white">
  <div class="pointer-events-none absolute -left-40 top-0 h-[36rem] w-[36rem] rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Book a Session</span>
    <h1 class="mt-5 font-display text-4xl font-bold text-white md:text-6xl">
      Let's Create Something <span class="text-gold-gradient">Amazing</span>
    </h1>
    <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/65">
      Fill in the form below and we will reply within 24 hours with availability,
      a tailored package and a clear quote — no obligation, no pressure.
    </p>
    <!-- Trust badges -->
    <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
      <?php foreach ([
        ['✓', 'Free consultation'],
        ['✓', 'Reply within 24 hours'],
        ['✓', 'No hidden charges'],
        ['✓', '100% satisfaction guaranteed'],
      ] as [$icon, $label]): ?>
        <span class="flex items-center gap-2 rounded-full border border-white/15 bg-white/8 px-4 py-2 text-sm text-white/75">
          <span class="font-bold text-red-400"><?= $icon ?></span> <?= e($label) ?>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/../partials/marquee.php'; ?>

<!-- ===================== BOOKING SECTION ===================== -->
<section class="section relative">
  <div class="pointer-events-none absolute -right-40 top-10 h-96 w-96 rounded-full bg-red-600/5 blur-3xl"></div>
  <div class="container-x relative grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">

    <!-- Sidebar -->
    <div class="reveal space-y-6 lg:sticky lg:top-28 lg:self-start">

      <!-- How it works -->
      <div class="rounded-[2rem] border border-navy-900/10 bg-white p-7 shadow-soft">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-red-600">How It Works</p>
        <h2 class="mt-2 font-display text-2xl font-bold text-navy-950">3 Simple Steps</h2>
        <ul class="mt-6 space-y-5">
          <?php foreach ([
            ['01', 'Fill the Form',    'Tell us about your event, date, location and what you need.'],
            ['02', 'Get Your Quote',   'We reply within 24 hours with availability and a tailored quote.'],
            ['03', 'Confirm & Create', '50% deposit confirms your date — then we get to work.'],
          ] as [$num, $title, $body]): ?>
            <li class="flex items-start gap-4">
              <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-red-600 font-display text-sm font-bold text-white"><?= $num ?></span>
              <div>
                <p class="font-bold text-navy-950"><?= e($title) ?></p>
                <p class="mt-0.5 text-sm leading-relaxed text-navy-900/60"><?= e($body) ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Packages quick view -->
      <?php if ($packages !== []): ?>
        <div class="rounded-[2rem] border border-navy-900/10 bg-white p-6 shadow-soft">
          <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-red-600">Popular Packages</p>
          <div class="mt-4 space-y-3">
            <?php foreach ($packages as $package): ?>
              <div class="flex items-center justify-between gap-4 rounded-xl border border-navy-900/08 bg-cream/50 px-4 py-3 transition hover:border-red-500/30">
                <div>
                  <p class="text-sm font-bold text-navy-950"><?= e($package['name']) ?></p>
                  <p class="text-xs text-navy-900/50"><?= e($package['duration']) ?></p>
                </div>
                <p class="font-display text-lg font-bold text-red-600"><?= e($package['price']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
          <a href="<?= e(url('/packages')) ?>" class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-red-600 transition hover:gap-3">
            View all packages & pricing
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      <?php endif; ?>

      <!-- Services tags -->
      <?php if ($services !== []): ?>
        <div class="rounded-[2rem] border border-navy-900/10 bg-white p-6 shadow-soft">
          <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-red-600 mb-4">Our Services</p>
          <div class="flex flex-wrap gap-2">
            <?php foreach ($services as $service): ?>
              <span class="rounded-full border border-navy-900/12 bg-cream/60 px-3.5 py-1.5 text-xs font-semibold text-navy-900/70"><?= e($service['title']) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Contact quick links -->
      <div class="rounded-[2rem] bg-navy-950 p-6 text-white">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-red-400 mb-4">Prefer to Talk?</p>
        <a href="tel:+96541131988" class="flex items-center gap-3 rounded-xl border border-white/10 px-4 py-3 transition hover:border-red-500/50 mb-3">
          <svg class="h-5 w-5 text-red-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
          <span class="text-sm font-semibold">+965 41131988</span>
        </a>
        <a href="https://wa.me/96541131988" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-xl border border-white/10 px-4 py-3 transition hover:border-[#25D366]/50">
          <svg class="h-5 w-5 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2A9.9 9.9 0 0 0 2.1 11.9a9.8 9.8 0 0 0 1.35 4.96L2 22l5.28-1.38a9.9 9.9 0 0 0 4.76 1.21h.01A9.9 9.9 0 0 0 22 11.92 9.9 9.9 0 0 0 12.04 2Z"/></svg>
          <span class="text-sm font-semibold">Chat on WhatsApp</span>
        </a>
      </div>

    </div>

    <!-- Booking Form -->
    <div class="reveal">
      <div class="rounded-[2rem] border border-navy-900/10 bg-white p-7 shadow-soft md:p-10">

        <?php if ($success = flash('success')): ?>
          <div class="mb-7 flex items-start gap-3 rounded-2xl border border-green-300/50 bg-green-50 p-5 text-sm text-green-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <div>
              <p class="font-bold">Booking request received!</p>
              <p class="mt-1"><?= e($success) ?></p>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($failure = flash('error')): ?>
          <div class="mb-7 flex items-start gap-3 rounded-2xl border border-red-300/60 bg-red-50 p-5 text-sm text-red-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.01"/><circle cx="12" cy="12" r="9"/></svg>
            <span><?= e($failure) ?></span>
          </div>
        <?php endif; ?>

        <div class="mb-7 border-b border-navy-900/08 pb-6">
          <h2 class="font-display text-3xl font-bold text-navy-950">Book Your Session</h2>
          <p class="mt-2 text-sm text-navy-900/55">Fields marked <span class="text-red-500 font-bold">*</span> are required. We reply within 24 hours.</p>
        </div>

        <form method="post" action="<?= e(url('/book')) ?>" class="space-y-5" novalidate>
          <?= csrf_field() ?>
          <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

          <!-- Personal Info -->
          <div>
            <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.18em] text-navy-900/40">Personal Information</p>
            <div class="grid gap-5 sm:grid-cols-2">
              <div>
                <label class="label" for="name">Full Name <span class="text-red-500">*</span></label>
                <input class="field <?= isset($errors['name']) ? '!border-red-400' : '' ?>"
                       id="name" name="name" type="text" required
                       value="<?= e(old('name')) ?>" placeholder="Your full name">
                <?php if (isset($errors['name'])): ?>
                  <p class="mt-1.5 text-xs text-red-600"><?= e($errors['name']) ?></p>
                <?php endif; ?>
              </div>
              <div>
                <label class="label" for="phone">Phone / WhatsApp <span class="text-red-500">*</span></label>
                <input class="field <?= isset($errors['phone']) ? '!border-red-400' : '' ?>"
                       id="phone" name="phone" type="tel" required
                       value="<?= e(old('phone')) ?>" placeholder="+965 ...">
                <?php if (isset($errors['phone'])): ?>
                  <p class="mt-1.5 text-xs text-red-600"><?= e($errors['phone']) ?></p>
                <?php endif; ?>
              </div>
              <div class="sm:col-span-2">
                <label class="label" for="email">Email Address <span class="text-red-500">*</span></label>
                <input class="field <?= isset($errors['email']) ? '!border-red-400' : '' ?>"
                       id="email" name="email" type="email" required
                       value="<?= e(old('email')) ?>" placeholder="you@email.com">
                <?php if (isset($errors['email'])): ?>
                  <p class="mt-1.5 text-xs text-red-600"><?= e($errors['email']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Event Details -->
          <div class="border-t border-navy-900/08 pt-5">
            <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.18em] text-navy-900/40">Event Details</p>
            <div class="grid gap-5 sm:grid-cols-2">
              <div>
                <label class="label" for="event_type">Service Type <span class="text-red-500">*</span></label>
                <select class="field <?= isset($errors['event_type']) ? '!border-red-400' : '' ?>"
                        id="event_type" name="event_type" required>
                  <option value="">Select a service…</option>
                  <?php foreach ($eventTypes as $type): ?>
                    <option value="<?= e($type) ?>" <?= old('event_type') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($errors['event_type'])): ?>
                  <p class="mt-1.5 text-xs text-red-600"><?= e($errors['event_type']) ?></p>
                <?php endif; ?>
              </div>
              <div>
                <label class="label" for="event_date">Event Date</label>
                <input class="field <?= isset($errors['event_date']) ? '!border-red-400' : '' ?>"
                       id="event_date" name="event_date" type="date"
                       value="<?= e(old('event_date')) ?>" min="<?= date('Y-m-d') ?>">
                <?php if (isset($errors['event_date'])): ?>
                  <p class="mt-1.5 text-xs text-red-600"><?= e($errors['event_date']) ?></p>
                <?php endif; ?>
              </div>
              <div class="sm:col-span-2">
                <label class="label" for="location">Location / Venue</label>
                <input class="field" id="location" name="location" type="text"
                       value="<?= e(old('location')) ?>" placeholder="City, venue or address">
              </div>
              <div class="sm:col-span-2">
                <label class="label" for="message">Tell Us More</label>
                <textarea class="field" id="message" name="message" rows="5"
                          placeholder="Guest count, mood, specific shots, budget range, any special requirements..."><?= e(old('message')) ?></textarea>
                <?php if (isset($errors['message'])): ?>
                  <p class="mt-1.5 text-xs text-red-600"><?= e($errors['message']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Submit -->
          <div class="border-t border-navy-900/08 pt-5">
            <button type="submit" class="btn btn-red w-full text-base">
              Send Booking Request
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
            </button>
            <p class="mt-3 text-center text-xs text-navy-900/45">
              We reply within 24 hours · Your details stay private · No spam, ever
            </p>
          </div>
        </form>
      </div>
    </div>

  </div>
</section>

<!-- ===================== GUARANTEES ===================== -->
<section class="section bg-cream/60">
  <div class="container-x">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ([
        ['🏆', 'Professional Quality',  'High-end equipment and creative excellence on every project.'],
        ['⏰', 'On Time Delivery',       'We respect your time and always deliver on schedule.'],
        ['🤝', 'Customer Focused',       'Tailored solutions designed around your vision and goals.'],
        ['✅', '100% Satisfaction',      'Your satisfaction is our priority — guaranteed every time.'],
      ] as $i => [$emoji, $title, $desc]): ?>
        <div class="reveal flex items-start gap-4 rounded-2xl border border-navy-900/10 bg-white p-5 shadow-soft" style="transition-delay: <?= $i * 80 ?>ms">
          <span class="text-2xl"><?= $emoji ?></span>
          <div>
            <p class="font-bold text-navy-950"><?= e($title) ?></p>
            <p class="mt-1 text-xs leading-relaxed text-navy-900/60"><?= e($desc) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
