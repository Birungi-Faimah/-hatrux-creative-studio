<?php
/**
 * Admin — contact messages.
 *
 * @var array $messages
 */
$messages = $messages ?? [];
?>

<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
  <div>
    <h2 class="font-display text-2xl font-semibold text-plum-950">Inbox</h2>
    <p class="mt-1 text-sm text-plum-900/55"><?= e((string) count($messages)) ?> message<?= count($messages) === 1 ? '' : 's' ?> on record.</p>
  </div>
  <a href="<?= e(url('/')) ?>" target="_blank" class="btn btn-outline-plum !py-2.5 text-sm">Open website</a>
</div>

<?php if ($messages === []): ?>
  <div class="card mt-8 px-6 py-16 text-center">
    <p class="font-display text-2xl font-semibold text-plum-950">Inbox zero</p>
    <p class="mx-auto mt-2 max-w-sm text-sm text-plum-900/55">
      Messages sent from the contact form will appear here.
    </p>
  </div>
<?php else: ?>
  <div class="mt-8 space-y-4">
    <?php foreach ($messages as $message): ?>
      <article class="card p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3">
              <h3 class="font-display text-xl font-semibold text-plum-950"><?= e($message['name']) ?></h3>
              <?php if (empty($message['is_read'])): ?>
                <span class="rounded-full bg-gold-100 px-3 py-1 text-[11px] font-semibold text-gold-800">Unread</span>
              <?php endif; ?>
            </div>
            <p class="mt-1.5 text-sm text-plum-900/60"><?= e($message['subject'] ?: 'No subject') ?></p>
            <p class="mt-1 text-xs text-plum-900/45"><?= e(date('d M Y · H:i', strtotime((string) $message['created_at']))) ?></p>
          </div>

          <div class="flex flex-wrap items-center gap-2.5 text-sm">
            <a href="mailto:<?= e($message['email']) ?>" class="rounded-full border border-plum-900/12 px-3.5 py-2 text-xs font-medium text-plum-900/70 transition hover:border-gold-400 hover:text-gold-600">
              <?= e($message['email']) ?>
            </a>
          </div>
        </div>

        <p class="mt-5 whitespace-pre-line border-t border-plum-900/8 pt-5 text-sm leading-relaxed text-plum-900/75"><?= e($message['body']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
