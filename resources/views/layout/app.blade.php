<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $settings->brand_name }}</title>

    <!-- PWA  -->
    <meta name="theme-color" content="#04b53c" />
    <link rel="apple-touch-icon" href="{{ asset('storage/' . $settings->logo) }}">
    <link rel="manifest" href="{{ asset('/manifest.json') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $settings->logo) }}">
     <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script>
        // Tambahkan di awal <head>
        window.startTime = performance.now();

        // Tambahkan di akhir <body>
        document.addEventListener('DOMContentLoaded', () => {
            const loadTime = performance.now() - window.startTime;
            console.log(`Page load time: ${loadTime}ms`);
        });

        // Untuk melihat waktu loading komponen spesifik
        performance.mark('startComponent');
        // ... component loads ...
        performance.mark('endComponent');
        performance.measure('Component Load Time', 'startComponent', 'endComponent');
    </script>
</head>

<body class="max-w-[480px] mx-auto min-h-screen relative shadow-lg bg-gray-50 pb-20" style="font-family:poppins;">
    @include('components.theme-styles')

    @yield('content')

    <script src="{{ asset('/sw.js') }}"></script>
    <script>
        if ("serviceWorker" in navigator) {
            // Register a service worker hosted at the root of the
            // site using the default scope.
            navigator.serviceWorker.register("/sw.js").then(
                (registration) => {
                    console.log("Service worker registration succeeded:", registration);
                },
                (error) => {
                    console.error(`Service worker registration failed: ${error}`);
                },
            );
        } else {
            console.error("Service workers are not supported.");
        }


        let deferredPrompt;

        window.addEventListener('beforeinstallprompt', (e) => {
            // Mencegah prompt default
            e.preventDefault();
            // Simpan event untuk digunakan nanti
            deferredPrompt = e;

            
            // Tampilkan tombol "Install PWA"
            const installButton = document.getElementById('installPWA');
            installButton.classList.remove('hidden'); // Tampilkan tombol = 'block';


            installButton.addEventListener('click', () => {
                // Tampilkan prompt instalasi
                deferredPrompt.prompt();
                // Tunggu pilihan pengguna
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the PWA install');
                    } else {
                        console.log('User dismissed the PWA install');
                    }
                    deferredPrompt = null;
                });
            });
        });
    // Cek apakah PWA telah diinstal
    function isPWAInstalled() {
        return window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;
    }
   
        window.addEventListener('appinstalled', () => {
            const installButton = document.getElementById('installPWA');
            if (installButton) {
                installButton.classList.remove('hidden');
                window.location.reload();
            }
            console.log('PWA telah diinstal');
        });

    </script>
  
</body>
</html>

