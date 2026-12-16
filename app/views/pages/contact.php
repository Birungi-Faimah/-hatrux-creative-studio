<?php
/**
 * Contact page.
 *
 * @var array $contact
 * @var array $social
 * @var array $errors
 */
$contact = $contact ?? config('app.contact');
$social  = $social ?? config('app.social');
$errors  = $errors ?? [];
$hero = [
    'eyebrow' => 'Get In Touch',
    'heading' => 'Tell us what you are planning',
    'lead'    => 'Questions, quotes, availability or a full brief — send it across and a real person from the studio will reply within 24 hours.',
    'image'   => 'assets/img/cta-veil.svg',
];
$socialLabels = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'];
?>
<?php require dirname(__DIR__) . '/partials/page-hero.php'; ?>

<!-- ===================== FORM + DETAILS ===================== -->
<section class="section relative">
  <div class="container-x grid gap-12 lg:grid-cols-[1.15fr_0.85fr] lg:gap-16">

    <!-- Form -->
    <div class="reveal">
      <span class="eyebrow">Send a message</span>
      <h2 class="mt-5 font-display text-4xl font-semibold text-plum-950 md:text-5xl">
        We reply within <span class="italic text-gold-600">24 hours</span>
      </h2>
      <p class="mt-4 max-w-lg text-base leading-relaxed text-plum-900/70">
        Share as much or as little as you like — we will come back with availability, a package
        suggestion and a clear quote.
      </p>

      <?php if ($success = flash('success')): ?>
        <div class="mt-7 flex items-start gap-3 rounded-2xl border border-gold-300/50 bg-gold-50 p-5 text-sm text-plum-800">
          <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          <span><?= e($success) ?></span>
        </div>
      <?php endif; ?>

      <?php if ($failure = flash('error')): ?>
        <div class="mt-7 flex items-start gap-3 rounded-2xl border border-red-300/60 bg-red-50 p-5 text-sm text-red-800">
          <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.01"/><circle cx="12" cy="12" r="9"/></svg>
          <span><?= e($failure) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(url('/contact')) ?>" class="mt-8 space-y-5" novalidate>
        <?= csrf_field() ?>
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label class="label" for="contact-name">Your name</label>
            <input class="field <?= isset($errors['name']) ? '!border-red-400' : '' ?>" id="contact-name" name="name" type="text" required value="<?= e(old('name')) ?>" placeholder="Amina Hassan">
            <?php if (isset($errors['name'])): ?>
              <p class="mt-1.5 text-xs text-red-600"><?= e($errors['name']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label class="label" for="contact-email">Email</label>
            <input class="field <?= isset($errors['email']) ? '!border-red-400' : '' ?>" id="contact-email" name="email" type="email" required value="<?= e(old('email')) ?>" placeholder="you@email.com">
            <?php if (isset($errors['email'])): ?>
              <p class="mt-1.5 text-xs text-red-600"><?= e($errors['email']) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <label class="label" for="contact-subject">Subject <span class="font-normal normal-case tracking-normal text-plum-900/40">(optional)</span></label>
          <input class="field" id="contact-subject" name="subject" type="text" value="<?= e(old('subject')) ?>" placeholder="Wedding photography for 12 June">
        </div>

        <div>
          <label class="label" for="contact-message">Message</label>
          <textarea class="field <?= isset($errors['message']) ? '!border-red-400' : '' ?>" id="contact-message" name="message" rows="6" required placeholder="Tell us about your event, the date, the venue and how many guests you expect."><?= e(old('message')) ?></textarea>
          <?php if (isset($errors['message'])): ?>
            <p class="mt-1.5 text-xs text-red-600"><?= e($errors['message']) ?></p>
          <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-gold">
          Send Message
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
        </button>

        <p class="text-xs text-plum-900/50">Your details stay private — we never share them.</p>
      </form>
    </div>

    <!-- Details -->
    <aside class="reveal lg:sticky lg:top-28 lg:self-start">
      <div class="overflow-hidden rounded-[2rem] border border-plum-900/10 bg-white shadow-soft">
        <div class="relative h-44 overflow-hidden bg-plum-950">
          <img src="<?= e(asset('img/about-2.svg')) ?>" alt="" class="h-full w-full object-cover opacity-60">
          <div class="absolute inset-0 bg-gradient-to-t from-plum-950 to-transparent"></div>
          <p class="absolute bottom-5 left-6 font-display text-2xl font-semibold text-white">Hatimuh Studio</p>
        </div>

        <div class="space-y-5 p-7">
          <a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'])) ?>" class="flex items-start gap-4 transition hover:text-gold-600">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-plum-950 text-gold-300">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
            </span>
            <span>
              <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-plum-900/40">Phone</span>
              <span class="mt-1 block text-sm font-medium text-plum-900"><?= e($contact['phone']) ?></span>
            </span>
          </a>

          <a href="mailto:<?= e($contact['email']) ?>" class="flex items-start gap-4 transition hover:text-gold-600">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-plum-950 text-gold-300">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
            </span>
            <span>
              <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-plum-900/40">Email</span>
              <span class="mt-1 block text-sm font-medium text-plum-900"><?= e($contact['email']) ?></span>
            </span>
          </a>

          <a href="https://wa.me/<?= e($contact['whatsapp']) ?>" target="_blank" rel="noopener" class="flex items-start gap-4 transition hover:text-gold-600">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#25D366]/15 text-[#25D366]">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2A9.9 9.9 0 0 0 2.1 11.9a9.8 9.8 0 0 0 1.35 4.96L2 22l5.28-1.38a9.9 9.9 0 0 0 4.76 1.21h.01A9.9 9.9 0 0 0 22 11.92 9.9 9.9 0 0 0 12.04 2Zm5.8 14.06c-.25.69-1.44 1.32-1.99 1.4-.5.08-1.14.12-1.84-.11a16.6 16.6 0 0 1-1.66-.62c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.58-.36.78-.36h.56c.18 0 .42-.07.66.5.25.6.84 2.06.91 2.21.08.15.13.32.03.52-.1.19-.15.32-.3.49l-.44.52c-.15.15-.3.31-.13.6.17.3.75 1.24 1.61 2.02 1.1 1 2.03 1.3 2.32 1.45.29.15.46.12.63-.07.17-.19.73-.85.92-1.14.19-.29.39-.24.65-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.35.07.12.07.72-.18 1.4Z"/></svg>
            </span>
            <span>
              <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-plum-900/40">WhatsApp</span>
              <span class="mt-1 block text-sm font-medium text-plum-900">Chat with the studio</span>
            </span>
          </a>

          <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-plum-950 text-gold-300">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg>
            </span>
            <span>
              <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-plum-900/40">Studio</span>
              <span class="mt-1 block text-sm font-medium text-plum-900"><?= e($contact['address']) ?></span>
              <span class="mt-1 block text-xs text-plum-900/55"><?= e($contact['hours']) ?></span>
            </span>
          </div>

          <div class="divider-gold"></div>

          <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-plum-900/40">Follow the studio</p>
            <div class="mt-4 flex items-center gap-2.5">
              <?php foreach ($socialLabels as $key => $label): ?>
                <a href="<?= e($social[$key]) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>"
                   class="grid h-10 w-10 place-items-center rounded-full border border-plum-900/12 text-plum-900/60 transition hover:border-gold-400 hover:bg-gold-400/10 hover:text-gold-600">
                  <span class="sr-only"><?= e($label) ?></span>
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.4"/><circle cx="17" cy="7" r="1.1" fill="currentColor" stroke="none"/></svg>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-6 rounded-[2rem] border border-plum-900/10 bg-cream/70 p-7">
        <h3 class="font-display text-xl font-semibold text-plum-950">Rather book straight away?</h3>
        <p class="mt-2 text-sm leading-relaxed text-plum-900/70">
          The booking form gives us the details we need to prepare a proper quote in one go.
        </p>
        <a href="<?= e(url('/book')) ?>" class="btn btn-plum mt-5 w-full">Open Booking Form</a>
      </div>
    </aside>
  </div>
</section>
