<?php
/**
 * Admin — booking requests.
 *
 * @var array $bookings
 */
$bookings = $bookings ?? [];
$statuses = ['new', 'contacted', 'confirmed', 'completed', 'cancelled'];
$statusStyles = [
    'new'       => ['bg-gold-100 text-gold-800', 'New'],
    'contacted' => ['bg-plum-100 text-plum-800', 'Contacted'],
    'confirmed' => ['bg-emerald-100 text-emerald-800', 'Confirmed'],
    'completed' => ['bg-slate-200 text-slate-700', 'Completed'],
    'cancelled' => ['bg-red-100 text-red-700', 'Cancelled'],
];
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
  <div>
    <h2 class="font-display text-2xl font-semibold text-plum-950">All booking requests</h2>
    <p class="mt-1 text-sm text-plum-900/55"><?= e((string) count($bookings)) ?> request<?= count($bookings) === 1 ? '' : 's' ?> on record.</p>
  </div>
  <a href="<?= e(url('/')) ?>" target="_blank" class="btn btn-outline-plum !py-2.5 text-sm">Open website</a>
</div>

<?php if ($bookings === []): ?>
  <div class="card mt-8 px-6 py-16 text-center">
    <p class="font-display text-2xl font-semibold text-plum-950">Nothing here yet</p>
    <p class="mx-auto mt-2 max-w-sm text-sm text-plum-900/55">
      When a client submits the booking form, their request lands on this page.
    </p>
  </div>
<?php else: ?>
  <div class="mt-8 space-y-4">
    <?php foreach ($bookings as $booking):
        $status = (string) ($booking['status'] ?? 'new');
        [$badge, $label] = $statusStyles[$status] ?? ['bg-plum-100 text-plum-800', ucfirst($status)];
    ?>
      <article class="card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-plum-900/8 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3">
              <h3 class="font-display text-xl font-semibold text-plum-950"><?= e($booking['name']) ?></h3>
              <span class="rounded-full px-3 py-1 text-[11px] font-semibold <?= e($badge) ?>"><?= e($label) ?></span>
            </div>
            <p class="mt-1.5 text-sm text-plum-900/60">
              <?= e($booking['event_type']) ?>
              <?php if (!empty($booking['event_date'])): ?>
                · <?= e(date('d M Y', strtotime((string) $booking['event_date']))) ?>
              <?php endif; ?>
              <?php if (!empty($booking['location'])): ?>
                · <?= e($booking['location']) ?>
              <?php endif; ?>
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 text-sm">
            <a href="mailto:<?= e($booking['email']) ?>" class="rounded-full border border-plum-900/12 px-3.5 py-2 text-xs font-medium text-plum-900/70 transition hover:border-gold-400 hover:text-gold-600">
              <?= e($booking['email']) ?>
            </a>
            <a href="tel:<?= e(preg_replace('/\s+/', '', (string) $booking['phone'])) ?>" class="rounded-full border border-plum-900/12 px-3.5 py-2 text-xs font-medium text-plum-900/70 transition hover:border-gold-400 hover:text-gold-600">
              <?= e($booking['phone']) ?>
            </a>
            <a href="https://wa.me/<?= e(preg_replace('/\s+/', '', (string) $booking['phone'])) ?>" target="_blank" rel="noopener"
               class="rounded-full bg-[#25D366]/12 px-3.5 py-2 text-xs font-semibold text-[#128C4B] transition hover:bg-[#25D366]/20">
              WhatsApp
            </a>
          </div>
        </div>

        <div class="grid gap-6 px-6 py-5 lg:grid-cols-[1.4fr_1fr]">
          <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-plum-900/40">Message</p>
            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-plum-900/75"><?= e($booking['message'] ?: '—') ?></p>
            <p class="mt-4 text-xs text-plum-900/40">Received <?= e(date('d M Y · H:i', strtotime((string) $booking['created_at']))) ?></p>
          </div>

          <form method="post" action="<?= e(url('/admin/bookings/' . (int) $booking['id'] . '/status')) ?>" class="lg:justify-self-end">
            <?= csrf_field() ?>
            <label class="label" for="status-<?= (int) $booking['id'] ?>">Update status</label>
            <div class="flex items-center gap-2">
              <select class="field !py-2.5 text-sm" id="status-<?= (int) $booking['id'] ?>" name="status">
                <?php foreach ($statuses as $option): ?>
                  <option value="<?= e($option) ?>" <?= $option === $status ? 'selected' : '' ?>><?= e(ucfirst($option)) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-plum !px-5 !py-2.5 text-sm">Save</button>
            </div>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
