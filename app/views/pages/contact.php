<?php
/**
 * Contact page.
 * @var array $contact
 * @var array $social
 * @var array $errors
 */
$contact = $contact ?? config('app.contact');
$social  = $social  ?? config('app.social');
$errors  = $errors  ?? [];
$socialLabels = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'];
?>

<!-- ===================== HERO ===================== -->
<section class="relative overflow-hidden bg-navy-950 pt-36 pb-20 text-white">
  <div class="pointer-events-none absolute -left-40 top-0 h-[32rem] w-[32rem] rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Contact Us</span>
    <h1 class="mt-5 font-display text-4xl font-bold text-white md:text-6xl">
      Let's Create Something <span class="text-gold-gradient">Amazing</span>
    </h1>
    <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/65">
      Whether it's a moment, a brand, or a story — we are here to bring it to life.
      Send us a message and we'll reply within 24 hours.
    </p>
  </div>
</section>

<?php require dirname(__DIR__) . '/../partials/marquee.php'; ?>

<!-- ===================== CONTACT CARDS ===================== -->
<section class="relative -mt-10 z-10">
  <div class="container-x">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

      <!-- Phone -->
      <a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'])) ?>"
         class="group flex items-center gap-4 rounded-2xl border border-navy-900/10 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:border-red-500/30 hover:shadow-lg">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-red-600 text-white shadow-glow">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
        </span>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-navy-900/40">Call Us</p>
          <p class="mt-0.5 text-sm font-semibold text-navy-900 group-hover:text-red-600"><?= e($contact['phone']) ?></p>
        </div>
      </a>

      <!-- Email -->
      <a href="mailto:<?= e($contact['email']) ?>"
         class="group flex items-center gap-4 rounded-2xl border border-navy-900/10 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:border-red-500/30 hover:shadow-lg">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-navy-950 text-white">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
        </span>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-navy-900/40">Email Us</p>
          <p class="mt-0.5 text-sm font-semibold text-navy-900 group-hover:text-red-600"><?= e($contact['email']) ?></p>
        </div>
      </a>

      <!-- WhatsApp -->
      <a href="https://wa.me/<?= e($contact['whatsapp']) ?>" target="_blank" rel="noopener"
         class="group flex items-center gap-4 rounded-2xl border border-navy-900/10 bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:border-[#25D366]/40 hover:shadow-lg">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-[#25D366] text-white">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2A9.9 9.9 0 0 0 2.1 11.9a9.8 9.8 0 0 0 1.35 4.96L2 22l5.28-1.38a9.9 9.9 0 0 0 4.76 1.21h.01A9.9 9.9 0 0 0 22 11.92 9.9 9.9 0 0 0 12.04 2Zm5.8 14.06c-.25.69-1.44 1.32-1.99 1.4-.5.08-1.14.12-1.84-.11a16.6 16.6 0 0 1-1.66-.62c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.58-.36.78-.36h.56c.18 0 .42-.07.66.5.25.6.84 2.06.91 2.21.08.15.13.32.03.52-.1.19-.15.32-.3.49l-.44.52c-.15.15-.3.31-.13.6.17.3.75 1.24 1.61 2.02 1.1 1 2.03 1.3 2.32 1.45.29.15.46.12.63-.07.17-.19.73-.85.92-1.14.19-.29.39-.24.65-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.35.07.12.07.72-.18 1.4Z"/></svg>
        </span>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-navy-900/40">WhatsApp</p>
          <p class="mt-0.5 text-sm font-semibold text-navy-900 group-hover:text-[#25D366]">Chat with us</p>
        </div>
      </a>

      <!-- Location -->
      <div class="flex items-center gap-4 rounded-2xl border border-navy-900/10 bg-white p-5 shadow-soft">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-navy-950 text-white">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg>
        </span>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-navy-900/40">Location</p>
          <p class="mt-0.5 text-sm font-semibold text-navy-900"><?= e($contact['address']) ?></p>
          <p class="text-xs text-navy-900/50"><?= e($contact['hours']) ?></p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ===================== FORM + SIDEBAR ===================== -->
<section class="section">
  <div class="container-x grid gap-12 lg:grid-cols-[1.2fr_0.8fr] lg:gap-16">

    <!-- Contact Form -->
    <div class="reveal">
      <span class="eyebrow">Send a Message</span>
      <h2 class="mt-4 font-display text-3xl font-bold text-navy-950 md:text-4xl">
        We reply within <span class="text-red-600">24 hours</span>
      </h2>
      <p class="mt-3 max-w-lg text-base leading-relaxed text-navy-900/65">
        Share as much or as little as you like — we'll come back with availability,
        a package suggestion and a clear quote.
      </p>

      <?php if ($success = flash('success')): ?>
        <div class="mt-6 flex items-start gap-3 rounded-2xl border border-green-300/50 bg-green-50 p-5 text-sm text-green-800">
          <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          <span><?= e($success) ?></span>
        </div>
      <?php endif; ?>

      <?php if ($failure = flash('error')): ?>
        <div class="mt-6 flex items-start gap-3 rounded-2xl border border-red-300/60 bg-red-50 p-5 text-sm text-red-800">
          <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.01"/><circle cx="12" cy="12" r="9"/></svg>
          <span><?= e($failure) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(url('/contact')) ?>" class="mt-8 space-y-5" novalidate>
        <?= csrf_field() ?>
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label class="label" for="contact-name">Full Name *</label>
            <input class="field <?= isset($errors['name']) ? '!border-red-400' : '' ?>"
                   id="contact-name" name="name" type="text" required
                   value="<?= e(old('name')) ?>" placeholder="Your full name">
            <?php if (isset($errors['name'])): ?>
              <p class="mt-1.5 text-xs text-red-600"><?= e($errors['name']) ?></p>
            <?php endif; ?>
          </div>
          <div>
            <label class="label" for="contact-email">Email Address *</label>
            <input class="field <?= isset($errors['email']) ? '!border-red-400' : '' ?>"
                   id="contact-email" name="email" type="email" required
                   value="<?= e(old('email')) ?>" placeholder="you@email.com">
            <?php if (isset($errors['email'])): ?>
              <p class="mt-1.5 text-xs text-red-600"><?= e($errors['email']) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <label class="label" for="contact-subject">Subject <span class="font-normal normal-case tracking-normal text-navy-900/40">(optional)</span></label>
          <input class="field" id="contact-subject" name="subject" type="text"
                 value="<?= e(old('subject')) ?>" placeholder="e.g. Wedding photography — June 2026">
        </div>

        <div>
          <label class="label" for="contact-message">Message *</label>
          <textarea class="field <?= isset($errors['message']) ? '!border-red-400' : '' ?>"
                    id="contact-message" name="message" rows="6" required
                    placeholder="Tell us about your project, event date, location and any specific requirements..."><?= e(old('message')) ?></textarea>
          <?php if (isset($errors['message'])): ?>
            <p class="mt-1.5 text-xs text-red-600"><?= e($errors['message']) ?></p>
          <?php endif; ?>
        </div>

        <div class="flex items-center justify-between gap-4 flex-wrap">
          <button type="submit" class="btn btn-red">
            Send Message
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
          </button>
          <p class="text-xs text-navy-900/45">Your details stay private — we never share them.</p>
        </div>
      </form>
    </div>

    <!-- Sidebar -->
    <aside class="reveal space-y-6 lg:sticky lg:top-28 lg:self-start">

      <!-- Studio info card -->
      <div class="overflow-hidden rounded-[2rem] border border-navy-900/10 bg-white shadow-soft">
        <div class="relative h-40 overflow-hidden bg-navy-950">
          <div class="absolute inset-0 bg-gradient-to-br from-navy-950 via-navy-900 to-red-900/60"></div>
          <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-red-600 text-white mb-3">
              <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="15" height="13" rx="2"/><path d="m17 9 5-3v12l-5-3"/><circle cx="9" cy="12" r="2.5"/></svg>
            </span>
            <p class="font-display text-xl font-bold text-white">HATRUX</p>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-400">Creative Studio</p>
          </div>
        </div>

        <div class="p-6 space-y-4">
          <!-- Why choose us -->
          <?php foreach ([
            ['Professional Quality', 'High-end equipment & creative excellence'],
            ['On Time Delivery',     'We respect your time and deadlines'],
            ['Customer Focused',     'Tailored solutions to bring your vision to life'],
            ['100% Satisfaction',    'Your satisfaction is our priority'],
          ] as [$title, $desc]): ?>
            <div class="flex items-start gap-3">
              <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
              <div>
                <p class="text-sm font-semibold text-navy-950"><?= e($title) ?></p>
                <p class="text-xs text-navy-900/55"><?= e($desc) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Social links -->
      <div class="rounded-[2rem] border border-navy-900/10 bg-white p-6 shadow-soft">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-navy-900/40">Follow the Studio</p>
        <p class="mt-1 text-sm text-navy-900/60">@hatrux.studio</p>
        <div class="mt-4 flex items-center gap-2.5">
          <?php foreach ($socialLabels as $key => $label): ?>
            <a href="<?= e($social[$key]) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>"
               class="grid h-10 w-10 place-items-center rounded-full border border-navy-900/12 text-navy-900/60 transition hover:border-red-500 hover:bg-red-600/10 hover:text-red-600">
              <span class="sr-only"><?= e($label) ?></span>
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.4"/><circle cx="17" cy="7" r="1.1" fill="currentColor" stroke="none"/></svg>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Book CTA -->
      <div class="rounded-[2rem] bg-navy-950 p-6 text-white">
        <h3 class="font-display text-xl font-bold">Ready to book?</h3>
        <p class="mt-2 text-sm leading-relaxed text-white/65">
          Use the booking form to give us all the details and get a tailored quote fast.
        </p>
        <a href="<?= e(url('/book')) ?>" class="btn btn-red mt-5 w-full">Open Booking Form</a>
      </div>

    </aside>
  </div>
</section>

<!-- ===================== PAYMENTS ACCEPTED ===================== -->
<section class="section bg-cream/60">
  <div class="container-x text-center reveal">
    <span class="eyebrow eyebrow-center justify-center">Payments</span>
    <h2 class="mt-4 font-display text-3xl font-bold text-navy-950">We Accept</h2>
    <div class="mt-8 flex flex-wrap items-center justify-center gap-6">
      <?php foreach ([
        ['$', 'USD', 'US Dollars'],
        ['KD', 'KWD', 'Kuwaiti Dinar'],
        ['Shs', 'UGX', 'Ugandan Shillings'],
      ] as [$symbol, $code, $name]): ?>
        <div class="flex items-center gap-3 rounded-2xl border border-navy-900/10 bg-white px-6 py-4 shadow-soft">
          <span class="grid h-10 w-10 place-items-center rounded-full bg-red-600 font-bold text-white text-sm"><?= e($symbol) ?></span>
          <div class="text-left">
            <p class="text-sm font-bold text-navy-950"><?= e($code) ?></p>
            <p class="text-xs text-navy-900/50"><?= e($name) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="mt-6 text-sm text-navy-900/50">Prices may vary depending on location, project requirements, transport, equipment and editing complexity.</p>
  </div>
</section>
