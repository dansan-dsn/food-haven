<?php
$title = "About Us | Foodie's Haven";
require_once __DIR__ . '/../src/partials/header.php';
?>

<!-- About Us Page -->
<div class="min-h-screen bg-gradient-to-br from-food-50 to-accent-50 font-sans">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-food-600 to-food-700 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Our Story</h1>
                <p class="text-xl md:text-2xl text-food-100 max-w-3xl mx-auto">
                    From a family kitchen to your favorite dining destination
                </p>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-6">A Passion for Culinary Excellence
                    </h2>
                    <p class="text-lg text-neutral-600 mb-6">
                        Founded in 2010 by Chef Marco and his wife Isabella, Foodie's Haven began as a small
                        family-owned trattoria with a simple mission: to create unforgettable dining experiences through
                        authentic flavors and warm hospitality.
                    </p>
                    <p class="text-lg text-neutral-600 mb-8">
                        What started as a 12-table restaurant has grown into a beloved culinary destination, but our
                        commitment to quality, freshness, and genuine care for our guests remains unchanged.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-food-600 mb-2">13+</div>
                            <div class="text-neutral-600">Years of Excellence</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-food-600 mb-2">50K+</div>
                            <div class="text-neutral-600">Happy Customers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-food-600 mb-2">100+</div>
                            <div class="text-neutral-600">Menu Items</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-food-600 mb-2">4.9</div>
                            <div class="text-neutral-600">Average Rating</div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <img src="/assets/images/restaurant-interior.jpg" alt="Restaurant Interior"
                        class="rounded-2xl shadow-2xl">
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-food-500 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-bold text-neutral-900">Award Winning</div>
                                <div class="text-sm text-neutral-600">Best Restaurant 2023</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">Our Values</h2>
                <p class="text-lg text-neutral-600 max-w-2xl mx-auto">The principles that guide everything we do</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-8 rounded-2xl bg-food-50 border border-food-200">
                    <div class="w-16 h-16 bg-food-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0A2.704 2.704 0 013 15.546M21 12V9a2 2 0 00-2-2H5a2 2 0 00-2 2v3m18 0v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3m18 0H3" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-4">Fresh Ingredients</h3>
                    <p class="text-neutral-600">We source locally and seasonally, ensuring every dish is made with the
                        highest quality ingredients available.</p>
                </div>

                <div class="text-center p-8 rounded-2xl bg-food-50 border border-food-200">
                    <div class="w-16 h-16 bg-food-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-4">Warm Hospitality</h3>
                    <p class="text-neutral-600">Every guest is treated like family. We believe great food tastes even
                        better when served with genuine care.</p>
                </div>

                <div class="text-center p-8 rounded-2xl bg-food-50 border border-food-200">
                    <div class="w-16 h-16 bg-food-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-4">Culinary Innovation</h3>
                    <p class="text-neutral-600">While honoring tradition, we continuously innovate to bring exciting new
                        flavors and dining experiences.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">Meet Our Team</h2>
                <p class="text-lg text-neutral-600 max-w-2xl mx-auto">The passionate individuals behind your dining
                    experience</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div
                        class="w-32 h-32 bg-gradient-to-br from-food-400 to-food-600 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-4xl font-bold">
                        MC
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-2">Marco Conti</h3>
                    <p class="text-food-600 font-semibold mb-4">Head Chef & Founder</p>
                    <p class="text-neutral-600">With over 20 years of culinary experience, Marco brings passion and
                        creativity to every dish.</p>
                </div>

                <div class="text-center">
                    <div
                        class="w-32 h-32 bg-gradient-to-br from-food-400 to-food-600 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-4xl font-bold">
                        IR
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-2">Isabella Rossi</h3>
                    <p class="text-food-600 font-semibold mb-4">Co-Founder & Manager</p>
                    <p class="text-neutral-600">Isabella ensures every guest feels welcomed and creates the warm
                        atmosphere we're known for.</p>
                </div>

                <div class="text-center">
                    <div
                        class="w-32 h-32 bg-gradient-to-br from-food-400 to-food-600 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-4xl font-bold">
                        AS
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-2">Alessandro Silva</h3>
                    <p class="text-food-600 font-semibold mb-4">Sous Chef</p>
                    <p class="text-neutral-600">Alessandro's expertise in Mediterranean cuisine adds depth and variety
                        to our menu.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-food-600 to-food-700 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Experience Our Story Firsthand</h2>
            <p class="text-xl text-food-100 mb-8">Join us for a meal and become part of our growing family of food
                lovers</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="contact.php"
                    class="bg-white text-food-600 px-8 py-4 rounded-xl font-semibold hover:bg-food-50 transition-colors duration-200">
                    Book a Table
                </a>
                <a href="services.php"
                    class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-food-600 transition-colors duration-200">
                    View Menu
                </a>
            </div>
        </div>
    </section>
</div>

<?php
require_once __DIR__ . '/../src/partials/footer.php';
?>