<?php
/**
 * 404 page.
 */
?>
<section class="relative flex min-h-[80svh] items-center overflow-hidden bg-plum-950 text-white">
  <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-plum-700/40 blur-3xl"></div>
  <div class="pointer-events-none absolute -right-20 bottom-0 h-72 w-72 rounded-full bg-gold-600/15 blur-3xl"></div>

  <div class="container-x relative py-24 text-center">
    <p class="font-display text-7xl font-semibold text-gold-gradient md:text-9xl">404</p>
    <h1 class="mt-6 font-display text-4xl font-semibold md:text-5xl">
      This frame is <span class="italic text-gold-gradient">missing</span>
    </h1>
    <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-white/70">
      The page you were looking for has moved, or it never existed. Let us point you back to
      something worth photographing.
    </p>

    <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="<?= e(url('/')) ?>" class="btn btn-gold">Back to Home</a>
      <a href="<?= e(url('/gallery')) ?>" class="btn btn-ghost">See Our Work</a>
      <a href="<?= e(url('/contact')) ?>" class="btn btn-ghost">Contact Us</a>
    </div>
  </div>
</section>
