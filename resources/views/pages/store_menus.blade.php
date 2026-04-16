@extends('layout.app')

@section('content')
    <div class="bg-gradient-to-b from-{{ $settings->theme_color }}-200 to-white" id="home">
        @include('components.navbar')
        <section class="py-10">
            <div class="max-w-7xl mx-auto px-4 py-12">
                <div class="grid grid-cols-1 gap-8 md:gap-12 items-center">
                    <div class="relative mt-8 md:mt-0">
                        <!-- Skeleton loader for main image -->
                        <div class="w-full rounded-3xl animate-pulse bg-gray-200 aspect-[16/9]" id="skeleton-hero"></div>

                        <img src="{{ asset('storage/' . $stores->foto_toko) }}" alt="Featured Dish"
                            class="w-full  rounded-3xl opacity-0 transition-opacity duration-500" loading="lazy"
                            onload="this.classList.remove('opacity-0'); document.getElementById('skeleton-hero').style.display='none';">
                    </div>
                    <div class="space-y-6  text-center ">
                        <h1 class="text-3xl font-bold text-gray-900 leading-tight font-display">
                            {{ $stores->nama_toko }}
                        </h1>
                        <p class="text-base  text-gray-600">
                            {{ $stores->deskripsi_toko }}
                        </p>
                        <div
                            class="flex flex-colitems-center justify-center space-y-4 ">
                            <a href="#menu"
                                class="w-full inline-flex items-center justify-center bg-{{ $settings->theme_color }}-600 text-white px-6 py-3 rounded-full hover:bg-{{ $settings->theme_color }}-700 transition-colors">
                                Lihat Menu
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a href="https://wa.me/{{ $settings->no_whatsapp }}" target="_blank"
                                class="w-full  inline-flex items-center justify-center text-{{ $settings->theme_color }}-600 hover:text-{{ $settings->theme_color }}-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M22.92 17.37l-3.28-3.28a2.15 2.15 0 00-1.67-.62c-.62.07-1.23.38-1.69.85l-1.4 1.39a15.47 15.47 0 01-6.45-6.44l1.4-1.4c.47-.46.78-1.07.85-1.68.06-.61-.14-1.21-.62-1.68L6.64 1.08c-.45-.45-1.1-.65-1.73-.56-.64.1-1.22.45-1.64.96L1.45 3.32c-.44.52-.68 1.18-.69 1.87C.64 9.9 2.56 14.5 6.32 18.26c3.77 3.77 8.37 5.68 13.07 5.23.7-.06 1.36-.3 1.88-.73l1.83-1.83c.52-.43.86-1 .96-1.65.1-.63-.1-1.28-.55-1.73z" />
                                </svg>
                                Hubungi Kami
                            </a>
                        </div>
                        <div class="grid grid-cols-2 gap-6 max-w-xs mx-auto">
                        </div>
                    </div>
                   
                </div>
            </div>
        </section>
    </div>


    <!-- Menu Categories -->
    <section class="py-16  bg-white" id="menu">
        <div class="max-w-7xl mx-auto px-4 ">
            <h2 class="text-3xl font-bold text-gray-900 mb-8  text-center font-display">Menu Kami</h2>

            <!-- Navigation Tabs -->
        <div class="mt-5 px-2.5 overflow-x-auto hide-scrollbar">
            <div class="flex gap-2.5 pb-2.5 whitespace-nowrap">
                @foreach($categories as $item)
                    <button 
                            data-category="{{ $item }}"
                            class="category-btn px-6 py-2 rounded-full transition-colors duration-300 {{ $item === 'Semua' ? 'bg-' . $settings->theme_color . '-600 text-white' : 'bg-' . $settings->theme_color . '-50 text-' . $settings->theme_color . '-600 hover:bg-' . $settings->theme_color . '-100' }}">
                        {{$item}}
                    </button>
                @endforeach
                
            </div>
        </div>

            <div class="grid grid-cols-2  gap-3 md:gap-8">
                @foreach ($menuItems as $menu)
                    <div class="menu-item bg-white rounded-3xl shadow-lg overflow-hidden group hover:shadow-xl transition-shadow relative pb-16"
                        data-category="{{ $menu->category }}">
                        <!-- Skeleton loader for image -->
                        <div class="w-full h-48 animate-pulse bg-gray-200" id="skeleton-{{ $menu->id }}"></div>

                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                            class="w-full h-48 object-cover opacity-0 absolute top-0 left-0 transition-opacity duration-300"
                            loading="lazy"
                            onload="this.classList.remove('opacity-0'); this.style.position='relative'; document.getElementById('skeleton-{{ $menu->id }}').style.display='none';">

                        <button
                            class="absolute right-3 top-3 bg-{{ $settings->theme_color }}-600 text-white py-2 px-3 rounded-full hover:bg-{{ $settings->theme_color }}-700 transition-colors"
                            onclick="addToCart('{{ $menu->name }}', {{ $menu->price }}, '{{ asset('storage/' . $menu->image) }}')">
                            <i class="fas fa-shopping-cart"></i>
                        </button>

                        <div class="px-4 pt-4">
                            <div class="items-start mb-2">
                                <h3 class="text-md font-semibold text-gray-900">{{ $menu->name }}</h3>
                                <span class="text-lg text-{{ $settings->theme_color }}-600 font-bold hover:text-{{ $settings->theme_color }}-700">Rp
                                    {{ number_format($menu->price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <button onclick="detail('{{ $menu->name }}', {{ $menu->price }}, '{{ asset('storage/' . $menu->image) }}','{{ $menu->description }}')"
                                class="block w-full bg-{{ $settings->theme_color }}-600 text-white py-2 rounded-full hover:bg-{{ $settings->theme_color }}-700 transition-colors text-center">
                                Detail
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- Location Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4  lg:px-8">
            <div class="grid grid-cols-1  gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6 font-display">Lokasi Toko</h2>
                    <p class="text-gray-600 mb-8">
                        Kunjungi outlet kami untuk menikmati suasana dan pelayanan terbaik secara langsung
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-{{ $settings->theme_color }}-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-{{ $settings->theme_color }}-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Alamat</h3>
                                <p class="text-gray-600">{{ $stores->alamat_toko }}</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-{{ $settings->theme_color }}-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-{{ $settings->theme_color }}-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Jam Operasional</h3>
                                <p class="text-gray-600">{{ $settings->jam_operasional }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="h-96 bg-gray-200 rounded-3xl overflow-hidden">
                    <!-- Skeleton loader -->
                    <div class="w-full h-full animate-pulse bg-gray-200" id="map-skeleton"></div>

                    <iframe src="{{ $stores->link_alamat_gps }}" class="w-full h-full object-cover rounded-3xl opacity-0"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        onload="this.classList.remove('opacity-0'); document.getElementById('map-skeleton').style.display='none';">
                    </iframe>
                </div>
            </div>
        </section>

    @include('components.detail-menu')

    @include('components.cart')



    {{-- cart button --}}
    {{-- <div class="hidden" id="cart-button">
        <button onclick="cartButton()"
            class="fixed bottom-16 sm:bottom-20 right-2 flex items-center justify-center w-10 h-10 sm:w-14 sm:h-14 bg-gradient-to-r from-{{ $settings->theme_color }}-500 to-{{ $settings->theme_color }}-800 text-white shadow-lg rounded-full">
            <i class="fa fa-cart-shopping"></i>
            <span id="cart-count"
                class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-4 h-4 text-xs flex items-center justify-center">0</span>
        </button>
    </div> --}}

  

    <script>
     
        function cartButton() {
            const cart = document.getElementById('cart');
            cart.classList.toggle('show');
            document.body.style.overflow = cart.classList.contains('show') ? 'hidden' : '';
        }



        // Click outside to close
        document.addEventListener('click', function(event) {
            const cart = document.getElementById('cart');
            const cartContent = cart.querySelector('.w-full.max-w-xl');
            const cartButton = document.getElementById('cart-button');

            if (cart.classList.contains('show')) {
                if (!cartContent.contains(event.target) && !cartButton.contains(event.target)) {
                    closeCart();
                }
            }
        });

        // Stop propagation on cart content
        document.querySelector('.w-full.max-w-xl').addEventListener('click', function(event) {
            event.stopPropagation();
        });

        // Close on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeCart();
            }
        });

        // detail menu
        let detailMenu = [];

        function detail(name, price, image, description) {
            const modal = document.getElementById('detail-modal');       
            const modalContent = document.getElementById('content-modal');

            const detail = {
                name: name,
                price: price,
                image: image,
                description: description,
                quantity: 1
            };
            
            detailMenu.push(detail);
            detailMenu.forEach(item => {
            modalContent.innerHTML = `
                    <div class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                        <div class="sm:col-span-4 lg:col-span-5">
                            <div class=" overflow-hidden rounded-lg bg-gray-100">
                                <img src="${item.image}"
                                    alt="Interior of light green canvas bag with padded laptop sleeve and internal organization pouch."
                                    class="object-cover object-center">
                            </div>
                        </div>
                        <div class="sm:col-span-8 lg:col-span-7">
                            <h2 class="text-2xl font-bold text-gray-900 sm:pr-12">${item.name}</h2>

                            <section aria-labelledby="information-heading" class="mt-4">
                                <h3 id="information-heading" class="sr-only">Informasi Produk</h3>

                                <div class="flex items-center">
                                    <p class="text-lg text-gray-900 sm:text-xl">Rp ${item.price}</p>

                                    <div class="ml-4 border-l border-gray-300 pl-4">
                                        <h4 class="sr-only">Reviews</h4>
                                        <div class="flex items-center">
                                            <div class="flex items-center">
                                                <!-- Active: "text-yellow-400", Default: "text-gray-300" -->
                                                <svg class="text-yellow-400 h-5 w-5 flex-shrink-0" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <svg class="text-yellow-400 h-5 w-5 flex-shrink-0" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <svg class="text-yellow-400 h-5 w-5 flex-shrink-0" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <svg class="text-yellow-400 h-5 w-5 flex-shrink-0" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <svg class="text-gray-300 h-5 w-5 flex-shrink-0" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <p class="sr-only">3.9 out of 5 stars</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 flex items-center">
                                    <svg class="h-5 w-5 flex-shrink-0 text-green-500" viewBox="0 0 20 20"
                                        fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <p class="ml-2 font-medium text-gray-500">${item.description}</p>
                                </div>
                            </section>

                            <section aria-labelledby="options-heading" class="mt-6">
                                    <div class="mt-6">
                                        <button type="submit" onclick="addToCart('${item.name}', ${item.price}, '${item.image}')"
                                            class="flex w-full items-center justify-center rounded-md border border-transparent bg-{{ $settings->theme_color }}-600 px-8 py-3 text-base font-medium text-white hover:bg-{{ $settings->theme_color }}-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-50">Tambah Keranjang</button>
                                    </div>
                                    <div class="mt-6 text-center">
                                        <a href="#" class="group inline-flex text-base font-medium">
                                            <svg class="mr-2 h-6 w-6 flex-shrink-0 text-gray-400 group-hover:text-gray-500"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                            </svg>
                                            <span class="text-gray-500 group-hover:text-gray-700">Pengiriman Aman 100%</span>
                                        </a>
                                    </div>
                            </section>
                        </div>
                    </div> `;
                })
            // Tampilkan modal    
            modal.classList.remove('hidden');
        }


        // cart
        let cartItems = [];

        function addToCart(name, price, image) {
            const cartButton = document.getElementById('cart-button');
            cartButton.classList.remove('hidden');

            const item = {
                name: name,
                price: price,
                image: image,
                quantity: 1
            };

            const existingItem = cartItems.find(cartItem => cartItem.name === name);

            if (existingItem) {
                existingItem.quantity++;
            } else {
                cartItems.push(item);
            }

            updateCartCount();
            updateCartItems();

            // Memicu animasi bounce pada tombol keranjang
            const cartIcon = document.querySelector('#cart-button i');
            cartIcon.classList.add('cart-bounce');

            // Menghapus kelas animasi setelah animasi selesai
            setTimeout(() => {
                cartIcon.classList.remove('cart-bounce');
            }, 500);
        }

        function updateCartCount() {
            const cartCountElement = document.getElementById('cart-count');
            const totalItems = cartItems.reduce((total, item) => total + item.quantity, 0);
            cartCountElement.textContent = totalItems;
        }

        // Update the cartItems display to be more organized
        function updateCartItems() {
            const cartItemsContainer = document.getElementById('cartItems');
            const emptyCartContainer = document.getElementById('emptyCart');

            if (cartItems.length === 0) {
                cartItemsContainer.innerHTML = '';
                emptyCartContainer.style.display = 'block';
            } else {
                emptyCartContainer.style.display = 'none';
                cartItemsContainer.innerHTML = '';
                cartItems.forEach(item => {
                    const cartItem = document.createElement('div');
                    cartItem.classList.add('grid', 'grid-cols-3', 'items-start', 'gap-4');
                    cartItem.innerHTML = `
                        <div class="col-span-2 flex items-start gap-4">
                            <div class="w-20 h-20 shrink-0 bg-gray-100 rounded-xl overflow-hidden">
                                <img src="${item.image}" class="w-full h-full object-cover" />
                            </div>
                            <div class="flex flex-col">
                                <h3 class="text-base max-sm:text-sm font-bold text-gray-800">${item.name}</h3>
                                <button type="button" class="mt-6 font-semibold text-red-500 text-xs flex items-center gap-1 shrink-0" onclick="removeItem('${item.name}')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 fill-current inline" viewBox="0 0 24 24">
                                        <path d="M19 7a1 1 0 0 0-1 1v11.191A1.92 1.92 0 0 1 15.99 21H8.01A1.92 1.92 0 0 1 6 19.191V8a1 1 0 0 0-2 0v11.191A3.918 3.918 0 0 0 8.01 23h7.98A3.918 3.918 0 0 0 20 19.191V8a1 1 0 0 0-1-1Zm1-3h-4V2a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v2H4a1 1 0 0 0 0 2h16a1 1 0 0 0 0-2ZM10 4V3h4v1Z" data-original="#000000"></path>
                                        <path d="M11 17v-7a1 1 0 0 0-2 0v7a1 1 0 0 0 2 0Zm4 0v-7a1 1 0 0 0-2 0v7a1 1 0 0 0 2 0Z" data-original="#000000"></path>
                                    </svg>
                                    REMOVE
                                </button>
                            </div>
                        </div>
                        <div class="ml-auto">
                            <h4 class="text-lg max-sm:text-base font-bold text-gray-800">Rp ${item.price.toLocaleString('id-ID')}</h4>
                            <div class="mt-6 flex items-center">
                                <button type="button" class="px-2 py-1 border border-gray-300 text-gray-800 text-xs outline-none bg-transparent rounded-md" onclick="decreaseQuantity('${item.name}')">-</button>
                                <span class="mx-3 font-bold">${item.quantity}</span>
                                <button type="button" class="px-2 py-1 border border-gray-300 text-gray-800 text-xs outline-none bg-transparent rounded-md" onclick="increaseQuantity('${item.name}')">+</button>
                            </div>
                        </div>
                    `;
                    cartItemsContainer.appendChild(cartItem);
                });
            }

            updateSubtotal();
        }

        function updateSubtotal() {
            const subtotalElement = document.getElementById('subtotal');
            const subtotal = cartItems.reduce((total, item) => total + (item.price * item.quantity), 0);
            subtotalElement.textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
        }

        function removeItem(name) {
            cartItems = cartItems.filter(item => item.name !== name);
            updateCartCount();
            updateCartItems();
        }

        function increaseQuantity(name) {
            const item = cartItems.find(item => item.name === name);
            if (item) {
                item.quantity++;
                updateCartItems();
            }
        }

        function decreaseQuantity(name) {
            const item = cartItems.find(item => item.name === name);
            if (item) {
                if (item.quantity > 1) {
                    item.quantity--;
                } else {
                    removeItem(name);
                }
                updateCartItems();
            }
        }



        // category tabs
        document.addEventListener('DOMContentLoaded', function() {
            const categoryButtons = document.querySelectorAll('.category-btn');
            const menuItems = document.querySelectorAll('.menu-item');
            const themeColor = '{{ $settings->theme_color }}'; // Ambil warna tema

            categoryButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Remove active class from all buttons
                    categoryButtons.forEach(btn => {
                        btn.classList.remove(`bg-${themeColor}-600`, 'text-white');
                        btn.classList.add(`bg-${themeColor}-50`, `text-${themeColor}-600`);
                    });

                    // Add active class to clicked button
                    button.classList.remove(`bg-${themeColor}-50`, `text-${themeColor}-600`);
                    button.classList.add(`bg-${themeColor}-600`, 'text-white');

                    const category = button.dataset.category;

                    // Filter menu items
                    menuItems.forEach(item => {
                        if (category === 'Semua' || item.dataset.category === category) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
@endsection
