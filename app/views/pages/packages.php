<?php
/**
 * Packages & pricing page.
 * @var array $packages
 * @var array $faqs
 */
$packages = $packages ?? [];
$faqs     = $faqs     ?? [];
?>

<!-- ===================== HERO ===================== -->
<section class="relative overflow-hidden bg-navy-950 pt-36 pb-24 text-white">
  <div class="pointer-events-none absolute -left-40 top-0 h-[36rem] w-[36rem] rounded-full bg-red-600/10 blur-3xl"></div>
  <div class="pointer-events-none absolute right-0 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Packages & Pricing</span>
    <h1 class="mt-5 font-display text-4xl font-bold text-white md:text-6xl">
      Simple, Honest <span class="text-gold-gradient">Pricing</span>
    </h1>
    <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/65">
      Professional photography and videography packages with transparent pricing in USD, KWD and UGX.
      No hidden extras — what you see is what you pay.
    </p>
    <!-- Currency badges -->
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
      <?php foreach ([['$','USD','Dollars'],['KD','KWD','Kuwaiti Dinar'],['Shs','UGX','Ugandan Shillings']] as [$sym,$code,$name]): ?>
        <span class="flex items-center gap-2 rounded-full border border-white/15 bg-white/8 px-4 py-2 text-sm font-semibold text-white/80">
          <span class="grid h-6 w-6 place-items-center rounded-full bg-red-600 text-xs font-bold text-white"><?= e($sym) ?></span>
          <?= e($code) ?> · <?= e($name) ?>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== PHOTOGRAPHY SERVICES ===================== -->
