<!-- ===================== MARQUEE STRIP ===================== -->
<div class="border-y border-navy-900/15 bg-navy-950 py-3.5 overflow-hidden" aria-hidden="true">
  <div class="flex min-w-max animate-marquee items-center gap-10 pr-10">
    <?php
    $words = [
        'Portrait Photography',
        'Event Photography',
        'Product & Brand',
        'Event Videography',
        'Social Media Reels',
        'Creative Storytelling',
        'Wedding Photography',
        'Birthday Parties',
        'Corporate Events',
        'Kampala · Uganda',
    ];
    for ($i = 0; $i < 2; $i++):
        foreach ($words as $w): ?>
      <span class="flex items-center gap-8 font-display text-sm font-bold uppercase tracking-[0.22em] text-white/30 md:text-base">
        <?= e($w) ?>
        <svg class="h-1.5 w-1.5 text-red-600/70 shrink-0" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
      </span>
    <?php endforeach; endfor; ?>
  </div>
</div>
