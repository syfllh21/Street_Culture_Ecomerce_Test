<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Lupa Password') ?> | STREET CULTURE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
    </style>
</head>
<body class="bg-neutral-200 min-h-screen flex items-center justify-center p-4 sm:p-6 text-neutral-900">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm sm:shadow-md p-8 sm:p-10">
        <div class="text-center mb-8">
            <a href="<?= base_url('/') ?>" class="inline-block">
                <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-neutral-900 leading-none">
                    LUPA PASSWORD
                </h1>
            </a>
            <p class="mt-3 text-xs text-neutral-500">
                Masukkan email akun Anda. Kami akan mengirimkan tautan reset password yang berlaku 1 jam.
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-6 p-3 bg-neutral-100 border border-neutral-300 rounded-md text-xs text-neutral-800">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-6 p-3 bg-neutral-100 border border-black rounded-md text-xs text-neutral-900">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('forgot-password') ?>">
            <?= csrf_field() ?>
            <div class="mb-6">
                <label for="email" class="block text-xs font-medium uppercase tracking-wider text-neutral-500 mb-2">
                    EMAIL
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= esc(old('email'), 'attr') ?>"
                    required
                    placeholder="email@domain.com"
                    class="w-full px-4 py-3 bg-white border border-neutral-300 rounded-md text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-colors"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-black text-white font-bold uppercase tracking-wider py-3 rounded-md text-sm hover:bg-neutral-800 transition-colors cursor-pointer"
            >
                KIRIM TAUTAN RESET
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-neutral-500">
            Ingat password Anda?
            <a href="<?= base_url('login') ?>" class="text-neutral-700 underline hover:text-black transition-colors">
                Kembali ke Login
            </a>
        </p>
    </div>
</body>
</html>