<section class="section">
  <div class="container-x">
    <div class="reveal mb-12 flex items-center gap-4">
      <span class="grid h-12 w-12 place-items-center rounded-xl bg-red-600 text-white shrink-0">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.4"/><path d="M8 6l1.6-2.4h4.8L16 6" stroke-linecap="round"/></svg>
      </span>
      <div>
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-red-600">Photography Services</p>
        <h2 class="font-display text-3xl font-bold text-navy-950">Photography Packages</h2>
      </div>
    </div>

    <!-- Portrait & Lifestyle -->
    <div class="reveal mb-10">
      <div class="mb-4 flex items-center gap-3">
        <svg class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <h3 class="font-display text-xl font-bold text-navy-950">Portrait &amp; Lifestyle Shoots</h3>
        <span class="text-sm text-navy-900/50">— For individuals, couples, or small groups · studio or outdoor</span>
      </div>
      <div class="overflow-hidden rounded-2xl border border-navy-900/10 bg-white shadow-soft">
        <!-- Table header -->
        <div class="grid grid-cols-4 bg-navy-950 px-6 py-3 text-xs font-bold uppercase tracking-[0.16em] text-white">
          <div class="col-span-1">Package</div>
          <div class="text-center">USD ($)</div>
          <div class="text-center text-red-400">KWD (د.ك)</div>
          <div class="text-center">UGX (Shs)</div>
        </div>
        <?php foreach ([
          ['Basic Package',    '1 hour, 10 edited photos',                    '$40',      '12 KWD',  '151,000 UGX'],
          ['Standard Package', '2 hours, 20 edited photos + 1 reel',          '$80',      '25 KWD',  '302,000 UGX'],
          ['Premium Package',  '3 hours, 30 edited photos + 2 reels + video', '$160',     '49 KWD',  '604,000 UGX'],
        ] as $i => [$name, $desc, $usd, $kwd, $ugx]): ?>
          <div class="grid grid-cols-4 items-center border-t border-navy-900/08 px-6 py-4 transition hover:bg-cream/60 <?= $i === 1 ? 'bg-red-50/50' : '' ?>">
            <div>
              <p class="font-semibold text-navy-950 <?= $i === 1 ? 'text-red-700' : '' ?>"><?= e($name) ?><?= $i === 1 ? ' <span class="ml-2 rounded-full bg-red-600 px-2 py-0.5 text-[10px] font-bold text-white">Popular</span>' : '' ?></p>
              <p class="text-xs text-navy-900/50"><?= e($desc) ?></p>
            </div>
            <div class="text-center font-bold text-navy-950"><?= e($usd) ?></div>
            <div class="text-center font-bold text-red-600"><?= e($kwd) ?></div>
            <div class="text-center font-semibold text-navy-900/70"><?= e($ugx) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Event Photography -->
    <div class="reveal mb-10">
      <div class="mb-4 flex items-center gap-3">
        <svg class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        <h3 class="font-display text-xl font-bold text-navy-950">Event Photography</h3>
        <span class="text-sm text-navy-900/50">— Weddings, birthdays, parties, ceremonies</span>
      </div>
      <div class="overflow-hidden rounded-2xl border border-navy-900/10 bg-white shadow-soft">
        <div class="grid grid-cols-4 bg-navy-950 px-6 py-3 text-xs font-bold uppercase tracking-[0.16em] text-white">
          <div class="col-span-1">Service</div>
          <div class="text-center">USD ($)</div>
          <div class="text-center text-red-400">KWD (د.ك)</div>
          <div class="text-center">UGX (Shs)</div>
        </div>
        <?php foreach ([
          ['Half Day Coverage', 'Up to 4 hours',  '$160',      '49 KWD',  '604,000 UGX',   false],
          ['Full Day Coverage', 'Up to 8 hours',  '$320',      '99 KWD',  '1,208,000 UGX', true],
          ['Add-on: Photo Album', '',              '$80',       '25 KWD',  '302,000 UGX',   false],
          ['Add-on: Instant Edits', '',            '$40',       '12 KWD',  '151,000 UGX',   false],
        ] as $i => [$name, $desc, $usd, $kwd, $ugx, $featured]): ?>
          <div class="grid grid-cols-4 items-center border-t border-navy-900/08 px-6 py-4 transition hover:bg-cream/60 <?= $featured ? 'bg-red-50/50' : '' ?>">
            <div>
              <p class="font-semibold text-navy-950 <?= $featured ? 'text-red-700' : '' ?>"><?= e($name) ?></p>
              <?php if ($desc): ?><p class="text-xs text-navy-900/50"><?= e($desc) ?></p><?php endif; ?>
            </div>
            <div class="text-center font-bold text-navy-950"><?= e($usd) ?></div>
            <div class="text-center font-bold text-red-600"><?= e($kwd) ?></div>
            <div class="text-center font-semibold text-navy-900/70"><?= e($ugx) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Product & Brand -->
    <div class="reveal">
      <div class="mb-4 flex items-center gap-3">
        <svg class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <h3 class="font-display text-xl font-bold text-navy-950">Product &amp; Brand Photography</h3>
        <span class="text-sm text-navy-900/50">— For businesses, online stores, content creators</span>
      </div>
      <div class="overflow-hidden rounded-2xl border border-navy-900/10 bg-white shadow-soft">
        <div class="grid grid-cols-4 bg-navy-950 px-6 py-3 text-xs font-bold uppercase tracking-[0.16em] text-white">
          <div class="col-span-1">Service</div>
          <div class="text-center">USD ($)</div>
          <div class="text-center text-red-400">KWD (د.ك)</div>
          <div class="text-center">UGX (Shs)</div>
        </div>
        <?php foreach ([
          ['Mini Brand Shoot',          '5 products, 15 photos',  '$80',       '25 KWD',  '302,000 UGX',   false],
          ['Standard Brand Shoot',      '10 products, 30 photos', '$160',      '49 KWD',  '604,000 UGX',   true],
          ['On-location Creative Shoot','Starts from',            'From $320', '99 KWD',  '1,208,000 UGX', false],
        ] as $i => [$name, $desc, $usd, $kwd, $ugx, $featured]): ?>
          <div class="grid grid-cols-4 items-center border-t border-navy-900/08 px-6 py-4 transition hover:bg-cream/60 <?= $featured ? 'bg-red-50/50' : '' ?>">
            <div>
              <p class="font-semibold text-navy-950 <?= $featured ? 'text-red-700' : '' ?>"><?= e($name) ?></p>
              <p class="text-xs text-navy-900/50"><?= e($desc) ?></p>
            </div>
            <div class="text-center font-bold text-navy-950"><?= e($usd) ?></div>
            <div class="text-center font-bold text-red-600"><?= e($kwd) ?></div>
            <div class="text-center font-semibold text-navy-900/70"><?= e($ugx) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ===================== VIDEOGRAPHY SERVICES ===================== -->
