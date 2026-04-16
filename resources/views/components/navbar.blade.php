<!-- resources/views/components/navigation.blade.php -->
<nav class="w-full z-50 fixed top-0  max-w-[480px] ">
  <div class="navbar bg-white shadow-lg font-black">
    <div class="flex-1 gap-1">
      @if (Route::currentRouteName() !== 'store-menus' && Route::currentRouteName() !== 'store-list')
      <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
        <div class="w-10 rounded-full">
          <img alt="Tailwind CSS Navbar component" src="{{ asset('storage/' . $settings->logo) }}" />
        </div>
      </div>
      <p class="text-lg font-black" style="font-family: poppins; color: black;">{{$settings->brand_name}}</p>
      @else
      <div class="flex items-center ml-2">
        <button onclick="history.back()"
          class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-{{ $settings->theme_color }}-500 to-{{ $settings->theme_color }}-800 text-white shadow-lg rounded-full">
          <i class="fa fa-arrow-left"></i>
        </button>
      </div>
      @endif
    </div>
    <div class="flex-none">
      {{-- cart button --}}

      @if (Route::currentRouteName() === 'store-menus')
      <div class="relative right-3" id="cart-button">
        <button onclick="cartButton()"
          class=" flex items-center justify-center w-10 h-10 bg-gradient-to-r from-{{ $settings->theme_color }}-500 to-{{ $settings->theme_color }}-800 text-white shadow-lg rounded-full">
          <i class="fa fa-cart-shopping"></i>
          <span id="cart-count"
            class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-4 h-4 text-xs flex items-center justify-center">0</span>
        </button>
      </div>
      @endif

      @if (Route::currentRouteName() !== 'store-menus')
      {{-- <div class="dropdown dropdown-end">
        <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
          <div class="w-10 rounded-full">
            <img alt="Tailwind CSS Navbar component"
              src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
          </div>
        </div>
        <ul tabindex="0" class="menu menu-sm bg-gray-100 text-black dropdown-content rounded-box z-[1] mt-3 w-52 p-2 shadow">
          <li>
            <a class="justify-between">
              Profile
              <span class="badge bg-{{$settings->theme_color}}-400 text-black text-xs">Penting</span>
            </a>
          </li>
          <li class="text-red-500"><a>Logout</a></li>
        </ul>
      </div> --}}
    </div>
  </div>
  @endif

</nav>
<!-- Bottom Navigation -->
<nav class="fixed bottom-4 px-4 left-1/2 -translate-x-1/2 w-full max-w-[480px]  h-[70px] z-50">
  <div class="grid grid-cols-4 h-full rounded-full shadow-lg px-2 bg-white">
    <a href="/"
      class="flex flex-col items-center justify-center text-{{$settings->theme_color}}-600 hover:text-{{$settings->theme_color}}-700 transition-colors">
      <i class="icon-[mdi--food] text-3xl mb-0.5"></i>
      <span class="text-xs">Makanan</span>
    </a>
    <a href="/barang"
      class="flex flex-col items-center justify-center text-{{$settings->theme_color}}-600 hover:text-{{$settings->theme_color}}-700  transition-colors">
      <i class="bi bi-box-seam-fill text-2xl mb-0.5"></i>
      <span class="text-xs">Barang</span>
    </a>
    <a href="/berpergian"
      class="flex flex-col items-center justify-center text-{{$settings->theme_color}}-600 hover:text-{{$settings->theme_color}}-700 transition-colors">
      <span class="icon-[fontisto--motorcycle] text-3xl"></span>
      <span class="text-xs mt-1">Berpergian</span>
    </a>
    <a href="/driver"
      class="flex flex-col items-center justify-center text-{{$settings->theme_color}}-600 hover:text-{{$settings->theme_color}}-700 transition-colors">
      <i class="bi bi-geo-fill text-2xl mb-0.5"></i>
      <span class="text-xs">Driver</span>
    </a>
  </div>
</nav>