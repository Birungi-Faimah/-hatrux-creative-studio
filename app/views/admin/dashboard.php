<?php
/**
 * Admin dashboard.
 *
 * @var array $bookings
 * @var array $messages
 * @var array $counts
 */
$bookings = $bookings ?? [];
$messages = $messages ?? [];
$counts   = $counts ?? [];

$statusStyles = [
    'new'       => ['bg-gold-100 text-gold-800', 'New'],
    'contacted' => ['bg-plum-100 text-plum-800', 'Contacted'],
    'confirmed' => ['bg-emerald-100 text-emerald-800', 'Confirmed'],
    'completed' => ['bg-slate-200 text-slate-700', 'Completed'],
    'cancelled' => ['bg-red-100 text-red-700', 'Cancelled'],
];

$cards = [
    ['label' => 'Total bookings', 'value' => $counts['bookings'] ?? 0,    'href' => '/admin/bookings', 'icon' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 11h18"/>'],
    ['label' => 'Messages',        'value' => $counts['messages'] ?? 0,    'href' => '/admin/messages', 'icon' => '<path d="M4 5h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H8l-4 4V7a2 2 0 0 1 2-2Z"/>'],
    ['label' => 'Services',        'value' => $counts['services'] ?? 0,    'href' => '/services',       'icon' => '<path d="M12 3v3M12 18v3M3 12h3M18 12h3"/><circle cx="12" cy="12" r="5"/>'],
    ['label' => 'Packages',        'value' => $counts['packages'] ?? 0,    'href' => '/admin/packages', 'icon' => '<path d="m12 3 2.6 5.6 6.1.8-4.5 4.2 1.2 6L12 16.8 6.6 19.6l1.2-6L3.3 9.4l6.1-.8L12 3Z"/>'],
];
?>

<!-- ===================== STAT CARDS ===================== -->
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <?php foreach ($cards as $card): ?>
    <a href="<?= e(url($card['href'])) ?>" class="card card-hover group p-6">
      <div class="flex items-start justify-between gap-4">
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-plum-900/40"><?= e($card['label']) ?></p>
          <p class="mt-3 font-display text-4xl font-semibold text-plum-950"><?= e((string) $card['value']) ?></p>
        </div>
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-plum-950 text-gold-300 transition group-hover:bg-plum-900">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><?= $card['icon'] ?></svg>
        </span>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<!-- ===================== RECENT ===================== -->
<div class="mt-8 grid gap-6 xl:grid-cols-[1.4fr_1fr]">

  <!-- Recent bookings -->
  <section class="card overflow-hidden">
    <div class="flex items-center justify-between gap-4 border-b border-plum-900/10 px-6 py-5">
      <h2 class="font-display text-xl font-semibold text-plum-950">Recent bookings</h2>
      <a href="<?= e(url('/admin/bookings')) ?>" class="text-xs font-semibold text-gold-600 transition hover:text-gold-500">View all →</a>
    </div>

    <?php if ($bookings === []): ?>
      <p class="px-6 py-10 text-center text-sm text-plum-900/45">No bookings yet. They will appear here the moment a request arrives.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead>
            <tr class="border-b border-plum-900/10 text-[11px] uppercase tracking-[0.14em] text-plum-900/40">
              <th class="px-6 py-3 font-semibold">Client</th>
              <th class="px-6 py-3 font-semibold">Event</th>
              <th class="px-6 py-3 font-semibold">Date</th>
              <th class="px-6 py-3 font-semibold">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $booking):
                $status = (string) ($booking['status'] ?? 'new');
                [$badge, $label] = $statusStyles[$status] ?? ['bg-plum-100 text-plum-800', ucfirst($status)];
            ?>
              <tr class="border-b border-plum-900/5 transition last:border-0 hover:bg-cream/50">
                <td class="px-6 py-4">
                  <p class="font-semibold text-plum-950"><?= e($booking['name']) ?></p>
                  <p class="text-xs text-plum-900/50"><?= e($booking['phone']) ?></p>
                </td>
                <td class="px-6 py-4 text-plum-900/75"><?= e($booking['event_type']) ?></td>
                <td class="px-6 py-4 text-plum-900/75"><?= e($booking['event_date'] ?: '—') ?></td>
                <td class="px-6 py-4">
                  <span class="rounded-full px-3 py-1 text-[11px] font-semibold <?= e($badge) ?>"><?= e($label) ?></span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Recent messages -->
  <section class="card overflow-hidden">
    <div class="flex items-center justify-between gap-4 border-b border-plum-900/10 px-6 py-5">
      <h2 class="font-display text-xl font-semibold text-plum-950">Recent messages</h2>
      <a href="<?= e(url('/admin/messages')) ?>" class="text-xs font-semibold text-gold-600 transition hover:text-gold-500">View all →</a>
    </div>

    <?php if ($messages === []): ?>
      <p class="px-6 py-10 text-center text-sm text-plum-900/45">No messages yet.</p>
    <?php else: ?>
      <ul class="divide-y divide-plum-900/5">
        <?php foreach ($messages as $message): ?>
          <li class="px-6 py-4">
            <div class="flex items-start justify-between gap-3">
              <p class="text-sm font-semibold text-plum-950"><?= e($message['name']) ?></p>
              <?php if (empty($message['is_read'])): ?>
                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-gold-400" title="Unread"></span>
              <?php endif; ?>
            </div>
            <p class="mt-1 text-xs text-plum-900/50"><?= e($message['subject'] ?: 'No subject') ?></p>
            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-plum-900/70"><?= e($message['body']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
