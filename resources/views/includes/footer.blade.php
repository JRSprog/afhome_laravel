 <!-- ========== E‑COMMERCE FOOTER ========== -->
  <footer class="bg-white text-gray-800 text-sm">
    <!-- newsletter / cta -->
    <div class="bg-[#0AC4E0]">
      <div class="container mx-auto px-4 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <i class="fas fa-envelope-open-text text-orange-300 text-xl"></i>
          <span class="font-medium text-white">Get 10% off — subscribe to our newsletter</span>
        </div>
        <div class="flex w-full md:w-auto max-w-md">
          <input type="email" placeholder="Your email address" 
                 class="flex-grow px-4 py-2 rounded-l-md bg-white border border-orange-300 text-gray-900 placeholder-gray-500 focus:ring-1 focus:ring-orange-400 outline-none">
          <button class="bg-orange-400 hover:bg-orange-500 text-white px-6 py-2 rounded-r-md font-medium transition">Subscribe</button>
        </div>
      </div>
    </div>

    <!-- main footer columns -->
    <div class="container mx-auto px-4 py-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8">
      
      <!-- column 1: logo & about -->
      <div class="lg:col-span-1">
        <img src="<?php echo asset('images/af_home_logo.png'); ?>" alt="AF Home Logo" class="h-8 w-auto">
        <p class="mt-3 text-gray-600 text-xs leading-relaxed">
          Your one-stop destination for modern home solutions. Quality products and accessories for every room.
        </p>
        <div class="flex gap-3 mt-4">
          <a href="#" class="text-[#0AC4E0] hover:text-orange-400 text-lg"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-[#0AC4E0] hover:text-orange-400 text-lg"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-[#0AC4E0] hover:text-orange-400 text-lg"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-[#0AC4E0] hover:text-orange-400 text-lg"><i class="fab fa-pinterest"></i></a>
        </div>
      </div>

      <!-- column 2: shop -->
      <div>
        <h3 class="text-[#0AC4E0] font-semibold uppercase tracking-wider text-xs mb-4">Informations</h3>
        <ul class="space-y-2 text-gray-600">
          <li><a href="#" class="hover:text-orange-400 transition">About us</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Privacy Policy</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Terms and Conditions</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Income Disclaimer</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Cookie Policy</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Rewards and Commissions</a></li>
        </ul>
      </div>

      <!-- column 3: support -->
      <div>
        <h3 class="text-[#0AC4E0] font-semibold uppercase tracking-wider text-xs mb-4">Support</h3>
        <ul class="space-y-2 text-gray-600">
          <li><a href="#" class="hover:text-orange-400 transition">Contact us</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">FAQs</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Shipping & returns</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Size guide</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Gift cards</a></li>
        </ul>
      </div>

      <!-- column 4: company -->
      <div>
        <h3 class="text-[#0AC4E0] font-semibold uppercase tracking-wider text-xs mb-4">Company</h3>
        <ul class="space-y-2 text-gray-600">
          <li><a href="#" class="hover:text-orange-400 transition">About us</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Careers</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Sustainability</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Affiliates</a></li>
          <li><a href="#" class="hover:text-orange-400 transition">Press</a></li>
        </ul>
      </div>

      <!-- column 5: legal / download app (example) -->
      <div>
        <h3 class="text-[#0AC4E0] font-semibold uppercase tracking-wider text-xs mb-4">Get the app</h3>
        <div class="space-y-2">
          <a href="#" class="flex items-center gap-2 bg-[#0AC4E0] hover:bg-orange-400 px-3 py-2 rounded-md transition">
            <i class="fab fa-apple text-xl text-white"></i>
            <div class="text-left">
              <div class="text-[10px] text-white">Download on the</div>
              <div class="text-xs font-medium text-white">App Store</div>
            </div>
          </a>
          <a href="#" class="flex items-center gap-2 bg-[#0AC4E0] hover:bg-orange-400 px-3 py-2 rounded-md transition">
            <i class="fab fa-google-play text-xl text-white"></i>
            <div class="text-left">
              <div class="text-[10px] text-white">GET IT ON</div>
              <div class="text-xs font-medium text-white">Google Play</div>
            </div>
          </a>
        </div>
        <div class="mt-4 text-xs text-gray-600">
          <i class="far fa-credit-card mr-1"></i> Secure payment
        </div>
      </div>
    </div>

    <!-- bottom footer: payment icons, copyright, etc -->
    <div class="bg-[#0AC4E0] py-5">
      <div class="container mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white">
        <div class="flex flex-wrap items-center gap-3 justify-center">
          <span>© 2025 AF Home, Inc.</span>
          <span class="w-0.5 h-3 bg-orange-300 hidden sm:inline"></span>
          <a href="#" class="hover:text-orange-300">Privacy</a>
          <span>·</span>
          <a href="#" class="hover:text-orange-300">Terms</a>
          <span>·</span>
          <a href="#" class="hover:text-orange-300">Cookies</a>
        </div>
        <div class="flex gap-2 text-xl">
          <i class="fab fa-cc-visa"></i>
          <i class="fab fa-cc-mastercard"></i>
          <i class="fab fa-cc-amex"></i>
          <i class="fab fa-cc-paypal"></i>
          <i class="fab fa-cc-apple-pay"></i>
        </div>
      </div>
    </div>
  </footer>

  <!-- tiny note: the header & footer are fully built with Tailwind utility classes -->
</body>
</html>