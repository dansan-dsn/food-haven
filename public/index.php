<?php
$title = "Home | Foodie's Haven";
require_once __DIR__ . '/../src/partials/header.php';
?>

<!-- Hero Section -->
<div class="min-h-screen bg-gradient-to-br from-food-50 via-accent-50 to-white font-sans overflow-hidden">
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <!-- Welcome / Hero -->
        <div class="flex flex-col lg:flex-row items-center justify-between mb-20 lg:mb-24">
            <div class="flex-1 text-center lg:text-left mb-12 lg:mb-0">
                <div
                    class="inline-flex items-center bg-food-100 text-food-700 px-4 py-2 rounded-full text-sm font-medium mb-6 animate-fade-in shadow-sm">
                    <svg class="w-4 h-4 mr-2 animate-pulse-soft" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z"
                            clip-rule="evenodd" />
                    </svg>
                    Fresh & Delicious Every Day
                </div>
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-neutral-900 leading-tight mb-6">
                    Welcome to
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-food-500 to-accent-500 block mt-2">
                        Foodie's Haven
                    </span>
                </h1>
                <p class="text-xl md:text-2xl text-neutral-600 mb-8 max-w-2xl mx-auto lg:mx-0">
                    Where every bite tells a story of flavor, freshness, and culinary excellence.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="services.php"
                        class="group bg-gradient-to-r from-food-500 to-food-600 text-white px-8 py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center animate-bounce-gentle">
                        <span>Explore Our Menu</span>
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="contact.php"
                        class="group border-2 border-food-200 text-neutral-700 px-8 py-4 rounded-xl font-semibold hover:bg-food-50 hover:border-food-300 transition-all duration-300 flex items-center justify-center">
                        <span>Book a Table</span>
                        <svg class="w-5 h-5 ml-2 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </a>
                </div>

                <!-- Stats -->
                <div class="flex flex-wrap gap-6 mt-12 justify-center lg:justify-start">
                    <div class="text-center bg-white p-4 rounded-2xl shadow-sm border border-food-100">
                        <div class="text-2xl font-bold text-food-600">500+</div>
                        <div class="text-sm text-neutral-500">Happy Customers</div>
                    </div>
                    <div class="text-center bg-white p-4 rounded-2xl shadow-sm border border-food-100">
                        <div class="text-2xl font-bold text-food-600">50+</div>
                        <div class="text-sm text-neutral-500">Menu Items</div>
                    </div>
                    <div class="text-center bg-white p-4 rounded-2xl shadow-sm border border-food-100">
                        <div class="text-2xl font-bold text-food-600">5★</div>
                        <div class="text-sm text-neutral-500">Rating</div>
                    </div>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="relative lg:w-1/2">
                <div class="relative">
                    <img src="/assets/images/hero-food.png" alt="Delicious meals"
                        class="w-full max-w-lg rounded-3xl shadow-2xl transform hover:scale-105 transition-transform duration-700 border-4 border-white">
                    <!-- Floating elements -->
                    <div class="absolute -top-4 -left-4 bg-white p-4 rounded-2xl shadow-lg border border-food-100">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-sm font-semibold text-neutral-700">Fresh Today</span>
                        </div>
                    </div>
                    <div
                        class="absolute -bottom-4 -right-4 bg-gradient-to-r from-food-500 to-accent-500 text-white p-4 rounded-2xl shadow-lg">
                        <div class="text-center">
                            <div class="text-lg font-bold">25% Off</div>
                            <div class="text-xs">First Order</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features / Highlights -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">Why Foodie's Haven?</h2>
                <p class="text-lg text-neutral-600 max-w-2xl mx-auto">We're committed to delivering exceptional dining
                    experiences with every visit</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div
                    class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl p-8 text-center transition-all duration-300 hover:-translate-y-2 border border-food-50">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-food-100 to-accent-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-food-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h18M3 12h18M3 17h18"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-3">Diverse Menu</h3>
                    <p class="text-neutral-600 leading-relaxed">From traditional favorites to innovative creations — we
                        have something for every palate and preference.</p>
                </div>

                <div
                    class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl p-8 text-center transition-all duration-300 hover:-translate-y-2 border border-food-50">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-food-100 to-accent-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-food-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-3">Fresh Ingredients</h3>
                    <p class="text-neutral-600 leading-relaxed">We partner with local farms to ensure the highest
                        quality, seasonal ingredients in every dish.</p>
                </div>

                <div
                    class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl p-8 text-center transition-all duration-300 hover:-translate-y-2 border border-food-50">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-food-100 to-accent-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-food-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-3">Cozy Ambience</h3>
                    <p class="text-neutral-600 leading-relaxed">A warm, inviting atmosphere perfect for family
                        gatherings, romantic dinners, and friendly meetups.</p>
                </div>
            </div>
        </div>

        <!-- Specialties Carousel -->
        <div class="bg-gradient-food rounded-3xl shadow-xl p-8 md:p-12 mb-20 border border-food-200">
            <div class="text-center mb-10">
                <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">Chef's Specialties</h2>
                <p class="text-lg text-neutral-700">Discover our most beloved dishes crafted with passion and expertise
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Special Dish 1 -->
                <div
                    class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 border border-food-100">
                    <div class="relative overflow-hidden">
                        <img src="/assets/images/meal1.jpg" alt="Gourmet Pasta"
                            class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="absolute top-4 right-4 bg-food-500 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-sm">
                            Popular
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-neutral-900 mb-2">Truffle Mushroom Pasta</h3>
                        <p class="text-neutral-600 mb-4">Creamy pasta with wild mushrooms and black truffle oil</p>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-food-600">$24.99</span>
                            <button
                                class="bg-food-100 text-food-700 px-4 py-2 rounded-lg font-semibold hover:bg-food-200 transition-colors border border-food-200">
                                Order Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Special Dish 2 -->
                <div
                    class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 border border-food-100">
                    <div class="relative overflow-hidden">
                        <img src="/assets/images/meal2.jpg" alt="Grilled Salmon"
                            class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="absolute top-4 right-4 bg-primary-500 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-sm">
                            Healthy
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-neutral-900 mb-2">Grilled Atlantic Salmon</h3>
                        <p class="text-neutral-600 mb-4">Fresh salmon with lemon herb butter and seasonal vegetables</p>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-food-600">$28.99</span>
                            <button
                                class="bg-food-100 text-food-700 px-4 py-2 rounded-lg font-semibold hover:bg-food-200 transition-colors border border-food-200">
                                Order Now
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Special Dish 3 -->
                <div
                    class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 border border-food-100">
                    <div class="relative overflow-hidden">
                        <img src="/assets/images/meal3.jpg" alt="Artisan Pizza"
                            class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="absolute top-4 right-4 bg-accent-500 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-sm">
                            New
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-neutral-900 mb-2">Artisan Wood-fired Pizza</h3>
                        <p class="text-neutral-600 mb-4">Thin crust pizza with fresh mozzarella and basil</p>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-food-600">$19.99</span>
                            <button
                                class="bg-food-100 text-food-700 px-4 py-2 rounded-lg font-semibold hover:bg-food-200 transition-colors border border-food-200">
                                Order Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Final Call to Action -->
        <div
            class="text-center bg-gradient-to-r from-food-500 to-food-600 rounded-3xl p-12 md:p-16 text-white shadow-2xl border border-food-400">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready for a Memorable Dining Experience?</h2>
            <p class="text-xl mb-8 text-food-100 max-w-2xl mx-auto">Join us today and discover why Foodie's Haven is the
                talk of the town</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="contact.php"
                    class="bg-white text-food-600 px-8 py-4 rounded-xl font-semibold hover:bg-food-50 transform hover:-translate-y-1 transition-all duration-300 shadow-lg border border-food-200">
                    Reserve Your Table
                </a>
                <a href="tel:+1234567890"
                    class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-food-600 transition-all duration-300">
                    Call Now
                </a>
            </div>

            <!-- Trust indicators -->
            <div class="flex flex-wrap justify-center gap-8 mt-12">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-food-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-food-100">Free Reservation</span>
                </div>
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-food-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-food-100">Vegetarian Options</span>
                </div>
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-food-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-food-100">Family Friendly</span>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/../src/partials/footer.php';
?>