<?php
/**
 * Admin sign-in.
 */
?>
<div class="text-center">
  <span class="eyebrow eyebrow-light eyebrow-center justify-center">Studio Access</span>
  <h1 class="mt-4 font-display text-3xl font-semibold text-white md:text-4xl">Welcome back</h1>
  <p class="mt-3 text-sm text-white/55">Sign in to manage bookings, messages and packages.</p>
</div>

<?php if ($failure = flash('error')): ?>
  <div class="mt-7 flex items-start gap-3 rounded-2xl border border-red-300/40 bg-red-500/10 px-4 py-3.5 text-sm text-red-200">
    <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16.5v.01"/><circle cx="12" cy="12" r="9"/></svg>
    <span><?= e($failure) ?></span>
  </div>
<?php endif; ?>

<form method="post" action="<?= e(url('/admin/login')) ?>" class="mt-7 space-y-5">
  <?= csrf_field() ?>

  <div>
    <label class="label !text-white/60" for="email">Email</label>
    <input class="field !border-white/15 !bg-white/10 !text-white !placeholder-white/35" id="email" name="email" type="email" required autocomplete="username" value="<?= e(old('email')) ?>" placeholder="admin@hatimuh.co.tz">
  </div>

  <div>
    <label class="label !text-white/60" for="password">Password</label>
    <input class="field !border-white/15 !bg-white/10 !text-white !placeholder-white/35" id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••">
  </div>

  <button type="submit" class="btn btn-gold w-full">
    Sign In
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
  </button>
</form>
