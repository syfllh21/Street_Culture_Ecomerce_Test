<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Register') ?> | STREET CULTURE</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="bg-neutral-200 min-h-screen flex items-center justify-center p-4 sm:p-6 text-neutral-900">

    <!-- Card Form -->
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm sm:shadow-md p-8 sm:p-10">
        
        <!-- Header: REGISTER 1 Baris -->
        <div class="text-center mb-8">
            <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-neutral-900 leading-none">
                REGISTER
            </h1>
        </div>

        <!-- Flash Message: Error -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-6 p-3 bg-neutral-100 border border-neutral-300 rounded-md text-xs text-neutral-800 flex items-start gap-2.5">
                <svg class="w-4 h-4 text-neutral-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <!-- Flash Message: Success -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-6 p-3 bg-neutral-100 border border-black rounded-md text-xs text-neutral-900 flex items-start gap-2.5">
                <svg class="w-4 h-4 text-black shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        <?php endif; ?>

        <!-- Form Registrasi -->
        <form method="POST" action="<?= base_url('register') ?>">
            <?= csrf_field() ?>

            <!-- Input 1: FULL NAME -->
            <div class="mb-5">
                <label for="name" class="block text-xs font-medium uppercase tracking-wider text-neutral-500 mb-2">
                    FULL NAME
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-400">
                        <!-- User Outline Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="<?= esc(old('name'), 'attr') ?>" 
                        required 
                        placeholder="Your Name"
                        class="w-full pl-11 pr-4 py-3 bg-white border border-neutral-300 rounded-md text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-colors"
                    >
                </div>
            </div>

            <!-- Input 2: EMAIL -->
            <div class="mb-5">
                <label for="email" class="block text-xs font-medium uppercase tracking-wider text-neutral-500 mb-2">
                    EMAIL
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-400">
                        <!-- User Outline Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
                        </svg>
                    </div>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?= esc(old('email'), 'attr') ?>" 
                        required 
                        placeholder="Email@example.com"
                        class="w-full pl-11 pr-4 py-3 bg-white border border-neutral-300 rounded-md text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-colors"
                    >
                </div>
            </div>

            <!-- Input 3: PASSWORD -->
            <div class="mb-6">
                <label for="password" class="block text-xs font-medium uppercase tracking-wider text-neutral-500 mb-2">
                    PASSWORD
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-400">
                        <!-- Lock Outline Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                        </svg>
                    </div>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        minlength="8"
                        required 
                        placeholder="Minimal 8 karakter"
                        class="w-full pl-11 pr-4 py-3 bg-white border border-neutral-300 rounded-md text-sm text-neutral-900 placeholder-neutral-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-colors"
                    >
                </div>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="w-full bg-black text-white font-bold uppercase tracking-wider py-3 rounded-md text-sm hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition-colors cursor-pointer"
            >
                CREATE MY ACCOUNT
            </button>
        </form>

        <!-- Footer Text -->
        <p class="mt-6 text-center text-xs text-neutral-500">
            Already Have An Account? 
            <a href="<?= base_url('login') ?>" class="text-neutral-500 underline hover:text-neutral-900 transition-colors">
                Login
            </a>
        </p>

    </div>

</body>
</html>
