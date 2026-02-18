@include('includes.header')
<article class="category">
    <!-- Hero Category Banner -->
    <section class="relative h-[400px] md:h-[500px] overflow-hidden bg-gradient-to-r from-cyan-500 to-orange-500">
        <div class="absolute inset-0 bg-black opacity-40"></div>
        <div class="absolute inset-0 bg-[url('/images/pattern-bg.png')] opacity-10"></div>
        <div class="relative container mx-auto px-4 h-full flex items-center">
            <div class="max-w-2xl text-white">
                <span class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold mb-4">AF Home Collection 2026</span>
                <h1 class="text-5xl md:text-6xl font-bold mb-4">Transform Your Home,<br>Your Sanctuary</h1>
                <p class="text-xl mb-8 text-gray-200">Discover premium furniture that reflects your style</p>
                <div class="flex gap-4">
                    <a href="#" class="px-8 py-4 bg-white text-gray-900 font-semibold rounded-full hover:bg-gray-100 transition transform hover:scale-105">Shop Now</a>
                    <a href="#" class="px-8 py-4 border-2 border-white text-white font-semibold rounded-full hover:bg-white/10 transition">Explore</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Grid with Hover Effects -->
    <section class="product_category py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-cyan-600 font-semibold text-sm tracking-wider uppercase">Shop by Category</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-2">Popular Categories</h2>
                <div class="w-24 h-1 bg-cyan-600 mx-auto mt-4"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Category Card 1 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg cursor-pointer h-80">
                    <div class="con img1 absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" 
                         style="background-image: url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Chairs and Stools</h3>
                        <a href="{{ route('product') }}"><span class="inline-block px-4 py-2 bg-white text-gray-900 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all hover:bg-cyan-600 hover:text-white">Shop Now →</span></a>
                    </div>
                </div>

                <!-- Category Card 2 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg cursor-pointer h-80">
                    <div class="con img2 absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" 
                         style="background-image: url('https://images.unsplash.com/photo-1617806118233-18e1de247200?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Dining Table</h3>
                        <span class="inline-block px-4 py-2 bg-white text-gray-900 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all hover:bg-cyan-600 hover:text-white">Shop Now →</span>
                    </div>
                </div>

                <!-- Category Card 3 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg cursor-pointer h-80">
                    <div class="con img3 absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" 
                         style="background-image: url('https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">Sofas</h3>
                        <span class="inline-block px-4 py-2 bg-white text-gray-900 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all hover:bg-cyan-600 hover:text-white">Shop Now →</span>
                    </div>
                </div>

                <!-- Category Card 4 -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg cursor-pointer h-80">
                    <div class="con img3 absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" 
                         style="background-image: url('https://images.unsplash.com/photo-1593784991095-a205069470b6?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 text-white">
                        <h3 class="text-2xl font-bold mb-2">TV Rack</h3>
                        <span class="inline-block px-4 py-2 bg-white text-gray-900 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all hover:bg-cyan-600 hover:text-white">Shop Now →</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="products py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-cyan-600 font-semibold text-sm tracking-wider uppercase">Featured Collection</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-2">Premium Home Furniture</h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Choose your favorite pieces from our latest collection</p>
            </div>

            <!-- Product Grid -->
            <div class="product grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Product Card 1 -->
                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300">
                    <div class="relative overflow-hidden h-80">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                             alt="Product" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">-30%</div>
                        <button class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white text-gray-900 px-6 py-3 rounded-full font-semibold opacity-0 group-hover:opacity-100 transition hover:bg-cyan-600 hover:text-white">
                            Quick View
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-cyan-600 font-semibold">New Arrival</span>
                            <div class="flex text-yellow-400">
                                ★★★★☆
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Modern Sofa</h3>
                        <p class="text-gray-600 mb-4">Comfortable seating, contemporary design</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-gray-900">$899.99</span>
                                <span class="text-sm text-gray-400 line-through ml-2">$1299.99</span>
                            </div>
                            <button class="bg-cyan-600 text-white p-3 rounded-full hover:bg-cyan-700 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300">
                    <div class="relative overflow-hidden h-80">
                        <img src="https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                             alt="Product" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Best Seller</div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-cyan-600 font-semibold">Limited</span>
                            <div class="flex text-yellow-400">
                                ★★★★★
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">King Size Bed</h3>
                        <p class="text-gray-600 mb-4">Solid wood frame, premium mattress</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-gray-900">$1299.99</span>
                            </div>
                            <button class="bg-cyan-600 text-white p-3 rounded-full hover:bg-cyan-700 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300">
                    <div class="relative overflow-hidden h-80">
                        <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                             alt="Product" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-cyan-600 font-semibold">Trending</span>
                            <div class="flex text-yellow-400">
                                ★★★★☆
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Dining Table Set</h3>
                        <p class="text-gray-600 mb-4">6-seater, extendable design</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-gray-900">$799.99</span>
                            </div>
                            <button class="bg-cyan-600 text-white p-3 rounded-full hover:bg-cyan-700 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300">
                    <div class="relative overflow-hidden h-80">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                             alt="Product" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-cyan-600 font-semibold">New</span>
                            <div class="flex text-yellow-400">
                                ★★★★★
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Kitchen Cabinet</h3>
                        <p class="text-gray-600 mb-4">Modern storage, durable material</p>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-gray-900">$599.99</span>
                                <span class="text-sm text-gray-400 line-through ml-2">$799.99</span>
                            </div>
                            <button class="bg-cyan-600 text-white p-3 rounded-full hover:bg-cyan-700 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="#" class="inline-block px-8 py-4 bg-cyan-600 text-white font-semibold rounded-full hover:bg-cyan-700 transition transform hover:scale-105 shadow-lg">
                    View All Products →
                </a>
            </div>
        </div>
    </section>

    <!-- Promotional Banner Section -->
    <section class="img_product py-16 bg-gradient-to-r from-cyan-500 to-orange-500">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Banner 1 -->
                <div class="relative group overflow-hidden rounded-3xl h-96 cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                         alt="Home Sale" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8 text-white">
                        <span class="text-sm font-semibold bg-white/20 px-4 py-2 rounded-full">Limited Time</span>
                        <h3 class="text-4xl font-bold mt-4 mb-2">Home Sale</h3>
                        <p class="mb-4">Up to 50% off on selected furniture</p>
                        <span class="inline-block text-lg font-semibold border-b-2 border-white pb-1">Shop Collection →</span>
                    </div>
                </div>

                <!-- Banner 2 -->
                <div class="relative group overflow-hidden rounded-3xl h-96 cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1615874959474-d609969a20ed?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                         alt="New Collection" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8 text-white">
                        <span class="text-sm font-semibold bg-white/20 px-4 py-2 rounded-full">Just Arrived</span>
                        <h3 class="text-4xl font-bold mt-4 mb-2">New Collection</h3>
                        <p class="mb-4">Discover the latest home designs</p>
                        <span class="inline-block text-lg font-semibold border-b-2 border-white pb-1">Explore Now →</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-cyan-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Quality Guarantee</h4>
                    <p class="text-gray-600 text-sm">Premium materials, lasting durability</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-cyan-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Fast Delivery</h4>
                    <p class="text-gray-600 text-sm">Free delivery on orders over $500</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-cyan-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Secure Payment</h4>
                    <p class="text-gray-600 text-sm">Multiple payment options</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-cyan-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Easy Returns</h4>
                    <p class="text-gray-600 text-sm">30-day return policy</p>
                </div>
            </div>
        </div>
    </section>
</article>
@include('includes.footer')