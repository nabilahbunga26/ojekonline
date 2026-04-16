@extends('layout.app')

@section('content')
<div class="bg-gradient-to-b from-{{ $settings->theme_color }}-200 to-white " id="home">
    @include('components.navbar')
    <section class="pt-10">
        <div class="mx-auto px-4 pt-12 ">
            <div id="carouselExampleControls" class="relative" data-twe-carousel-init data-twe-ride="carousel">
                <!--Carousel items-->
                <div class="relative rounded-3xl w-full overflow-hidden after:clear-both after:block after:content-[''] shadow-lg">
                    <!--First item-->
                    <div class="relative float-left -mr-[100%] w-full transition-transform duration-[600ms]  ease-in-out motion-reduce:transition-none"
                        data-twe-carousel-item data-twe-carousel-active>
                        <img src="https://tse4.mm.bing.net/th?id=OIP.NA9mPbUooLUFJ0ndchnd9QHaCe&pid=Api&P=0&h=220" class="block w-full object-cover"
                            alt="Wild Landscape" />
                    </div>
                    <!--Second item-->
                    <div class="relative float-left -mr-[100%] hidden w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"
                        data-twe-carousel-item>
                        <img src="https://tse3.mm.bing.net/th?id=OIP.YtyWpD0Fcx-OiH11yZCV-wHaCe&pid=Api&P=0&h=220" class="block w-full object-cover" alt="Camera" />
                    </div>
                    {{-- <!--Third item-->
                    <div class="relative float-left -mr-[100%] hidden w-full transition-transform duration-[600ms] ease-in-out motion-reduce:transition-none"
                        data-twe-carousel-item>
                        <img src="https://tse2.mm.bing.net/th?id=OIP.VU7ZwqVJN8bAZEPLD6W4QQHaDM&pid=Api&P=0&h=220" class="block w-full object-cover"
                            alt="Exotic Fruits" />
                    </div> --}}
                </div>

                <!--Carousel controls - prev item-->
                <button
                    class="absolute bottom-0 left-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-white opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-white hover:no-underline hover:opacity-90 hover:outline-none focus:text-white focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
                    type="button" data-twe-target="#carouselExampleControls" data-twe-slide="prev">
                    <span class="inline-block h-8 w-8">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </span>
                    <span
                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">Previous</span>
                </button>
                <!--Carousel controls - next item-->
                <button
                    class="absolute bottom-0 right-0 top-0 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center text-white opacity-50 transition-opacity duration-150 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:text-white hover:no-underline hover:opacity-90 hover:outline-none focus:text-white focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
                    type="button" data-twe-target="#carouselExampleControls" data-twe-slide="next">
                    <span class="inline-block h-8 w-8">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </span>
                    <span
                        class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">Next</span>
                </button>
            </div>
            <div class="grid grid-cols-4 gap-4 items-center mt-6">
                    <div class="items-center justify-center">
                        <button
                            class=" w-full mx-auto items-center justify-center bg-{{ $settings->theme_color }}-100 text-white text-lg px-2 py-4 rounded-2xl hover:bg-{{ $settings->theme_color }}-200 transition-colors">
                            <img class="w-16" src="{{asset('storage/hero/makanan.png')}}" alt="">
                        </button>
                    </div>
                    <div class="items-center justify-center">
                        <button
                            class=" w-full  items-center justify-center bg-{{ $settings->theme_color }}-100 text-white text-lg px-2 py-4 rounded-2xl hover:bg-{{ $settings->theme_color }}-200 transition-colors">
                            <img src="{{asset('storage/hero/minuman.png')}}" alt="">
                        </button>
                    </div>
                    <div class="items-center justify-center">
                        <button
                            class="w-full  items-center justify-center bg-{{ $settings->theme_color }}-100 text-white text-lg px-2 py-4 rounded-2xl hover:bg-{{ $settings->theme_color }}-200 transition-colors">
                            <img src="{{asset('storage/hero/motor.png')}}" alt="">
                        </button>
                    </div>
                    <div class="items-center justify-center">
                        <button
                            class=" w-full  items-center justify-center bg-{{ $settings->theme_color }}-100 text-white text-lg px-2 py-4 rounded-2xl hover:bg-{{ $settings->theme_color }}-200 transition-colors">
                            <img src="{{asset('storage/hero/barang.png')}}" alt="">
                        </button>
                    </div>
                </div>
                <div class="items-center justify-center mt-4">
                    <button id="installPWA"
                        class="hidden w-full  items-center justify-center bg-{{ $settings->theme_color }}-600 text-white px-6 py-3 rounded-full hover:bg-{{ $settings->theme_color }}-700 transition-colors">
                        <i class="fa fa-download mr-2"></i>
                        Install App
                    </button>
                </div>
        </div>
    </section>
</div>


<!-- Menu Categories -->
<section class="pb-16 pt-6 px-4 bg-white" id="menu">
    <div class="mx-auto">
        <div class="w-full pb-2 flex justify-between mb-2 border-b border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 text-start font-display" style="font-family: poppins">Daftar Toko</h2>
            <a href="/store-list" class="text-lg font-bold text-green-900 text-start font-display" style="font-family: poppins">Lainnya >></a>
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