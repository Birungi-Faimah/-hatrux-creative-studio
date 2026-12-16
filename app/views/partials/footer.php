<?php
/**
 * @var array $contact
 * @var array $social
 */
$year = date('Y');
?>
<footer class="relative overflow-hidden bg-navy-950 text-white/70">
  <div class="pointer-events-none absolute -left-32 top-0 h-80 w-80 rounded-full bg-navy-800/40 blur-3xl"></div>
  <div class="pointer-events-none absolute -right-24 bottom-0 h-72 w-72 rounded-full bg-red-600/10 blur-3xl"></div>

  <div class="container-x relative py-16 md:py-20">
    <div class="grid gap-12 md:grid-cols-12">

      <!-- Brand -->
      <div class="md:col-span-4">
        <a href="<?= e(url('/')) ?>" class="flex items-center gap-2.5">
          <span class="grid h-9 w-9 place-items-center rounded-xl bg-red-600 font-display text-lg font-bold text-white">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="15" height="13" rx="2"/><path d="m17 9 5-3v12l-5-3"/><circle cx="9" cy="12" r="2.5"/></svg>
          </span>
          <span class="flex flex-col leading-none">
            <span class="font-display text-xl font-bold tracking-wide text-white">HATRUX</span>
            <span class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.28em] text-red-400">Creative Studio</span>
          </span>
        </a>
        <p class="mt-5 max-w-sm text-sm leading-relaxed">
          Professional photography and videography services that bring your vision to life.
          Capturing Vision. Building Brands. Creating Impact.
        </p>
        <div class="mt-6 flex items-center gap-2.5">
          <?php foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'] as $key => $label): ?>
            <a href="<?= e($social[$key]) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>"
               class="grid h-10 w-10 place-items-center rounded-full border border-white/12 transition hover:border-red-500/60 hover:bg-red-600/10 hover:text-red-400">
              <span class="sr-only"><?= e($label) ?></span>
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.4"/><circle cx="17" cy="7" r="1.1" fill="currentColor" stroke="none"/></svg>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Links -->
      <div class="md:col-span-2">
        <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-red-400">Explore</h3>
        <ul class="mt-5 space-y-3 text-sm">
          <?php foreach (['/services' => 'Services', '/gallery' => 'Gallery', '/packages' => 'Packages', '/about' => 'About Us', '/book' => 'Book Now'] as $href => $label): ?>
            <li><a href="<?= e(url($href)) ?>" class="transition hover:text-red-300"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Services -->
      <div class="md:col-span-3">
        <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-red-400">Services</h3>
        <ul class="mt-5 space-y-3 text-sm">
          <?php foreach (['Portrait & Lifestyle', 'Event Photography', 'Product & Brand', 'Event Videography', 'Social Media Reels', 'Creative Storytelling'] as $label): ?>
            <li><a href="<?= e(url('/services')) ?>" class="transition hover:text-red-300"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Contact + newsletter -->
      <div class="md:col-span-3">
        <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-red-400">Get In Touch</h3>
        <ul class="mt-5 space-y-3 text-sm">
          <li><a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'])) ?>" class="transition hover:text-red-300"><?= e($contact['phone']) ?></a></li>
          <li><a href="mailto:<?= e($contact['email']) ?>" class="transition hover:text-red-300"><?= e($contact['email']) ?></a></li>
          <li><?= e($contact['address']) ?></li>
          <li class="text-white/50"><?= e($contact['hours']) ?></li>
        </ul>

        <form method="post" action="<?= e(url('/newsletter')) ?>" class="mt-6" data-newsletter>
          <?= csrf_field() ?>
          <label class="sr-only" for="footer-email">Email address</label>
          <div class="flex items-center gap-2 rounded-full border border-white/15 bg-white/5 p-1.5 transition focus-within:border-red-500/50">
            <input id="footer-email" type="email" name="email" required placeholder="Your email"
                   class="w-full bg-transparent px-3 text-sm text-white placeholder-white/40 focus:outline-none">
            <button type="submit" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-red-600 text-white transition hover:bg-red-700" aria-label="Subscribe">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
            </button>
          </div>
          <p class="mt-2 hidden text-xs" data-newsletter-msg></p>
        </form>
      </div>
    </div>

    <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-7 text-xs md:flex-row">
      <p>&copy; <?= $year ?> Hatrux Creative Studio. All rights reserved.</p>
      <p class="text-white/40">Capturing Vision · Building Brands · Creating Impact</p>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp -->
<a href="https://wa.me/<?= e($contact['whatsapp']) ?>" target="_blank" rel="noopener"
   class="group fixed bottom-5 right-5 z-40 grid h-14 w-14 place-items-center rounded-full bg-[#25D366] text-white shadow-2xl transition-transform duration-300 hover:scale-110 sm:bottom-7 sm:right-7"
   aria-label="Chat on WhatsApp">
  <span class="absolute inset-0 rounded-full bg-[#25D366] animate-pulse-ring"></span>
  <svg class="relative h-7 w-7" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2A9.9 9.9 0 0 0 2.1 11.9a9.8 9.8 0 0 0 1.35 4.96L2 22l5.28-1.38a9.9 9.9 0 0 0 4.76 1.21h.01A9.9 9.9 0 0 0 22 11.92 9.9 9.9 0 0 0 12.04 2Zm5.8 14.06c-.25.69-1.44 1.32-1.99 1.4-.5.08-1.14.12-1.84-.11a16.6 16.6 0 0 1-1.66-.62c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.58-.36.78-.36h.56c.18 0 .42-.07.66.5.25.6.84 2.06.91 2.21.08.15.13.32.03.52-.1.19-.15.32-.3.49l-.44.52c-.15.15-.3.31-.13.6.17.3.75 1.24 1.61 2.02 1.1 1 2.03 1.3 2.32 1.45.29.15.46.12.63-.07.17-.19.73-.85.92-1.14.19-.29.39-.24.65-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.35.07.12.07.72-.18 1.4Z"/></svg>
</a>
