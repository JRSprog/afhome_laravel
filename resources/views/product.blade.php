@include('includes.header')
<div class="bg-gray-50 min-h-screen">
    <!-- Page Header with Breadcrumb -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-center text-sm text-gray-500 mb-2">
                <a href="#" class="hover:text-indigo-600">Home</a>
                <span class="mx-2">/</span>
                <a href="#" class="hover:text-indigo-600">Shop</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 font-medium">Women's Collection</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Women's Fashion</h1>
            <p class="text-gray-600 mt-2">Discover 2,345 products for every style and occasion</p>
        </div>
    </div>

    <!-- Main Content with Sidebar Filters -->
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- ========== FILTER SIDEBAR (LEFT) ========== -->
            <aside class="lg:w-80 flex-shrink-0">
                <!-- Mobile Filter Toggle (visible on mobile) -->
                <div class="lg:hidden mb-4">
                    <button class="w-full bg-white border rounded-lg py-3 px-4 flex items-center justify-between text-gray-700 font-medium" onclick="toggleFilters()">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                            </svg>
                            Filters
                        </span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>

                <!-- Filter Content -->
                <div class="bg-white rounded-xl shadow-sm border p-6 space-y-6" id="filterSidebar">
                    <!-- Filter Header -->
                    <div class="flex items-center justify-between pb-4 border-b">
                        <h2 class="text-lg font-bold text-gray-900">Filters</h2>
                        <button class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">Clear All</button>
                    </div>

                    <!-- ===== CATEGORY FILTER ===== -->
                    <div class="border-b pb-6">
                        <h3 class="text-md font-semibold text-gray-900 mb-3">Category</h3>
                        <div class="space-y-2">
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Dresses</span>
                                <span class="ml-auto text-sm text-gray-400">(245)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Tops & Blouses</span>
                                <span class="ml-auto text-sm text-gray-400">(389)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Pants & Jeans</span>
                                <span class="ml-auto text-sm text-gray-400">(178)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Skirts</span>
                                <span class="ml-auto text-sm text-gray-400">(124)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Jackets & Coats</span>
                                <span class="ml-auto text-sm text-gray-400">(96)</span>
                            </label>
                            <button class="text-sm text-indigo-600 hover:text-indigo-700 mt-2 font-medium">+ Show More</button>
                        </div>
                    </div>

                    <!-- ===== BRAND FILTER ===== -->
                    <div class="border-b pb-6">
                        <h3 class="text-md font-semibold text-gray-900 mb-3">Brand</h3>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-2">
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Zara</span>
                                <span class="ml-auto text-sm text-gray-400">(156)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">H&M</span>
                                <span class="ml-auto text-sm text-gray-400">(234)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Mango</span>
                                <span class="ml-auto text-sm text-gray-400">(98)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Gucci</span>
                                <span class="ml-auto text-sm text-gray-400">(45)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Prada</span>
                                <span class="ml-auto text-sm text-gray-400">(32)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Nike</span>
                                <span class="ml-auto text-sm text-gray-400">(189)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Adidas</span>
                                <span class="ml-auto text-sm text-gray-400">(167)</span>
                            </label>
                        </div>
                    </div>

                    <!-- ===== PRICE RANGE FILTER ===== -->
                    <div class="border-b pb-6">
                        <h3 class="text-md font-semibold text-gray-900 mb-4">Price Range</h3>
                        <!-- Price Slider (visual representation) -->
                        <div class="relative mb-6">
                            <div class="h-2 bg-gray-200 rounded-full">
                                <div class="absolute h-2 bg-indigo-600 rounded-full" style="width: 60%; left: 10%;"></div>
                            </div>
                            <div class="relative">
                                <input type="range" class="absolute top-0 w-full h-2 appearance-none bg-transparent pointer-events-none" min="0" max="1000" step="10" style="z-index: 10;">
                                <input type="range" class="absolute top-0 w-full h-2 appearance-none bg-transparent pointer-events-none" min="0" max="1000" step="10" style="z-index: 10;">
                            </div>
                        </div>
                        
                        <!-- Min/Max Inputs -->
                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <label class="text-xs text-gray-500 mb-1 block">Min ($)</label>
                                <input type="number" value="20" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <span class="text-gray-400 mt-6">—</span>
                            <div class="flex-1">
                                <label class="text-xs text-gray-500 mb-1 block">Max ($)</label>
                                <input type="number" value="500" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                        
                        <!-- Quick Price Ranges -->
                        <div class="flex flex-wrap gap-2 mt-4">
                            <button class="px-3 py-1 text-sm border rounded-full hover:border-indigo-600 hover:text-indigo-600 transition">Under $50</button>
                            <button class="px-3 py-1 text-sm border rounded-full hover:border-indigo-600 hover:text-indigo-600 transition">$50 - $100</button>
                            <button class="px-3 py-1 text-sm border rounded-full hover:border-indigo-600 hover:text-indigo-600 transition">$100 - $200</button>
                            <button class="px-3 py-1 text-sm border rounded-full hover:border-indigo-600 hover:text-indigo-600 transition">$200+</button>
                        </div>
                    </div>

                    <!-- ===== COLOR FILTER ===== -->
                    <div class="border-b pb-6">
                        <h3 class="text-md font-semibold text-gray-900 mb-3">Color</h3>
                        <div class="flex flex-wrap gap-3">
                            <button class="w-8 h-8 bg-black rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600 ring-2 ring-offset-2 ring-transparent"></button>
                            <button class="w-8 h-8 bg-white rounded-full border-2 border-gray-300 hover:border-gray-400 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-red-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-blue-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-green-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-yellow-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-purple-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-pink-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-gray-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                            <button class="w-8 h-8 bg-indigo-500 rounded-full border-2 border-transparent hover:border-gray-300 focus:border-indigo-600"></button>
                        </div>
                    </div>

                    <!-- ===== SIZE FILTER ===== -->
                    <div class="border-b pb-6">
                        <h3 class="text-md font-semibold text-gray-900 mb-3">Size</h3>
                        <div class="flex flex-wrap gap-2">
                            <button class="px-4 py-2 text-sm border rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">XS</button>
                            <button class="px-4 py-2 text-sm border rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">S</button>
                            <button class="px-4 py-2 text-sm border rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">M</button>
                            <button class="px-4 py-2 text-sm border rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">L</button>
                            <button class="px-4 py-2 text-sm border rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">XL</button>
                            <button class="px-4 py-2 text-sm border rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">XXL</button>
                            <button class="px-4 py-2 text-sm border rounded-lg hover:border-indigo-600 hover:text-indigo-600 transition">3XL</button>
                        </div>
                    </div>

                    <!-- ===== RATING FILTER ===== -->
                    <div class="border-b pb-6">
                        <h3 class="text-md font-semibold text-gray-900 mb-3">Customer Rating</h3>
                        <div class="space-y-2">
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                                <span class="ml-3 flex items-center">
                                    <span class="flex text-yellow-400">
                                        ★★★★★
                                    </span>
                                    <span class="text-sm text-gray-600 ml-2">5 Star</span>
                                </span>
                                <span class="ml-auto text-sm text-gray-400">(567)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                                <span class="ml-3 flex items-center">
                                    <span class="flex text-yellow-400">
                                        ★★★★☆
                                    </span>
                                    <span class="text-sm text-gray-600 ml-2">4 Star & Up</span>
                                </span>
                                <span class="ml-auto text-sm text-gray-400">(1,234)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                                <span class="ml-3 flex items-center">
                                    <span class="flex text-yellow-400">
                                        ★★★☆☆
                                    </span>
                                    <span class="text-sm text-gray-600 ml-2">3 Star & Up</span>
                                </span>
                                <span class="ml-auto text-sm text-gray-400">(1,890)</span>
                            </label>
                        </div>
                    </div>

                    <!-- ===== DISCOUNT FILTER ===== -->
                    <div class="border-b pb-6">
                        <h3 class="text-md font-semibold text-gray-900 mb-3">Discount</h3>
                        <div class="space-y-2">
                            <label class="flex items-center group cursor-pointer">
                                <input type="radio" name="discount" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">10% and above</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="radio" name="discount" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">25% and above</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="radio" name="discount" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">50% and above</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="radio" name="discount" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">70% and above</span>
                            </label>
                        </div>
                    </div>

                    <!-- ===== AVAILABILITY ===== -->
                    <div>
                        <h3 class="text-md font-semibold text-gray-900 mb-3">Availability</h3>
                        <div class="space-y-2">
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">In Stock</span>
                                <span class="ml-auto text-sm text-green-600">(2,156)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Out of Stock</span>
                                <span class="ml-auto text-sm text-gray-400">(189)</span>
                            </label>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                                <span class="ml-3 text-gray-600 group-hover:text-gray-900">Pre-order</span>
                                <span class="ml-auto text-sm text-purple-600">(45)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Apply Filters Button -->
                    <button class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-indigo-700 transition mt-4">
                        Apply Filters
                    </button>
                </div>
            </aside>

            <!-- ========== PRODUCT GRID (RIGHT) ========== -->
            <main class="flex-1">
                <!-- Toolbar (Sorting, View Options) -->
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600">Sort by:</span>
                        <select class="border-none focus:ring-0 text-indigo-600 font-medium cursor-pointer">
                            <option>Featured</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Best Selling</option>
                            <option>Newest</option>
                            <option>Customer Rating</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600">Showing 1-12 of 2,345 results</span>
                        <div class="flex gap-1 border-l pl-4">
                            <button class="p-2 text-gray-400 hover:text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                            </button>
                            <button class="p-2 text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <!-- Product Card 1 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-3 right-3 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">-30%</div>
                            <button class="absolute top-3 left-3 bg-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition hover:bg-red-500 hover:text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Zara</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Floral Print Dress</h3>
                            <p class="text-sm text-gray-600 mb-3">Summer collection, lightweight</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$45.99</span>
                                    <span class="text-sm text-gray-400 line-through ml-2">$65.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 2 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1503341504253-dff4815485f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-3 left-3 bg-green-500 text-white px-2 py-1 rounded text-xs font-semibold">New</div>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">H&M</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★★
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Classic Denim Jacket</h3>
                            <p class="text-sm text-gray-600 mb-3">Oversized fit, vintage wash</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$79.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 3 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1441984904996-138cfee06d6f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Mango</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Slim Fit Trousers</h3>
                            <p class="text-sm text-gray-600 mb-3">Tailored fit, premium fabric</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$59.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 4 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-3 right-3 bg-yellow-500 text-white px-2 py-1 rounded text-xs font-semibold">Best Seller</div>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Gucci</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★★
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Silk Blouse</h3>
                            <p class="text-sm text-gray-600 mb-3">Elegant design, pure silk</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$189.99</span>
                                    <span class="text-sm text-gray-400 line-through ml-2">$249.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 5 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Prada</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Leather Handbag</h3>
                            <p class="text-sm text-gray-600 mb-3">Genuine leather, gold hardware</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$299.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 6 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1503341504253-dff4815485f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Nike</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Running Sneakers</h3>
                            <p class="text-sm text-gray-600 mb-3">Air Max technology</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$129.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 7 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1544022613-e87ca75a784a?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-3 left-3 bg-purple-500 text-white px-2 py-1 rounded text-xs font-semibold">Limited</div>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Louis Vuitton</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★★
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Designer Sunglasses</h3>
                            <p class="text-sm text-gray-600 mb-3">UV protection, premium frames</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$349.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 8 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Adidas</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Athletic Leggings</h3>
                            <p class="text-sm text-gray-600 mb-3">High-waisted, moisture-wicking</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$49.99</span>
                                    <span class="text-sm text-gray-400 line-through ml-2">$69.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 9 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-3 right-3 bg-orange-500 text-white px-2 py-1 rounded text-xs font-semibold">Sale</div>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Chanel</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★★
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Cashmere Sweater</h3>
                            <p class="text-sm text-gray-600 mb-3">Luxury knit, winter collection</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$299.99</span>
                                    <span class="text-sm text-gray-400 line-through ml-2">$399.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 10 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Supreme</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Streetwear Hoodie</h3>
                            <p class="text-sm text-gray-600 mb-3">Boxy fit, premium cotton</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$149.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 11 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1582582494363-56c690e9a0d2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-3 left-3 bg-blue-500 text-white px-2 py-1 rounded text-xs font-semibold">Trending</div>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Balenciaga</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Designer Boots</h3>
                            <p class="text-sm text-gray-600 mb-3">Chunky sole, leather upper</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$499.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 12 -->
                    <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden h-64">
                            <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                                 alt="Product" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-indigo-600 font-semibold">Uniqlo</span>
                                <div class="flex text-yellow-400 text-sm">
                                    ★★★★☆
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">Merino Wool Cardigan</h3>
                            <p class="text-sm text-gray-600 mb-3">Ultra-soft, temperature control</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">$89.99</span>
                                    <span class="text-sm text-gray-400 line-through ml-2">$119.99</span>
                                </div>
                                <button class="bg-indigo-600 text-white p-2 rounded-lg hover:bg-indigo-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="flex justify-center mt-12">
                    <nav class="flex items-center gap-2">
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-lg border hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-lg bg-indigo-600 text-white">1</a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-lg border hover:bg-indigo-600 hover:text-white transition">2</a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-lg border hover:bg-indigo-600 hover:text-white transition">3</a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-lg border hover:bg-indigo-600 hover:text-white transition">4</a>
                        <span class="w-10 h-10 flex items-center justify-center">...</span>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-lg border hover:bg-indigo-600 hover:text-white transition">12</a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-lg border hover:bg-indigo-600 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </nav>
                </div>
            </main>
        </div>
    </div>
</div>

<!-- Mobile Filter Toggle Script -->
<script>
function toggleFilters() {
    const sidebar = document.getElementById('filterSidebar');
    sidebar.classList.toggle('hidden');
}
</script>

<!-- Add this to make sidebar responsive -->
<style>
@media (max-width: 1023px) {
    #filterSidebar {
        display: none;
    }
    #filterSidebar:not(.hidden) {
        display: block;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1000;
        overflow-y: auto;
        margin: 0;
        border-radius: 0;
    }
}
</style>
@include('includes.footer')
