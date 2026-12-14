<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact — The Marquee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f5f0e8] text-[#191716]">
<header class="border-b border-stone-900/15">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
        <a href="/" class="font-serif text-xl font-bold">The Marquee</a>
        <a href="/" class="text-xs uppercase tracking-widest hover:text-[#b43a2d]">Back to the cinema</a>
    </div>
</header>
<main class="mx-auto max-w-xl px-6 py-16">
    <p class="text-xs uppercase tracking-[.3em] text-[#b43a2d]">We'd love to hear from you</p>
    <h1 class="mt-2 font-serif text-5xl font-bold">Contact us</h1>
    <p class="mt-4 text-sm leading-6 text-stone-600">Questions about a film, booking, or visit? Send us a message.</p>

    <?php if ($form['success']): ?>
        <p role="status" class="mt-8 border-l-2 border-green-700 bg-green-50 p-4 text-sm">Thanks for getting in touch. Your message has been sent.</p>
    <?php endif; ?>
    <?php if ($form['error'] !== null): ?>
        <p role="alert" class="mt-8 border-l-2 border-[#b43a2d] bg-red-50 p-4 text-sm"><?= $e($form['error']) ?></p>
    <?php endif; ?>
    <?php if (!$mailConfigured): ?>
        <p class="mt-8 border-l-2 border-[#d5a447] bg-[#eadfcb] p-4 text-sm">Email sending is not configured yet.</p>
    <?php endif; ?>

    <form method="post" class="mt-8 grid gap-5 bg-white/70 p-6 shadow-sm">
        <input type="hidden" name="form_token" value="<?= $e($challenge['token']) ?>">
        <label class="text-xs uppercase tracking-widest">Name
            <input required maxlength="200" name="name" value="<?= $e($form['name']) ?>" autocomplete="name" class="mt-2 w-full border-b border-stone-400 bg-transparent p-2 text-sm outline-none focus:border-[#b43a2d]">
        </label>
        <label class="text-xs uppercase tracking-widest">Email
            <input required maxlength="254" type="email" name="email" value="<?= $e($form['email']) ?>" autocomplete="email" class="mt-2 w-full border-b border-stone-400 bg-transparent p-2 text-sm outline-none focus:border-[#b43a2d]">
        </label>
        <label class="text-xs uppercase tracking-widest">Message
            <textarea required maxlength="5000" name="message" rows="6" class="mt-2 w-full border border-stone-300 bg-transparent p-3 text-sm outline-none focus:border-[#b43a2d]"><?= $e($form['message']) ?></textarea>
        </label>
        <label class="text-xs uppercase tracking-widest">What is <?= $challenge['first_number'] ?> + <?= $challenge['second_number'] ?>?
            <input required inputmode="numeric" pattern="[0-9]*" name="captcha" class="mt-2 w-full border-b border-stone-400 bg-transparent p-2 text-sm outline-none focus:border-[#b43a2d]">
        </label>
        <div aria-hidden="true" class="absolute -left-[10000px]">
            <label>Leave this field empty<input tabindex="-1" autocomplete="off" name="website"></label>
        </div>
        <button class="bg-[#211b1a] px-5 py-3 text-xs uppercase tracking-widest text-[#f8e8bd] disabled:cursor-not-allowed disabled:opacity-50" <?= $mailConfigured ? '' : 'disabled' ?>>Send message</button>
    </form>
</main>
</body>
</html>
