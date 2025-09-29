<?php
require_once __DIR__ . '/../src/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $user = new User($conn);
    $email = trim($_POST['email'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($user->create($full_name, $email, $password)) {
        echo json_encode(['success' => true, 'message' => 'Registration successful!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Email already exists or registration failed']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Foodie's Haven</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-food-50 to-accent-50 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="max-w-4xl w-full flex flex-col lg:flex-row rounded-3xl shadow-2xl bg-white overflow-hidden">
        <!-- Brand Panel -->
        <div
            class="lg:w-2/5 bg-gradient-to-br from-food-500 to-food-600 text-white p-8 lg:p-12 flex flex-col justify-center">
            <div class="text-center lg:text-left">
                <div class="flex items-center justify-center lg:justify-start space-x-3 mb-6">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                        <span class="text-white font-bold text-xl">F</span>
                    </div>
                    <span class="text-2xl font-bold">Foodie's Haven</span>
                </div>

                <h1 class="text-3xl lg:text-4xl font-bold mb-4">Join Our Food Community</h1>
                <p class="text-food-100 text-lg mb-8">Create your account and start your culinary journey with us.</p>

                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-food-50">Personalized recommendations</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-food-50">Exclusive deals & offers</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-food-50">Quick table reservations</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <div class="lg:w-3/5 p-8 lg:p-12">
            <div class="max-w-md mx-auto">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-neutral-900">Create Account</h2>
                    <p class="text-neutral-600 mt-2">Join thousands of food lovers</p>
                </div>

                <!-- Server Messages -->
                <div id="serverError" class="hidden p-4 rounded-lg mb-6 text-sm font-medium"></div>

                <form id="registerForm" novalidate class="space-y-6">
                    <!-- Full Name -->
                    <div class="space-y-2">
                        <label for="fullName" class="block text-sm font-semibold text-neutral-700">Full Name</label>
                        <div class="relative">
                            <input type="text" id="fullName" name="full_name" placeholder="Enter your full name"
                                class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="h-5 w-5 text-neutral-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>
                        <div id="fullNameError" class="text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-neutral-700">Email Address</label>
                        <div class="relative">
                            <input type="email" id="email" name="email" placeholder="your@email.com"
                                class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="h-5 w-5 text-neutral-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div id="emailError" class="text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-neutral-700">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Create a strong password"
                                class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="h-5 w-5 text-neutral-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                        </div>
                        <div id="passwordError" class="text-red-500 text-sm mt-1 hidden"></div>
                        <p class="text-xs text-neutral-500 mt-1">Must be at least 6 characters long</p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn"
                        class="w-full bg-food-500 text-white font-semibold py-4 px-6 rounded-xl hover:bg-food-600 focus:outline-none focus:ring-2 focus:ring-food-500 focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl flex items-center justify-center">
                        <span id="buttonText">Create Account</span>
                        <svg id="loadingSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </button>
                </form>

                <!-- Login Redirect -->
                <div class="text-center mt-8 pt-6 border-t border-neutral-200">
                    <p class="text-neutral-600">
                        Already have an account?
                        <a href="login.php"
                            class="text-food-600 font-semibold hover:text-food-700 transition-colors duration-200">
                            Sign in here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="js/register.js"></script>
    <script src="js/tailwind-config.js"></script>
</body>

</html>