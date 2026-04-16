@extends('layout.app')

@section('content')
@include('components.navbar')
<!-- Location Section -->
<section class="py-24 bg-white">
    <div class="mx-auto px-4 ">
        <div class="items-center">
            <div>
                <img class="mx-auto w-1/3" src="{{asset('storage/head/lokasi1.png')}}" alt="">
                <h2 class="text-4xl font-bold text-center text-gray-900 mb-2 font-display" style="font-family: poppins">Lokasi Kami
                </h2>
                <p class="text-gray-600 mb-8 text-center">
                    Tempat Diamana Driver Berada
                </p>
                <div class="space-y-4">
                    <div class="flex items-start space-x-4">
                        <div
                            class="w-12 h-12 bg-{{ $settings->theme_color }}-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-{{ $settings->theme_color }}-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Alamat</h3>
                            <p class="text-gray-600">{{ $settings->alamat }}</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div
                            class="w-12 h-12 bg-{{ $settings->theme_color }}-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-{{ $settings->theme_color }}-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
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
            <div class="h-96 bg-gray-200 rounded-3xl overflow-hidden mt-10">
                <!-- Skeleton loader -->
                <div class="w-full h-full animate-pulse bg-gray-200" id="map-skeleton"></div>

                <iframe src="{{ $settings->map }}" class="w-full h-full object-cover rounded-3xl opacity-0"
                    style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    onload="this.classList.remove('opacity-0'); document.getElementById('map-skeleton').style.display='none';">
                </iframe>
            </div>
        </div>
</section>
@endsection