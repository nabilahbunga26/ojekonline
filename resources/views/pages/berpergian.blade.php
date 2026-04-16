@extends('layout.app')

@section('content')
@include('components.navbar')
<!-- Location Section -->
<section class="py-24 bg-white">
    <div class="mx-auto px-4 ">
        <div class="items-center">
            <div>
                <img class="mx-auto w-1/3" src="{{asset('storage/head/motor1.png')}}" alt="">
                <h2 class="text-4xl font-bold text-center text-gray-900 mb-2 font-display" style="font-family: poppins">Berpergian
                </h2>
                <p class="text-gray-600 mb-8 text-center">
                    Kami antar anda sampai tujuan dengan aman dan nyaman
                </p>
                <div class="max-w-md mx-auto mt-10 bg-white shadow-lg rounded-lg overflow-hidden">
                    <div class="text-2xl py-4 px-6 bg-{{$settings->theme_color}}-500 text-white text-center font-bold uppercase">
                        Kirim Chat Ke Driver
                    </div>
                
                
                
                <!-- This form tag uses the Fabform.io service as its form backend to handle form submissions. 
                     The "action" attribute specifies the endpoint URL provided by Fabform.io, where form data 
                     will be sent using the POST method. -->
                <form id="whatsappForm"  class="py-4 px-6" >
                        <div class="mb-4">
                            <textarea
                                class="shadow appearance-none bg-white text-black border rounded-lg w-full py-2 px-3 focus:outline-none focus:shadow-outline"
                                id="message" rows="4" placeholder="Kirim pesan anda disini apa yang anda butuhkan ..."></textarea>
                        </div>
                        <div class="flex items-center justify-center mb-4">
                            <button
                                class="bg-{{$settings->theme_color}}-500 text-white py-2 px-4 rounded-full hover:bg-{{$settings->theme_color}}-600 focus:outline-none focus:shadow-outline"
                                type="submit">
                                Kirim Chat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</section>
<script>
    // JavaScript untuk mengirim pesan
     document.getElementById('whatsappForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah submit form biasa

            let message = '*#Berpergian#*\n\n';
            message += document.getElementById('message').value;

            
            // URL untuk WhatsApp
            const whatsappURL = `https://wa.me/{{$settings->no_whatsapp}}?text=${encodeURIComponent(message)}`;

            // Redirect ke URL WhatsApp
            window.open(whatsappURL, '_blank');
        });
</script>
@endsection