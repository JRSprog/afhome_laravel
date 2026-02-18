<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AF Home - Home Furniture & Decor Collections</title>
  <!-- Tailwind via CDN (v3) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Optional: a touch of extra spacing & icons via font-awesome (clean, no mandatory icons, but adds realism) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

  <!-- Mobile Sidebar Overlay -->
  <div id="mobile-sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

  <!-- Mobile Sidebar -->
  <div id="mobile-sidebar" class="fixed left-0 top-0 h-full w-80 bg-white shadow-2xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden">
    <!-- Sidebar Header -->
    <div class="bg-[#0AC4E0] p-4 flex items-center justify-between">
      <h2 class="text-white text-lg font-bold">AF HOME</h2>
      <button id="close-sidebar" class="text-white hover:text-orange-300 transition">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>

    <!-- Sidebar Content -->
    <div class="p-4 overflow-y-auto h-full pb-20">
      <!-- Navigation Menu -->
      <nav class="space-y-2">
        <a href="" class="block py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium">
          <i class="fas fa-home mr-3"></i>Home
        </a>

        <!-- Shop Category -->
        <div class="space-y-1">
          <div class="flex items-center justify-between py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium cursor-pointer" onclick="toggleMobileSubmenu('shop-category')">
            <span><i class="fas fa-shopping-bag mr-3"></i>Shop Category</span>
            <i class="fas fa-chevron-down text-sm transition" id="shop-category-icon"></i>
          </div>
          <div id="shop-category-submenu" class="ml-8 space-y-1 hidden">
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Home & Living</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Appliances</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Home Essentials</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">AF Properties</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Car & Motorcycles</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Services</a>
          </div>
        </div>

        <!-- Shop by Room -->
        <div class="space-y-1">
          <div class="flex items-center justify-between py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium cursor-pointer" onclick="toggleMobileSubmenu('shop-room')">
            <span><i class="fas fa-door-open mr-3"></i>Shop by Room</span>
            <i class="fas fa-chevron-down text-sm transition" id="shop-room-icon"></i>
          </div>
          <div id="shop-room-submenu" class="ml-8 space-y-1 hidden">
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Bedroom</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Kitchen</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Living Room</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Dining</a>
          </div>
        </div>

        <!-- Shop by Brand -->
        <div class="space-y-1">
          <div class="flex items-center justify-between py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium cursor-pointer" onclick="toggleMobileSubmenu('shop-brand')">
            <span><i class="fas fa-tag mr-3"></i>Shop by Brand</span>
            <i class="fas fa-chevron-down text-sm transition" id="shop-brand-icon"></i>
          </div>
          <div id="shop-brand-submenu" class="ml-8 space-y-1 hidden">
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Affordahome</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Astro Foam</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Furnigo</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Easy Space</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">View All Brands</a>
          </div>
        </div>

        <a href="#" class="block py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium">
          <i class="fas fa-tools mr-3"></i>Assembly Guides
        </a>

        <a href="#" class="block py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium">
          <i class="fas fa-paint-roller mr-3"></i>Interior Services
        </a>

        <!-- Media -->
        <div class="space-y-1">
          <div class="flex items-center justify-between py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium cursor-pointer" onclick="toggleMobileSubmenu('media')">
            <span><i class="fas fa-photo-video mr-3"></i>Media</span>
            <i class="fas fa-chevron-down text-sm transition" id="media-icon"></i>
          </div>
          <div id="media-submenu" class="ml-8 space-y-1 hidden">
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Photo Gallery</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Video Gallery</a>
            <a href="#" class="block py-2 px-4 text-gray-600 hover:text-[#0AC4E0] transition">Blogs</a>
          </div>
        </div>
      </nav>

      <!-- Account Section -->
      <div class="mt-8 pt-6 border-t border-gray-200">
        <a href="#" class="block py-3 px-4 text-gray-800 hover:bg-[#0AC4E0] hover:text-white rounded-lg transition font-medium">
          <i class="fas fa-user mr-3"></i>Sign In / Register
        </a>
      </div>
    </div>
  </div>
    <!-- top banner (promo) -->
    <div class="bg-[#0AC4E0] text-white text-base py-3 text-center font-medium">
     <marquee behavior="scroll" direction="left" scrollamount="7">
       <span class="font-bold">🎉 Limited Time Offer!</span> Use code <span class="bg-orange-400 text-white px-3 py-1 rounded font-bold">AFHOME15</span> for 15% OFF on home essentials! 🏡
     </marquee>
    </div>

    <!-- main header row -->
    <div class="container mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
      
      <!-- logo + mobile menu toggle -->
      <div class="flex items-center gap-4">
        <button id="mobile-menu-btn" class="lg:hidden text-[#0AC4E0] hover:text-orange-400 focus:outline-none transition">
          <i class="fas fa-bars text-3xl"></i>
        </button>
        <img src="<?php echo asset('images/af_home_logo.png'); ?>" alt="AF Home Logo" class="h-8 w-auto">
      </div>

      <!-- right icons: account, wishlist, cart -->
      <div class="flex items-center gap-2 sm:gap-5 text-[#0AC4E0]">
        <!-- account -->
        <a href="#" class="p-2 hover:text-orange-400 relative group hidden sm:block transition">
          <i class="far fa-user-circle text-2xl"></i> Sign In/Register
          <span class="absolute -bottom-2 right-0 text-[10px] font-medium opacity-0 group-hover:opacity-100 transition whitespace-nowrap">Account</span>
        </a>
      </div>
    </div>

    <!-- navigation menu (desktop) -->
    <nav class="border-t-2 border-gray-100 hidden lg:block">
      <div class="container mx-auto px-4">
        <ul class="flex items-center gap-1 text-base font-semibold text-gray-700">
          <li><a href="{{ route('home') }}" class="block py-3 px-4 border-b-4 border-transparent hover:border-[#0AC4E0] hover:text-[#0AC4E0] transition duration-200">Home</a></li>
          
          <!-- Shop Category -->
          <li class="group relative">
            <a href="#" class="inline-flex items-center gap-2 py-3 px-4 border-b-4 border-transparent hover:border-[#0AC4E0] hover:text-[#0AC4E0] transition duration-200">
              Shop Category <i class="fas fa-chevron-down text-xs group-hover:rotate-180 transition"></i>
            </a>
            <div class="absolute left-0 top-full w-96 bg-white shadow-xl rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-20 grid grid-cols-3 gap-4 p-6">
              <div>
                <h4 class="font-bold text-[#0AC4E0] mb-3 text-base">🏠 Home Living</h4>
                <ul class="space-y-2 text-sm">
                  <li><a href="#" class="hover:text-orange-400 transition">Home & Living</a></li>
                  <li><a href="#" class="hover:text-orange-400 transition">Appliances</a></li>
                  <li><a href="#" class="hover:text-orange-400 transition">Home Essentials</a></li>
                  <li><a href="#" class="hover:text-orange-400 transition">AF Properties</a></li>
                </ul>
              </div>
              <div>
                <h4 class="font-bold text-[#0AC4E0] mb-3 text-base">🚗 Others</h4>
                <ul class="space-y-2 text-sm">
                  <li><a href="#" class="hover:text-orange-400 transition">Car & Motorcycles</a></li>
                  <li><a href="#" class="hover:text-orange-400 transition">Services</a></li>
                </ul>
              </div>
              <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-3 rounded-lg col-span-1">
                <p class="text-sm text-orange-600 font-semibold">✨ Exclusive Deals</p>
                <p class="text-xs text-gray-600 mt-1">Browse our best-selling categories</p>
              </div>
            </div>
          </li>

          <!-- Shop by Room -->
          <li class="group relative">
            <a href="#" class="inline-flex items-center gap-2 py-3 px-4 border-b-4 border-transparent hover:border-[#0AC4E0] hover:text-[#0AC4E0] transition duration-200">
              Shop by Room <i class="fas fa-chevron-down text-xs group-hover:rotate-180 transition"></i>
            </a>
            <div class="absolute left-0 top-full w-96 bg-white shadow-xl rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-20 p-6">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <h4 class="font-bold text-[#0AC4E0] mb-2 text-base">🛏️ Bedroom</h4>
                  <ul class="space-y-1 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">Beds</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Mattresses</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Dressers</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Nightstands</a></li>
                  </ul>
                </div>
                <div>
                  <h4 class="font-bold text-[#0AC4E0] mb-2 text-base">🍳 Kitchen</h4>
                  <ul class="space-y-1 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">Cookware</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Appliances</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Utensils</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Storage</a></li>
                  </ul>
                </div>
                <div>
                  <h4 class="font-bold text-[#0AC4E0] mb-2 text-base">🛋️ Living Room</h4>
                  <ul class="space-y-1 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">Sofas</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Coffee Tables</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">TV Racks</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Chairs</a></li>
                  </ul>
                </div>
                <div>
                  <h4 class="font-bold text-[#0AC4E0] mb-2 text-base">🍽️ Dining</h4>
                  <ul class="space-y-1 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">Dining Tables</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Dining Chairs</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Dining Sets</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </li>

          <!-- Shop by Brand -->
          <li class="group relative">
            <a href="#" class="inline-flex items-center gap-2 py-3 px-4 border-b-4 border-transparent hover:border-[#0AC4E0] hover:text-[#0AC4E0] transition duration-200">
              Shop by Brand <i class="fas fa-chevron-down text-xs group-hover:rotate-180 transition"></i>
            </a>
            <div class="absolute left-0 top-full w-96 bg-white shadow-xl rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-20 p-6">
              <!-- Brand Search -->
              <div class="mb-4">
                <div class="relative">
                  <input type="text" placeholder="Search brands here..." 
                         class="w-full border-2 border-[#0AC4E0] rounded-lg py-2 pl-4 pr-10 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400 outline-none transition">
                  <button class="absolute right-2 top-1/2 -translate-y-1/2 text-[#0AC4E0] hover:text-orange-400 transition">
                    <i class="fas fa-search text-sm"></i>
                  </button>
                </div>
              </div>

              <div class="grid grid-cols-3 gap-4">
                <!-- Brands Section -->
                <div>
                  <h4 class="font-bold text-[#0AC4E0] mb-3 text-base">🏷️ Popular Brands</h4>
                  <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">Affordahome</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Astro Foam</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Mr. Chuck</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">OSFE Cookware</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Modia Italia</a></li>
                  </ul>
                </div>

                <!-- Furniture Brands -->
                <div>
                  <h4 class="font-bold text-[#0AC4E0] mb-3 text-base">🪑 Furniture Brands</h4>
                  <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">Furnigo</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Easy Space</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Noble Home</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Cloud Press</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">ProDesk Design</a></li>
                  </ul>
                </div>

                <!-- Product Categories -->
                <div>
                  <h4 class="font-bold text-[#0AC4E0] mb-3 text-base">📦 Categories</h4>
                  <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-orange-400 transition">TV Racks</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Car Accessories</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Kitchen Appliances</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Bedroom Sets</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Office Furniture</a></li>
                  </ul>
                </div>
              </div>
              <a href="#" class="mt-4 block text-center bg-gradient-to-r from-[#0AC4E0] to-orange-400 text-white text-sm font-bold py-3 rounded hover:shadow-lg transition">View All Brands & Categories</a>
            </div>
          </li>

          <li><a href="#" class="block py-3 px-4 border-b-4 border-transparent hover:border-[#0AC4E0] hover:text-[#0AC4E0] transition duration-200">Assembly Guides</a></li>
          <li><a href="#" class="block py-3 px-4 border-b-4 border-transparent hover:border-[#0AC4E0] hover:text-[#0AC4E0] transition duration-200">Interior Services</a></li>
          
          <!-- Media -->
          <li class="group relative">
            <a href="#" class="inline-flex items-center gap-2 py-3 px-4 border-b-4 border-transparent hover:border-orange-400 hover:text-orange-400 transition duration-200">
              Media <i class="fas fa-chevron-down text-xs group-hover:rotate-180 transition"></i>
            </a>
            <div class="absolute left-0 top-full w-48 bg-white shadow-xl rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-20 p-4">
              <ul class="space-y-2 text-sm">
                <li><a href="#" class="hover:text-orange-400 transition flex items-center gap-2"><i class="fas fa-images text-[#0AC4E0]"></i> Photo Gallery</a></li>
                <li><a href="#" class="hover:text-orange-400 transition flex items-center gap-2"><i class="fas fa-video text-[#0AC4E0]"></i> Video Gallery</a></li>
                <li><a href="#" class="hover:text-orange-400 transition flex items-center gap-2"><i class="fas fa-blog text-[#0AC4E0]"></i> Blogs</a></li>
              </ul>
            </div>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- JavaScript for Mobile Sidebar -->
  <script>
    // Mobile sidebar functionality
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const mobileSidebarOverlay = document.getElementById('mobile-sidebar-overlay');
    const closeSidebarBtn = document.getElementById('close-sidebar');

    // Open sidebar
    mobileMenuBtn.addEventListener('click', () => {
      mobileSidebar.classList.remove('-translate-x-full');
      mobileSidebarOverlay.classList.remove('hidden');
      document.body.style.overflow = 'hidden'; // Prevent background scrolling
    });

    // Close sidebar
    const closeSidebar = () => {
      mobileSidebar.classList.add('-translate-x-full');
      mobileSidebarOverlay.classList.add('hidden');
      document.body.style.overflow = 'auto'; // Restore scrolling
    };

    closeSidebarBtn.addEventListener('click', closeSidebar);
    mobileSidebarOverlay.addEventListener('click', closeSidebar);

    // Toggle mobile submenus
    function toggleMobileSubmenu(menuId) {
      const submenu = document.getElementById(menuId + '-submenu');
      const icon = document.getElementById(menuId + '-icon');
      
      if (submenu.classList.contains('hidden')) {
        submenu.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
      } else {
        submenu.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
      }
    }

    // Close sidebar when clicking on menu items (optional)
    const menuLinks = mobileSidebar.querySelectorAll('a');
    menuLinks.forEach(link => {
      link.addEventListener('click', () => {
        // Optional: close sidebar after clicking a link
        // closeSidebar();
      });
    });
  </script>

 