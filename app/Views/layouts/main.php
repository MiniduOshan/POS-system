<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'POS System'; ?> | <?php echo APP_NAME; ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/POS-system/public/assets/css/style.css">
    
    <style>
        /* Small overrides or dynamic values */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="overflow-hidden" 
    x-data="{ 
        darkMode: localStorage.getItem('theme') !== 'light',
        toggleTheme() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
        }
    }" 
    :data-theme="darkMode ? 'dark' : 'light'">
    
    <div class="flex h-screen overflow-hidden" :class="darkMode ? 'bg-slate-950' : 'bg-slate-50'">
        <!-- Sidebar -->
        <?php include 'app/Views/layouts/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 w-full overflow-y-auto">
            <!-- Header -->
            <header class="z-10 py-4 sidebar-glass sticky top-0 px-6 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <button class="p-1 mr-5 -ml-1 rounded-md md:hidden focus:outline-none focus:shadow-outline-purple">
                        <i data-lucide="menu"></i>
                    </button>
                    <h2 class="text-xl font-semibold"><?php echo $title ?? 'Dashboard'; ?></h2>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Theme Toggle -->
                    <button @click="toggleTheme()" class="p-2 rounded-full transition-colors" :class="darkMode ? 'bg-slate-800 hover:bg-slate-700 text-amber-400' : 'bg-slate-200 hover:bg-slate-300 text-slate-700'">
                        <i x-show="!darkMode" data-lucide="moon" class="w-5 h-5"></i>
                        <i x-show="darkMode" data-lucide="sun" class="w-5 h-5"></i>
                    </button>

                    <button class="p-2 rounded-full transition-colors" :class="darkMode ? 'bg-slate-800 hover:bg-slate-700' : 'bg-slate-200 hover:bg-slate-300'">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                    </button>
                    <div class="flex items-center gap-3 pl-4 border-l" :class="darkMode ? 'border-slate-700' : 'border-slate-300'">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium">Admin User</p>
                            <p class="text-xs text-slate-400">Administrator</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold text-white">
                            A
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                <?php echo $content; ?>
            </main>
        </div>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>
</body>
</html>
