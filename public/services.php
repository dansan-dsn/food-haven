<?php
$title = "Our Menu | Foodie's Haven";
require_once __DIR__ . '/../src/partials/header.php';
?>

<!-- Services/Menu Page -->
<div class="min-h-screen bg-gradient-to-br from-food-50 to-accent-50 font-sans">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-food-600 to-food-700 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Our Culinary Journey</h1>
                <p class="text-xl md:text-2xl text-food-100 max-w-3xl mx-auto mb-8">
                    Discover a world of flavors crafted with passion and the finest ingredients
                </p>
                <div class="flex flex-wrap justify-center gap-4 text-sm">
                    <span class="bg-white/20 px-4 py-2 rounded-full backdrop-blur-sm">🍕 Italian</span>
                    <span class="bg-white/20 px-4 py-2 rounded-full backdrop-blur-sm">🍣 Asian</span>
                    <span class="bg-white/20 px-4 py-2 rounded-full backdrop-blur-sm">🥩 Grill</span>
                    <span class="bg-white/20 px-4 py-2 rounded-full backdrop-blur-sm">🥗 Healthy</span>
                    <span class="bg-white/20 px-4 py-2 rounded-full backdrop-blur-sm">🍰 Desserts</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Navigation -->
    <section class="sticky top-20 z-40 bg-white/80 backdrop-blur-md border-b border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex overflow-x-auto py-4 space-x-8 hide-scrollbar">
                <button
                    class="category-btn flex-shrink-0 px-6 py-3 rounded-xl bg-food-500 text-white font-semibold transition-all duration-200 transform hover:scale-105"
                    data-category="all">
                    All Items
                </button>
                <button
                    class="category-btn flex-shrink-0 px-6 py-3 rounded-xl bg-white text-neutral-700 border border-neutral-300 font-semibold hover:bg-food-50 hover:border-food-300 transition-all duration-200"
                    data-category="appetizers">
                    🍤 Appetizers
                </button>
                <button
                    class="category-btn flex-shrink-0 px-6 py-3 rounded-xl bg-white text-neutral-700 border border-neutral-300 font-semibold hover:bg-food-50 hover:border-food-300 transition-all duration-200"
                    data-category="mains">
                    🍝 Main Courses
                </button>
                <button
                    class="category-btn flex-shrink-0 px-6 py-3 rounded-xl bg-white text-neutral-700 border border-neutral-300 font-semibold hover:bg-food-50 hover:border-food-300 transition-all duration-200"
                    data-category="desserts">
                    🍰 Desserts
                </button>
                <button
                    class="category-btn flex-shrink-0 px-6 py-3 rounded-xl bg-white text-neutral-700 border border-neutral-300 font-semibold hover:bg-food-50 hover:border-food-300 transition-all duration-200"
                    data-category="drinks">
                    🥤 Drinks
                </button>
            </div>
        </div>
    </section>

    <!-- Menu Items -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Appetizers -->
            <div class="menu-category" data-category="appetizers">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">🍤 Appetizers</h2>
                    <p class="text-lg text-neutral-600 max-w-2xl mx-auto">Start your culinary journey with our delicious
                        appetizers</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Appetizer 1 -->
                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group">
                        <div class="relative overflow-hidden">
                            <img src="/assets/images/bruschetta.jpg" alt="Tomato Bruschetta"
                                class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute top-4 right-4 bg-food-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                Popular
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold text-neutral-900">Tomato Bruschetta</h3>
                                <span class="text-2xl font-bold text-food-600">$8.99</span>
                            </div>
                            <p class="text-neutral-600 mb-4">Fresh tomatoes, basil, and garlic on crispy bread</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1 text-amber-500">
                                    <?php for($i = 0; $i < 5; $i++): ?>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <?php endfor; ?>
                                    <span class="text-sm text-neutral-500 ml-1">(128)</span>
                                </div>
                                <button
                                    class="bg-food-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-food-600 transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Appetizer 2 -->
                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group">
                        <div class="relative overflow-hidden">
                            <img src="/assets/images/calamari.jpg" alt="Crispy Calamari"
                                class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                Healthy
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold text-neutral-900">Crispy Calamari</h3>
                                <span class="text-2xl font-bold text-food-600">$12.99</span>
                            </div>
                            <p class="text-neutral-600 mb-4">Tender squid lightly battered and fried to perfection</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1 text-amber-500">
                                    <?php for($i = 0; $i < 4; $i++): ?>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <?php endfor; ?>
                                    <svg class="w-4 h-4 text-neutral-300" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="text-sm text-neutral-500 ml-1">(89)</span>
                                </div>
                                <button
                                    class="bg-food-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-food-600 transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Appetizer 3 -->
                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group">
                        <div class="relative overflow-hidden">
                            <img src="/assets/images/spring-rolls.jpg" alt="Vegetable Spring Rolls"
                                class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute top-4 right-4 bg-accent-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                New
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold text-neutral-900">Vegetable Spring Rolls</h3>
                                <span class="text-2xl font-bold text-food-600">$9.99</span>
                            </div>
                            <p class="text-neutral-600 mb-4">Crispy rolls filled with fresh vegetables and herbs</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1 text-amber-500">
                                    <?php for($i = 0; $i < 5; $i++): ?>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <?php endfor; ?>
                                    <span class="text-sm text-neutral-500 ml-1">(64)</span>
                                </div>
                                <button
                                    class="bg-food-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-food-600 transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Courses -->
            <div class="menu-category hidden" data-category="mains">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-4">🍝 Main Courses</h2>
                    <p class="text-lg text-neutral-600 max-w-2xl mx-auto">Hearty dishes that satisfy every craving</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Main Course 1 -->
                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group">
                        <div class="relative overflow-hidden">
                            <img src="/assets/images/truffle-pasta.jpg" alt="Truffle Mushroom Pasta"
                                class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute top-4 right-4 bg-food-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                Chef's Special
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold text-neutral-900">Truffle Mushroom Pasta</h3>
                                <span class="text-2xl font-bold text-food-600">$24.99</span>
                            </div>
                            <p class="text-neutral-600 mb-4">Creamy pasta with wild mushrooms and black truffle oil</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1 text-amber-500">
                                    <?php for($i = 0; $i < 5; $i++): ?>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <?php endfor; ?>
                                    <span class="text-sm text-neutral-500 ml-1">(256)</span>
                                </div>
                                <button
                                    class="bg-food-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-food-600 transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Main Course 2 -->
                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group">
                        <div class="relative overflow-hidden">
                            <img src="/assets/images/grilled-salmon.jpg" alt="Grilled Atlantic Salmon"
                                class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                Healthy
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold text-neutral-900">Grilled Atlantic Salmon</h3>
                                <span class="text-2xl font-bold text-food-600">$28.99</span>
                            </div>
                            <p class="text-neutral-600 mb-4">Fresh salmon with lemon herb butter and seasonal vegetables
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1 text-amber-500">
                                    <?php for($i = 0; $i < 5; $i++): ?>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <?php endfor; ?>
                                    <span class="text-sm text-neutral-500 ml-1">(189)</span>
                                </div>
                                <button
                                    class="bg-food-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-food-600 transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Main Course 3 -->
                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group">
                        <div class="relative overflow-hidden">
                            <img src="/assets/images/woodfire-pizza.jpg" alt="Artisan Wood-fired Pizza"
                                class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute top-4 right-4 bg-accent-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                New
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-bold text-neutral-900">Artisan Wood-fired Pizza</h3>
                                <span class="text-2xl font-bold text-food-600">$19.99</span>
                            </div>
                            <p class="text-neutral-600 mb-4">Thin crust pizza with fresh mozzarella and basil</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1 text-amber-500">
                                    <?php for($i = 0; $i < 4; $i++): ?>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <?php endfor; ?>
                                    <svg class="w-4 h-4 text-neutral-300" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="text-sm text-neutral-500 ml-1">(142)</span>
                                </div>
                                <button
                                    class="bg-food-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-food-600 transition-colors duration-200 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional categories would follow the same pattern -->
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-neutral-900 mb-6">Ready to Taste Perfection?</h2>
            <p class="text-lg text-neutral-600 mb-8">Reserve your table today and experience our culinary excellence</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="contact.php"
                    class="bg-food-500 text-white px-8 py-4 rounded-xl font-semibold hover:bg-food-600 transition-colors duration-200 transform hover:-translate-y-1">
                    Book a Table
                </a>
                <a href="tel:+1234567890"
                    class="border-2 border-food-500 text-food-600 px-8 py-4 rounded-xl font-semibold hover:bg-food-50 transition-colors duration-200">
                    Call to Order
                </a>
            </div>
        </div>
    </section>
