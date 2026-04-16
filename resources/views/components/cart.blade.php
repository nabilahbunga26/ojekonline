<!-- HTML remains mostly the same, just adding transition classes -->
<div class="fixed inset-0 w-full h-full z-[100] transition-all duration-300 invisible" id="cart">
    <!-- Add transition to overlay -->
    <div class="fixed inset-0 bg-black/50 opacity-0 transition-opacity duration-300">
        <div
            class="w-full max-w-xl bg-white shadow-lg relative mr-auto h-screen translate-x-[-100%] transition-transform duration-300 ease-in-out">
            <!-- Content remains the same -->
            <div class="overflow-y-auto p-6 h-[calc(100vh-135px)]">
                <div class="flex items-center gap-4 text-gray-800">
                    <h3 class="text-2xl font-bold flex-1">Daftar Pesanan</h3>
                    <button onclick="closeCart()"
                        class="hover:bg-gray-100 p-2 rounded-full transition-colors duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <!-- Empty State -->
                <div class="mt-20 text-center" id="emptyCart">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 mx-auto fill-current text-gray-400"
                        viewBox="0 0 24 24">
                        <path
                            d="M21,4H7A1,1,0,0,0,6,5V7H3A1,1,0,0,0,2,8V19a3,3,0,0,0,3,3H18a4,4,0,0,0,4-4V5A1,1,0,0,0,21,4ZM6,19a1,1,0,0,1-2,0V9H6V19ZM20,18a2,2,0,0,1-2,2H8V6H20v12Z" />
                        <path d="M10 10H18V12H10zM10 14H15V16H10z" />
                    </svg>
                    <p class="mt-6 text-gray-600">Keranjang Anda masih kosong.</p>
                    <p class="text-gray-600">Silakan tambahkan menu untuk memulai pesanan.</p>
                </div>

                <div class="space-y-6 mt-12" id="cartItems">
                    <!-- Cart items will be displayed here -->
                </div>
            </div>

            <div class="p-6 absolute bottom-0 w-full border-t bg-white">
                <ul class="text-gray-800">
                    <li class="flex flex-wrap gap-4 text-lg font-bold">
                        Subtotal <span class="ml-auto" id="subtotal">Rp 0</span>
                    </li>
                </ul>
                <div class="mt-6 flex flex-col">
                    <button type="button" id="getLocationButton"
                        class="mt-6 text-sm font-semibold px-6 py-3 w-full bg-{{ $settings->theme_color }}-600 hover:bg-{{ $settings->theme_color }}-700 text-white rounded-full tracking-wide transition">
                        Deteksi Lokasi
                    </button>
                    <button id="orderLink" type="button" onclick="prosesPesanan()"
                        class="hidden mt-6 text-sm font-semibold px-6 py-3 w-full bg-{{ $settings->theme_color }}-600 hover:bg-{{ $settings->theme_color }}-700 text-white rounded-full tracking-wide transition">
                        Proses Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="proses-pesanan" class="relative hidden z-[1000] transition-all duration-300 " id="order-confirmation">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div
                class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                <div>
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-5">
                        <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Lokasi Tersimpan
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">Nanti jika lokasinya tidak sesuai/salah anda bisa chat
                                drivernya ya...</p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6  sm:gap-3">
                    <button type="button" onclick="cancel()"
                        class="inline-flex w-full justify-center rounded-md bg-{{ $settings->theme_color }}-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-{{ $settings->theme_color }}-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-{{ $settings->theme_color }}-600 sm:col-start-2">Ok,
                        Lanjutkan</button>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const getLocationButton = document.getElementById('getLocationButton');
    const whatsappLink = document.getElementById('orderLink');
    const prosesPesananButton = document.getElementById('proses-pesanan');
    let whatsappUrl = '';
    let noWhatsapp = '{{ $settings->no_whatsapp }}';

    let latitude = '';
    let longitude = '';

    let watchId = null; // Variable untuk menyimpan watcher ID

    watchId = navigator.geolocation.watchPosition(
                (position) => {
                    latitude = position.coords.latitude;
                    longitude = position.coords.longitude;
	            whatsappLink.classList.remove('hidden');
	            getLocationButton.classList.add('hidden');
	            prosesPesananButton.classList.remove('hidden');

                },
                (error) => {
                    return null;
                }
            );
            
        getLocationButton.addEventListener('click', () => {
        	if (navigator.geolocation) {
	            navigator.geolocation.watchPosition(
	                (position) => {
	                    latitude = position.coords.latitude;
	                    longitude = position.coords.longitude;
	                    whatsappLink.classList.remove('hidden');
	                    getLocationButton.classList.add('hidden');

                },
                (error) => {
                    console.error("Error mendapatkan lokasi:", error);
                    alert("Gagal mendapatkan lokasi. Pastikan izin lokasi telah diberikan.");
                }
            );
        } else {
            alert("Geolocation tidak didukung oleh browser ini.");
        }
    	});


     // Fungsi untuk mematikan geolocation
     function cancel() {
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId); // Hentikan watcher
                watchId = null;

                
                const cart = document.getElementById('cart');
                const cartContent = cart.querySelector('.w-full.max-w-xl');

                // Add fade out effect
                cart.classList.remove('show');
                prosesPesananButton.classList.add('hidden');
                
                

                // Wait for transition to complete before restoring scroll
                setTimeout(() => {
                    document.body.style.overflow = '';
                }, 300);
            }
        }



    // Add this to your existing JavaScript
    function prosesPesanan() {
        // Buat link Google Maps
        const locationUrl = `https://www.google.com/maps?q=${latitude},${longitude}`;

        // Prepare the message
        let message = 'Halo kak, saya ingin memesan di tempat {{ $stores->nama_toko }}:\n\n';

        // Add each item to the message
        message += 'Menu:\n';
        let grandTotal = 0; // Untuk menyimpan total semua item

        cartItems.forEach(item => {
            const itemTotal = item.price * item.quantity; // Total harga per item
            grandTotal += itemTotal; // Tambahkan ke total keseluruhan
            message += `- ${item.name} (${item.quantity}x) - Rp ${itemTotal.toLocaleString('id-ID')}\n`;
        });

        // Tambahkan total harga keseluruhan
        message += `\nTotal Harga Keseluruhan: Rp ${grandTotal.toLocaleString('id-ID')}\n`;

        // Add closing message
        message += '\nMohon diproses pesanan saya. Terima kasih...\n';

        message += `\nlokasi saya: ${locationUrl}`;

        // Create WhatsApp URL
        whatsappUrl = `https://wa.me/${noWhatsapp}?text=${encodeURIComponent(message)}`;
        
        prosesPesananButton.classList.add('hidden');
        
        cartItems = []
        
            const cartItemsContainer = document.getElementById('cartItems');
            const emptyCartContainer = document.getElementById('emptyCart');
            const cartButton = document.getElementById('cart-button');
            cartButton.classList.add('hidden');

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

        // Open WhatsApp in new tab
        window.open(whatsappUrl, '_blank');
        
       
    }

    function closeCart() {
        const cart = document.getElementById('cart');
        const cartContent = cart.querySelector('.w-full.max-w-xl');

        // Add fade out effect
        cart.classList.remove('show');

        // Wait for transition to complete before restoring scroll
        setTimeout(() => {
            document.body.style.overflow = '';
        }, 300);
    }
</script>