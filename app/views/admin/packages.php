<?php
/**
 * Admin — packages.
 *
 * @var array $packages
 */
$packages = $packages ?? [];
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
  <div>
    <h2 class="font-display text-2xl font-semibold text-plum-950">Packages</h2>
    <p class="mt-1 text-sm text-plum-900/55">What clients see on the pricing page.</p>
  </div>
  <a href="<?= e(url('/packages')) ?>" target="_blank" class="btn btn-outline-plum !py-2.5 text-sm">View pricing page</a>
</div>

<?php if ($packages === []): ?>
  <div class="card mt-8 px-6 py-16 text-center">
    <p class="font-display text-2xl font-semibold text-plum-950">No packages found</p>
    <p class="mx-auto mt-2 max-w-sm text-sm text-plum-900/55">
      Packages are stored in the <span class="font-semibold">packages</span> table. Run the database seed to load them.
    </p>
  </div>
<?php else: ?>
  <div class="mt-8 grid gap-5 lg:grid-cols-2 xl:grid-cols-3">
    <?php foreach ($packages as $package):
        $featured = !empty($package['is_featured']);
        $features = is_array($package['features'])
            ? $package['features']
            : (json_decode((string) $package['features'], true) ?: []);
    ?>
      <article class="card flex flex-col p-6">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gold-600"><?= e($package['subtitle']) ?></p>
            <h3 class="mt-1.5 font-display text-2xl font-semibold text-plum-950"><?= e($package['name']) ?></h3>
          </div>
          <?php if ($featured): ?>
            <span class="rounded-full bg-gold-100 px-3 py-1 text-[11px] font-semibold text-gold-800">Featured</span>
          <?php endif; ?>
        </div>

        <div class="mt-4 flex items-end gap-2">
          <span class="font-display text-3xl font-semibold text-plum-900"><?= e($package['price']) ?></span>
          <span class="pb-1.5 text-xs text-plum-900/45"><?= e($package['price_note']) ?></span>
        </div>
        <p class="mt-1 text-sm text-plum-900/55"><?= e($package['duration']) ?></p>

        <div class="divider-gold my-5"></div>

        <ul class="flex-1 space-y-2.5">
          <?php foreach ($features as $feature): ?>
            <li class="flex items-start gap-2.5 text-sm text-plum-900/75">
              <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
              <span><?= e($feature) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>

        <p class="mt-6 text-[11px] uppercase tracking-[0.14em] text-plum-900/35">#<?= e((string) ($package['id'] ?? '—')) ?> · <?= e((string) ($package['slug'] ?? '')) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