</div>

<style>
.hide-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.hide-scrollbar::-webkit-scrollbar {
    display: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryButtons = document.querySelectorAll('.category-btn');
    const menuCategories = document.querySelectorAll('.menu-category');

    // Set first category as active by default
    categoryButtons[0].classList.add('bg-food-500', 'text-white');
    categoryButtons[0].classList.remove('bg-white', 'text-neutral-700', 'border');

    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');

            // Update button states
            categoryButtons.forEach(btn => {
                btn.classList.remove('bg-food-500', 'text-white', 'transform',
                    'scale-105');
                btn.classList.add('bg-white', 'text-neutral-700', 'border',
                    'border-neutral-300');
            });
            this.classList.remove('bg-white', 'text-neutral-700', 'border',
                'border-neutral-300');
            this.classList.add('bg-food-500', 'text-white', 'transform', 'scale-105');

            // Show/hide categories
            menuCategories.forEach(cat => {
                if (category === 'all' || cat.getAttribute('data-category') ===
                    category) {
                    cat.classList.remove('hidden');
                } else {
                    cat.classList.add('hidden');
                }
            });
        });
    });

    // Add to cart functionality
    const addToCartButtons = document.querySelectorAll('button:contains("Add")');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const itemName = this.closest('.bg-white').querySelector('h3').textContent;
            const itemPrice = this.closest('.bg-white').querySelector('span.text-2xl')
                .textContent;

            // Animation feedback
            this.innerHTML =
                '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Added</span>';
            this.disabled = true;

            setTimeout(() => {
                this.innerHTML =
                    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg><span>Add</span>';
                this.disabled = false;

                // Show success message
                showNotification(`${itemName} added to cart!`);
            }, 1000);
        });
    });

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className =
            'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);

        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }
});
</script>

<?php
require_once __DIR__ . '/../src/partials/footer.php';
?>