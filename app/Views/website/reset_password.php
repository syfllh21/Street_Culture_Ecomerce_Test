<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Atur Ulang Password') ?> | STREET CULTURE</title>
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
            <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-neutral-900 leading-none">
                PASSWORD BARU
            </h1>
            <p class="mt-3 text-xs text-neutral-500">
                Gunakan minimal 8 karakter dan hindari kata sandi yang mudah ditebak.
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-6 p-3 bg-neutral-100 border border-neutral-300 rounded-md text-xs text-neutral-800">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('reset-password') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token ?? '', 'attr') ?>">

            <div class="mb-5">
                <label for="password" class="block text-xs font-medium uppercase tracking-wider text-neutral-500 mb-2">
                    PASSWORD BARU
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    required
                    placeholder="Minimal 8 karakter"
                    class="w-full px-4 py-3 bg-white border border-neutral-300 rounded-md text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-colors"
                >
            </div>

            <div class="mb-6">
                <label for="password_confirm" class="block text-xs font-medium uppercase tracking-wider text-neutral-500 mb-2">
                    KONFIRMASI PASSWORD
                </label>
                <input
                    type="password"
                    id="password_confirm"
                    name="password_confirm"
                    minlength="8"
                    required
                    placeholder="Ulangi password baru"
                    class="w-full px-4 py-3 bg-white border border-neutral-300 rounded-md text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-colors"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-black text-white font-bold uppercase tracking-wider py-3 rounded-md text-sm hover:bg-neutral-800 transition-colors cursor-pointer"
            >
                SIMPAN PASSWORD BARU
            </button>
        </form>
    </div>
</body>
</html>