<section class="section bg-cream/60">
  <div class="container-x">
    <div class="reveal mb-12 flex items-center gap-4">
      <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy-950 text-white shrink-0">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="15" height="13" rx="2"/><path d="m17 9 5-3v12l-5-3"/></svg>
      </span>
      <div>
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-red-600">Videography Services</p>
        <h2 class="font-display text-3xl font-bold text-navy-950">Videography Packages</h2>
      </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
      <!-- Event Videography -->
      <div class="reveal">
        <div class="mb-4 flex items-center gap-3">
          <svg class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="15" height="13" rx="2"/><path d="m17 9 5-3v12l-5-3"/></svg>
          <h3 class="font-display text-xl font-bold text-navy-950">Event Videography</h3>
        </div>
        <p class="mb-4 text-sm text-navy-900/55">Weddings, birthdays, ceremonies · Includes highlight video + full event coverage</p>
        <div class="overflow-hidden rounded-2xl border border-navy-900/10 bg-white shadow-soft">
          <div class="grid grid-cols-4 bg-navy-950 px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] text-white">
            <div>Service</div>
            <div class="text-center">USD</div>
            <div class="text-center text-red-400">KWD</div>
            <div class="text-center">UGX</div>
          </div>
          <?php foreach ([
            ['Half Day (4hrs)', '$350',  '108 KWD', '1,321,000 UGX', false],
            ['Full Day (8hrs)', '$700',  '216 KWD', '2,542,000 UGX', true],
          ] as [$name, $usd, $kwd, $ugx, $featured]): ?>
            <div class="grid grid-cols-4 items-center border-t border-navy-900/08 px-5 py-4 transition hover:bg-cream/60 <?= $featured ? 'bg-red-50/50' : '' ?>">
              <p class="font-semibold text-navy-950 <?= $featured ? 'text-red-700' : '' ?>"><?= e($name) ?></p>
              <div class="text-center font-bold text-navy-950"><?= e($usd) ?></div>
              <div class="text-center font-bold text-red-600"><?= e($kwd) ?></div>
              <div class="text-center text-sm font-semibold text-navy-900/70"><?= e($ugx) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Social Media Reels -->
      <div class="reveal">
        <div class="mb-4 flex items-center gap-3">
          <svg class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="m10 8 6 4-6 4V8z"/></svg>
          <h3 class="font-display text-xl font-bold text-navy-950">Social Media Reels &amp; Short Form</h3>
        </div>
        <p class="mb-4 text-sm text-navy-900/55">Instagram Reels, TikTok, YouTube Shorts</p>
        <div class="overflow-hidden rounded-2xl border border-navy-900/10 bg-white shadow-soft">
          <div class="grid grid-cols-4 bg-navy-950 px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] text-white">
            <div>Service</div>
            <div class="text-center">USD</div>
            <div class="text-center text-red-400">KWD</div>
            <div class="text-center">UGX</div>
          </div>
          <?php foreach ([
            ['1 Reel',          '$80',   '25 KWD',  '302,000 UGX',   false],
            ['3 Reels Package', '$200',  '62 KWD',  '755,000 UGX',   true],
            ['Monthly Bundle',  '$500',  '154 KWD', '1,887,000 UGX', false],
          ] as [$name, $usd, $kwd, $ugx, $featured]): ?>
            <div class="grid grid-cols-4 items-center border-t border-navy-900/08 px-5 py-4 transition hover:bg-cream/60 <?= $featured ? 'bg-red-50/50' : '' ?>">
              <div>
                <p class="font-semibold text-navy-950 <?= $featured ? 'text-red-700' : '' ?>"><?= e($name) ?></p>
                <?php if ($name === 'Monthly Bundle'): ?>
                  <p class="text-xs text-navy-900/50">9 reels + 20 branded photos</p>
                <?php endif; ?>
              </div>
              <div class="text-center font-bold text-navy-950"><?= e($usd) ?></div>
              <div class="text-center font-bold text-red-600"><?= e($kwd) ?></div>
              <div class="text-center text-sm font-semibold text-navy-900/70"><?= e($ugx) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== WHY CHOOSE US ===================== -->
