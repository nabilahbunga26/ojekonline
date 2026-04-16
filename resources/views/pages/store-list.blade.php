@extends('layout.app')

@section('content')
@include('components.navbar')

<!-- Menu Categories -->
<section class="py-16 px-4 mt-12  " id="menu">
    <div class="mx-auto">
        <div class="w-full pb-2 flex justify-center mb-2 border-b border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 text-start font-display" style="font-family: poppins">Daftar Semua Toko</h2>
        </div>
        <div class="">
            @foreach ($stores as $store)
            <div
                class="menu-item mt-4 grid grid-cols-2 bg-white rounded-3xl shadow-lg overflow-hidden  hover:shadow-xl transition-shadow ">
                <!-- Skeleton loader for image -->
                <div class="w-full h-48 animate-pulse bg-gray-200" id="skeleton-{{ $store->id }}"></div>

                <img src="{{ asset('storage/' . $store->foto_toko) }}" alt="{{ $store->nama_toko }}"
                    class="w-full h-36  object-cover opacity-0 absolute top-0 left-0 transition-opacity duration-300"
                    loading="lazy"
                    onload="this.classList.remove('opacity-0'); this.style.position='relative'; document.getElementById('skeleton-{{ $store->id }}').style.display='none';">

                <div class="p-2 w-full relative">
                    <div class="w-full h-full items-start relative">
                        <h3 class="text-md text-gray-900">{{ $store->nama_toko }}</h3>
                        <div class="text-md mt-2 mx-auto text-green-900 flex absolute bottom-10">
                            <i class="icon-[mdi--food] text-2xl"></i>
                            <h3 class="ml-2 mt-1">: {{ $menuItems->where('store_id', $store->id)->count() }} menu</h3>
                        </div>
                    </div>
                    <div class="absolute bottom-2 right-2 left-2">
                        <a href="/store-menus/{{ $store->id }}"
                            class="block rounded-2xl w-full shadow-4 text-sm bg-{{ $settings->theme_color }}-600 text-white py-2 hover:bg-{{ $settings->theme_color }}-700 transition-colors text-center">
                            Kunjungi Toko
                        </a>
                    </div>
                </div>

            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection