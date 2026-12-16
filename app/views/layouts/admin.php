<?php
/**
 * Admin layout.
 *
 * @var string $content
 * @var string|null $title
 * @var bool $authPage
 */
$title    = $title ?? 'Admin';
$authPage = $authPage ?? false;

$navItems = [
    ['href' => '/admin',          'label' => 'Dashboard', 'icon' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>'],
    ['href' => '/admin/bookings', 'label' => 'Bookings',  'icon' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 11h18"/>'],
    ['href' => '/admin/messages', 'label' => 'Messages',  'icon' => '<path d="M4 5h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H8l-4 4V7a2 2 0 0 1 2-2Z"/>'],
    ['href' => '/admin/packages', 'label' => 'Packages',  'icon' => '<path d="m12 3 2.6 5.6 6.1.8-4.5 4.2 1.2 6L12 16.8 6.6 19.6l1.2-6L3.3 9.4l6.1-.8L12 3Z"/>'],
];

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isActive = static function (string $href) use ($currentPath): bool {
    return $href === '/admin' ? $currentPath === '/admin' : str_starts_with($currentPath, $href);
};
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> · <?= e(config('app.name')) ?> Admin</title>
  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="min-h-screen bg-cream/60 font-sans text-ink antialiased">

<?php if ($authPage): ?>
    <!-- ===================== LOGIN ===================== -->
    <main class="flex min-h-screen items-center justify-center bg-plum-950 px-5 py-16">
      <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-plum-700/40 blur-3xl"></div>
      <div class="pointer-events-none absolute -right-20 bottom-0 h-72 w-72 rounded-full bg-gold-600/15 blur-3xl"></div>

      <div class="relative w-full max-w-md">
        <a href="<?= e(url('/')) ?>" class="mx-auto flex w-fit items-center gap-2.5">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-gold-200 to-gold-500 font-display text-lg font-bold text-plum-950">H</span>
          <span class="font-display text-2xl font-semibold text-white">Hatimuh</span>
        </a>

        <div class="mt-8 rounded-[2rem] border border-white/10 bg-white/[0.05] p-7 backdrop-blur-xl md:p-9">
          <?= $content ?>
        </div>

        <p class="mt-6 text-center text-xs text-white/40">
          <a href="<?= e(url('/')) ?>" class="transition hover:text-gold-300">← Back to the website</a>
        </p>
      </div>
    </main>
<?php else: ?>
    <!-- ===================== APP SHELL ===================== -->
    <div class="flex min-h-screen">

      <!-- Sidebar -->
      <aside class="hidden w-64 shrink-0 flex-col bg-plum-950 text-white/80 lg:flex">
        <div class="flex h-20 items-center gap-2.5 border-b border-white/10 px-6">
          <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-gold-200 to-gold-500 font-display text-lg font-bold text-plum-950">H</span>
          <span>
            <span class="block font-display text-xl font-semibold text-white">Hatimuh</span>
            <span class="block text-[9px] font-medium uppercase tracking-[0.3em] text-gold-300/80">Studio Admin</span>
          </span>
        </div>

        <nav class="flex-1 space-y-1 p-4" aria-label="Admin">
          <?php foreach ($navItems as $item): ?>
            <a href="<?= e(url($item['href'])) ?>"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?= $isActive($item['href'])
                   ? 'bg-white/10 text-gold-300'
                   : 'text-white/65 hover:bg-white/5 hover:text-white' ?>">
              <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><?= $item['icon'] ?></svg>
              <?= e($item['label']) ?>
            </a>
          <?php endforeach; ?>
        </nav>

        <div class="space-y-1 border-t border-white/10 p-4">
          <a href="<?= e(url('/')) ?>" target="_blank" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-white/65 transition hover:bg-white/5 hover:text-white">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6"/><path d="M20 4 10 14"/><path d="M19 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/></svg>
            View website
          </a>
          <form method="post" action="<?= e(url('/admin/logout')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-white/65 transition hover:bg-white/5 hover:text-white">
              <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
              Sign out
            </button>
          </form>
        </div>
      </aside>

      <!-- Mobile header -->
      <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-plum-900/10 bg-ivory/90 px-5 backdrop-blur lg:h-20 lg:px-8">
          <div class="min-w-0">
            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-plum-900/40">Hatimuh Studio</p>
            <h1 class="truncate font-display text-2xl font-semibold text-plum-950"><?= e($title) ?></h1>
          </div>

          <div class="flex items-center gap-3">
            <a href="<?= e(url('/')) ?>" target="_blank" class="hidden rounded-full border border-plum-900/12 px-4 py-2 text-xs font-medium text-plum-900/70 transition hover:border-gold-400 hover:text-gold-600 sm:inline-flex">
              View site
            </a>
            <div class="flex items-center gap-2.5 rounded-full border border-plum-900/10 bg-white py-1.5 pl-3 pr-4">
              <span class="grid h-8 w-8 place-items-center rounded-full bg-plum-950 font-display text-sm font-semibold text-gold-300">
                <?= e(strtoupper(substr(\App\Models\AdminUser::name(), 0, 1))) ?>
              </span>
              <span class="hidden text-xs font-medium text-plum-900/70 sm:block"><?= e(\App\Models\AdminUser::name()) ?></span>
            </div>
            <form method="post" action="<?= e(url('/admin/logout')) ?>" class="sm:hidden">
              <?= csrf_field() ?>
              <button type="submit" class="rounded-full border border-plum-900/12 px-3 py-2 text-xs font-medium text-plum-900/70">Out</button>
            </form>
          </div>
        </header>

        <!-- Mobile nav -->
        <nav class="flex gap-2 overflow-x-auto border-b border-plum-900/10 bg-white px-5 py-3 lg:hidden no-scrollbar" aria-label="Admin mobile">
          <?php foreach ($navItems as $item): ?>
            <a href="<?= e(url($item['href'])) ?>"
               class="whitespace-nowrap rounded-full px-4 py-2 text-xs font-medium transition <?= $isActive($item['href'])
                   ? 'bg-plum-950 text-white'
                   : 'border border-plum-900/12 text-plum-900/70' ?>">
              <?= e($item['label']) ?>
            </a>
          <?php endforeach; ?>
        </nav>

        <main class="flex-1 px-5 py-7 lg:px-8 lg:py-10">
          <?php if ($success = flash('success')): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-gold-300/60 bg-gold-50 px-5 py-4 text-sm text-plum-800">
              <svg class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
              <span><?= e($success) ?></span>
            </div>
          <?php endif; ?>

          <?php if ($failure = flash('error')): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-300/60 bg-red-50 px-5 py-4 text-sm text-red-800">
              <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.01"/><circle cx="12" cy="12" r="9"/></svg>
              <span><?= e($failure) ?></span>
            </div>
          <?php endif; ?>

          <?= $content ?>
        </main>
      </div>
    </div>
<?php endif; ?>

</body>
</html>