<section class="section">
  <div class="container-x">
    <div class="reveal mx-auto max-w-2xl text-center mb-12">
      <span class="eyebrow eyebrow-center justify-center">Always Included</span>
      <h2 class="mt-4 font-display text-4xl font-bold text-navy-950">
        What You Always <span class="text-red-600">Get</span>
      </h2>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ([
        ['Professional Quality', 'High-end equipment and creative excellence on every shoot.',         '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>'],
        ['On Time Delivery',     'We respect your time and always deliver on schedule.',               '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>'],
        ['Customer Focused',     'Tailored solutions designed around your vision and goals.',          '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['100% Satisfaction',    'Your satisfaction is our priority — guaranteed on every project.',   '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
      ] as $i => [$title, $desc, $icon]): ?>
        <article class="card card-hover reveal group p-7 text-center" style="transition-delay: <?= $i * 90 ?>ms">
          <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-red-600 text-white shadow-glow transition group-hover:scale-110">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg>
          </span>
          <h3 class="mt-5 font-display text-lg font-bold text-navy-950"><?= e($title) ?></h3>
          <p class="mt-2 text-sm leading-relaxed text-navy-900/65"><?= e($desc) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Note -->
    <div class="reveal mt-8 rounded-2xl border border-red-200 bg-red-50 p-5">
      <p class="text-sm text-red-800">
        <strong>Note:</strong> Prices may vary depending on location, project requirements, transport, equipment and editing complexity.
        <a href="<?= e(url('/contact')) ?>" class="ml-2 font-bold underline underline-offset-4 hover:text-red-600">Request a custom quote →</a>
      </p>
    </div>
  </div>
</section>

<!-- ===================== FAQ ===================== -->
<section class="section bg-cream/60">
  <div class="container-x grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">
    <div class="reveal lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow">FAQ</span>
      <h2 class="mt-4 font-display text-4xl font-bold text-navy-950 md:text-5xl">
        Questions, <span class="text-red-600">Answered</span>
      </h2>
      <p class="mt-4 text-base leading-relaxed text-navy-900/65">
        Still unsure? Message us and a real person will reply — usually within a few hours.
      </p>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-navy mt-7">Ask Us Directly</a>
    </div>

    <div class="reveal divide-y divide-navy-900/10 border-y border-navy-900/10">
      <?php foreach ($faqs as $faq): ?>
        <details class="group py-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-left font-display text-xl font-bold text-navy-950 transition hover:text-red-600 [&::-webkit-details-marker]:hidden">
            <span><?= e($faq['question']) ?></span>
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-navy-900/15 transition group-open:rotate-45 group-open:border-red-500 group-open:bg-red-600 group-open:text-white">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </summary>
          <div class="mt-3 pr-10 text-sm leading-[1.85] text-navy-900/70"><?= e($faq['answer']) ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="relative overflow-hidden bg-navy-950 py-24 text-white">
  <div class="pointer-events-none absolute -right-32 top-0 h-80 w-80 rounded-full bg-red-600/15 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 bottom-0 h-80 w-80 rounded-full bg-navy-700/40 blur-3xl"></div>
  <div class="container-x relative text-center">
    <span class="eyebrow eyebrow-center eyebrow-light justify-center">Get Started</span>
    <h2 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold md:text-5xl">
      Ready to Book Your <span class="text-gold-gradient">Session?</span>
    </h2>
    <p class="mx-auto mt-5 max-w-xl text-white/65">
      Send us your details and we will reply within 24 hours with availability and a tailored quote.
    </p>
    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/book')) ?>" class="btn btn-red">Book Now</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Talk to Us</a>
    </div>
  </div>
</section>
