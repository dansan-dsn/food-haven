<?php
$title = "Contact Us | Foodie's Haven";
require_once __DIR__ . '/../src/partials/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Basic validation
    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($message)) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        // In a real application, you would send an email or save to database
        $success = true;
    }
}
?>

<!-- Contact Us Page -->
<div class="min-h-screen bg-gradient-to-br from-food-50 to-accent-50 font-sans">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-food-600 to-food-700 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Get In Touch</h1>
                <p class="text-xl md:text-2xl text-food-100 max-w-3xl mx-auto">
                    We'd love to hear from you. Reach out and let's start a conversation.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Information -->
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-6">Visit Us Today</h2>
                    <p class="text-lg text-neutral-600 mb-8">
                        Whether you're planning a special occasion, have questions about our menu, or just want to say
                        hello - we're here for you.
                    </p>

                    <div class="space-y-6">
                        <!-- Address -->
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-food-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-neutral-900 mb-1">Our Location</h3>
                                <p class="text-neutral-600">123 Culinary Avenue<br>Food District, FD 12345</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-food-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-neutral-900 mb-1">Phone Number</h3>
                                <p class="text-neutral-600">+1 (555) 123-4567</p>
                                <p class="text-sm text-neutral-500">Mon-Sun, 11AM-10PM</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-food-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-neutral-900 mb-1">Email Address</h3>
                                <p class="text-neutral-600">hello@foodieshaven.com</p>
                                <p class="text-sm text-neutral-500">We respond within 24 hours</p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-food-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-neutral-900 mb-1">Opening Hours</h3>
                                <div class="text-neutral-600 space-y-1">
                                    <div class="flex justify-between">
                                        <span>Monday - Thursday</span>
                                        <span>11:00 AM - 10:00 PM</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Friday - Saturday</span>
                                        <span>11:00 AM - 11:00 PM</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Sunday</span>
                                        <span>11:00 AM - 9:00 PM</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="mt-8 pt-8 border-t border-neutral-200">
                        <h3 class="text-lg font-semibold text-neutral-900 mb-4">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="#"
                                class="w-10 h-10 bg-neutral-100 rounded-lg flex items-center justify-center text-neutral-600 hover:bg-food-500 hover:text-white transition-colors duration-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="w-10 h-10 bg-neutral-100 rounded-lg flex items-center justify-center text-neutral-600 hover:bg-food-500 hover:text-white transition-colors duration-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.956.925-1.956 1.874V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="w-10 h-10 bg-neutral-100 rounded-lg flex items-center justify-center text-neutral-600 hover:bg-food-500 hover:text-white transition-colors duration-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2C6.477 2 2 6.477 2 12c0 5.523 4.477 10 10 10 5.523 0 10-4.477 10-10 0-5.523-4.477-10-10-10zm0 18c-4.418 0-8-3.582-8-8s3.582-8 8-8 8 3.582 8 8-3.582 8-8 8zm-1-13h2v6h-2V7zm0 8h2v2h-2v-2z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-neutral-900 mb-6">Send Us a Message</h2>

                    <?php if (isset($success) && $success): ?>
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
                        Thank you for your message! We'll get back to you within 24 hours.
                    </div>
                    <?php elseif (isset($errors) && !empty($errors)): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-neutral-700 mb-2">Full Name
                                    *</label>
                                <input type="text" id="name" name="name" required
                                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                    class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-neutral-700 mb-2">Email
                                    Address *</label>
                                <input type="email" id="email" name="email" required
                                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                    class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-neutral-700 mb-2">Phone
                                    Number</label>
                                <input type="tel" id="phone" name="phone"
                                    value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                    class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white">
                            </div>
                            <div>
                                <label for="subject"
                                    class="block text-sm font-semibold text-neutral-700 mb-2">Subject</label>
                                <select id="subject" name="subject"
                                    class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white">
                                    <option value="">Select a subject</option>
                                    <option value="reservation"
                                        <?php echo ($_POST['subject'] ?? '') === 'reservation' ? 'selected' : ''; ?>>
                                        Table Reservation</option>
                                    <option value="catering"
                                        <?php echo ($_POST['subject'] ?? '') === 'catering' ? 'selected' : ''; ?>>
                                        Catering Inquiry</option>
                                    <option value="feedback"
                                        <?php echo ($_POST['subject'] ?? '') === 'feedback' ? 'selected' : ''; ?>>
                                        Feedback</option>
                                    <option value="other"
                                        <?php echo ($_POST['subject'] ?? '') === 'other' ? 'selected' : ''; ?>>Other
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-semibold text-neutral-700 mb-2">Message
                                *</label>
                            <textarea id="message" name="message" rows="6" required
                                class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-food-500 focus:border-transparent transition-all duration-200 bg-white resize-none"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-food-500 text-white font-semibold py-4 px-6 rounded-xl hover:bg-food-600 focus:outline-none focus:ring-2 focus:ring-food-500 focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">Find Us</h2>
                <p class="text-lg text-neutral-600">Conveniently located in the heart of the city</p>
            </div>

            <div class="bg-neutral-100 rounded-2xl p-8 text-center">
                <div
                    class="w-full h-96 bg-gradient-to-br from-food-100 to-accent-100 rounded-xl flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-food-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-neutral-900 mb-2">Foodie's Haven</h3>
                        <p class="text-neutral-600">123 Culinary Avenue, Food District</p>
                        <p class="text-neutral-500">Easy parking available • Wheelchair accessible</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
require_once __DIR__ . '/../src/partials/footer.php';
?>