<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Primary Meta Tags -->
    <title>@yield('title', 'L.S.C. Srl - Brontenergy | Materiale Elettrico, Fotovoltaico e Climatizzazione a Bronte')</title>
    <meta name="title" content="@yield('meta_title', 'L.S.C. Srl - Brontenergy | Materiale Elettrico, Fotovoltaico e Climatizzazione a Bronte')">
    <meta name="description" content="@yield('meta_description', 'L.S.C. Srl del Gruppo Brontenergy: vendita materiale elettrico, idraulica, termoidraulica, climatizzazione, fotovoltaico, videosorveglianza e automazione a Bronte (CT). Progettazione e installazione impianti.')">
    <meta name="keywords" content="materiale elettrico, fotovoltaico, climatizzazione, idraulica, termoidraulica, videosorveglianza, automazione, Bronte, Catania, Sicilia, impianti elettrici, energia rinnovabile, efficientamento energetico">
    <meta name="author" content="L.S.C. Srl - Gruppo Brontenergy">
    <meta name="robots" content="index, follow">
    <meta name="language" content="Italian">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', 'L.S.C. Srl - Brontenergy | Materiale Elettrico e Fotovoltaico')">
    <meta property="og:description" content="@yield('meta_description', 'Vendita materiale elettrico, idraulica, climatizzazione, fotovoltaico e automazione a Bronte. Progettazione e installazione impianti.')">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:locale" content="it_IT">
    <meta property="og:site_name" content="L.S.C. Srl - Brontenergy">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('meta_title', 'L.S.C. Srl - Brontenergy')">
    <meta name="twitter:description" content="@yield('meta_description', 'Vendita materiale elettrico, fotovoltaico e climatizzazione a Bronte.')">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">

    <!-- Geo Tags for Local SEO -->
    <meta name="geo.region" content="IT-CT">
    <meta name="geo.placename" content="Bronte">
    <meta name="geo.position" content="37.7847;14.8336">
    <meta name="ICBM" content="37.7847, 14.8336">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Schema.org Structured Data for Local Business -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => 'L.S.C. Srl - Brontenergy',
        'description' => 'Vendita di materiale elettrico, idraulica, termoidraulica, climatizzazione, illuminazione, automazione, videosorveglianza. Progettazione e installazione impianti fotovoltaici.',
        'image' => asset('images/logo.png'),
        'url' => url('/'),
        'telephone' => '+39095693353',
        'email' => 'lscsrl.elettroingros3@gmail.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Viale John Kennedy, Zona Artigianale',
            'addressLocality' => 'Bronte',
            'addressRegion' => 'CT',
            'postalCode' => '95034',
            'addressCountry' => 'IT'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 37.7847,
            'longitude' => 14.8336
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '08:00',
                'closes' => '13:00'
            ],
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '15:00',
                'closes' => '19:00'
            ],
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Saturday'],
                'opens' => '08:00',
                'closes' => '13:00'
            ]
        ],
        'priceRange' => '$$',
        'areaServed' => [
            '@type' => 'GeoCircle',
            'geoMidpoint' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 37.7847,
                'longitude' => 14.8336
            ],
            'geoRadius' => '50000'
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
</head>
<body>
    <!-- Navigation -->
    @include('partials.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" aria-label="Torna su">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
