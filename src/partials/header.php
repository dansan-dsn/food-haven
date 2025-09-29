<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? "Foodie's Haven"; ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
</head>

<body class="bg-neutral-50 font-sans">
    <!-- Enhanced Header -->
    <header class="bg-white shadow-lg border-b border-neutral-200 sticky top-0 z-50 backdrop-blur-sm bg-white/95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo/Brand -->
                <a href="/" class="flex items-center space-x-3 group">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-food-500 to-accent-500 rounded-lg flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow duration-300">
                        <span class="text-white font-bold text-lg">F</span>
                    </div>
                    <div>
                        <span
                            class="text-xl font-bold text-neutral-900 group-hover:text-food-600 transition-colors duration-200">Foodie's
                            Haven</span>
                        <p class="text-xs text-neutral-500 hidden sm:block">Premium Dining Experience</p>
                    </div>
                </a>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="/"
                        class="px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-1 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Home</span>
                    </a>
                    <a href="/services.php"
                        class="px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-1 <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Menu</span>
                    </a>
                    <a href="/about.php"
                        class="px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-1 <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>About</span>
                    </a>
                    <a href="/contact.php"
                        class="px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-1 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Contact</span>
                    </a>

                    <!-- Auth Links -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="/dashboard.php"
                        class="px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-1 <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="/logout.php"
                        class="px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-1 text-neutral-600 hover:text-red-600 hover:bg-red-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </a>
                    <?php else: ?>
                    <a href="/login.php"
                        class="px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-1 <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Login</span>
                    </a>
                    <a href="/register.php"
                        class="bg-gradient-to-r from-food-500 to-food-600 text-white px-4 py-2 rounded-lg font-semibold hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center space-x-1 ml-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Sign Up</span>
                    </a>
                    <?php endif; ?>
                </nav>

                <!-- User Info & Mobile Menu -->
                <div class="flex items-center space-x-4">
                    <!-- User Welcome -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <div
                        class="hidden sm:flex items-center space-x-3 bg-food-50 px-4 py-2 rounded-full border border-food-200">
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-food-500 to-accent-500 rounded-full flex items-center justify-center shadow-sm">
                            <span class="text-white text-sm font-semibold">
                                <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'G', 0, 1)); ?>
                            </span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-neutral-700 leading-none">
                                Welcome, <?php echo explode(' ', $_SESSION['user_name'] ?? 'Guest')[0]; ?>!
                            </span>
                            <span
                                class="text-xs text-neutral-500"><?php echo $_SESSION['user_role'] ?? 'Customer'; ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Mobile menu button -->
                    <button id="mobileMenuButton"
                        class="md:hidden p-2 rounded-lg text-neutral-600 hover:bg-food-50 hover:text-food-600 transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden hidden border-t border-neutral-200 pt-4 pb-6">
                <div class="flex flex-col space-y-2">
                    <a href="/"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Home</span>
                    </a>
                    <a href="/services.php"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Menu</span>
                    </a>
                    <a href="/about.php"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>About</span>
                    </a>
                    <a href="/contact.php"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Contact</span>
                    </a>

                    <!-- Auth Links Mobile -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="/dashboard.php"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="/logout.php"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 text-neutral-600 hover:text-red-600 hover:bg-red-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </a>
                    <?php else: ?>
                    <a href="/login.php"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'bg-food-50 text-food-700 border border-food-200' : 'text-neutral-600 hover:text-food-600 hover:bg-food-50'; ?>">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Login</span>
                    </a>
                    <a href="/register.php"
                        class="px-4 py-3 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3 bg-gradient-to-r from-food-500 to-food-600 text-white justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Sign Up</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <script>
    // Mobile menu functionality
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        // Toggle icon between menu and close
        const icon = mobileMenuButton.querySelector('svg');
        if (mobileMenu.classList.contains('hidden')) {
            icon.innerHTML =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
        } else {
            icon.innerHTML =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
        }
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target) && !mobileMenu.classList
            .contains('hidden')) {
            mobileMenu.classList.add('hidden');
            const icon = mobileMenuButton.querySelector('svg');
            icon.innerHTML =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
        }
    });
    </script>