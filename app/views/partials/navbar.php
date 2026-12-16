<?php
/**
 * @var array $contact
 * @var array $social
 * @var string|null $currentPath
 */
$currentPath = $currentPath ?? (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$links = [
    '/'         => 'Home',
    '/services' => 'Services',
    '/gallery'  => 'Gallery',
    '/packages' => 'Packages',
    '/about'    => 'About',
    '/contact'  => 'Contact',
];
?>
<header id="site-header"
        class="fixed inset-x-0 top-0 z-50 transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]"
        data-nav>
  <div class="absolute inset-0 -z-10 bg-plum-950/85 backdrop-blur-xl opacity-0 transition-opacity duration-500" data-nav-bg></div>
  <div class="container-x">
    <div class="flex h-[72px] items-center justify-between gap-4 md:h-20">

      <!-- Brand -->
      <a href="<?= e(url('/')) ?>" class="group flex items-center gap-2.5 shrink-0" aria-label="<?= e(config('app.name')) ?> home">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-gold-200 to-gold-500 font-display text-lg font-bold text-plum-950 shadow-glow transition-transform duration-500 group-hover:rotate-[-8deg]">H</span>
        <span class="flex flex-col leading-none">
          <span class="font-display text-2xl font-semibold tracking-wide text-white">Hatimuh</span>
          <span class="mt-0.5 text-[9px] font-medium uppercase tracking-[0.3em] text-gold-300/80">Photography</span>
        </span>
      </a>

      <!-- Desktop nav -->
      <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
        <?php foreach ($links as $href => $label): ?>
          <?php $isActive = $href === '/' ? $currentPath === '/' : str_starts_with($currentPath, $href); ?>
          <a href="<?= e(url($href)) ?>"
             class="relative rounded-full px-4 py-2 text-sm font-medium transition-colors duration-300 <?= $isActive ? 'text-gold-300' : 'text-white/80 hover:text-white' ?>">
            <?= e($label) ?>
            <?php if ($isActive): ?>
              <span class="absolute inset-x-4 -bottom-0.5 h-px bg-gold-400"></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <!-- Actions -->
      <div class="flex items-center gap-2.5">
        <a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'])) ?>"
           class="hidden items-center gap-2 rounded-full border border-white/20 px-4 py-2 text-sm font-medium text-white/90 transition hover:border-gold-300 hover:text-gold-200 xl:inline-flex">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
          <?= e($contact['phone']) ?>
        </a>

        <a href="<?= e(url('/book')) ?>" class="btn btn-gold !px-5 !py-3 text-sm">
          Book Now
        </a>

        <button type="button" data-menu-toggle
                class="grid h-10 w-10 place-items-center rounded-xl border border-white/20 text-white transition hover:border-gold-300 lg:hidden"
                aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
          <svg class="h-5 w-5" data-icon="open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
          <svg class="hidden h-5 w-5" data-icon="close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile drawer -->
  <div id="mobile-menu"
       class="pointer-events-none fixed inset-0 z-40 lg:hidden"
       aria-hidden="true">
    <div class="absolute inset-0 bg-plum-950/70 backdrop-blur-sm transition-opacity duration-300" data-menu-overlay></div>
    <div class="absolute inset-x-0 top-0 rounded-b-4xl bg-plum-950/98 px-5 pb-8 pt-24 shadow-2xl ring-1 ring-white/10 transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] -translate-y-full"
         data-menu-panel>
      <nav class="flex flex-col" aria-label="Mobile">
        <?php foreach ($links as $href => $label): ?>
          <a href="<?= e(url($href)) ?>"
             class="flex items-center justify-between border-b border-white/10 py-4 font-display text-2xl font-medium text-white/90 transition hover:text-gold-300">
            <?= e($label) ?>
            <svg class="h-4 w-4 text-gold-400/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 6l6 6-6 6"/></svg>
          </a>
        <?php endforeach; ?>
      </nav>
      <a href="<?= e(url('/book')) ?>" class="btn btn-gold mt-7 w-full">Book Your Event</a>
      <a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'])) ?>" class="mt-3 flex items-center justify-center gap-2 py-2 text-sm text-white/70">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
        <?= e($contact['phone']) ?>
      </a>
      <div class="mt-6 flex items-center justify-center gap-4">
        <?php foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'] as $key => $label): ?>
          <a href="<?= e($social[$key]) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>"
             class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white/70 transition hover:border-gold-300 hover:text-gold-300">
            <span class="sr-only"><?= e($label) ?></span>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6" fill="none"/><circle cx="12" cy="12" r="3.4"/></svg>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</header>
