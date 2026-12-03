<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @unless (in_array($page['component'] ?? '', ['blog/Index', 'blog/Show'], true))
        <meta name="description" content="Discover luxury furniture, lighting and interior design inspiration from Covet House.">
    @endunless
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap">

    <script>
        (function() {
            const appearance = '{{ $appearance ?? 'system' }}';

            if (appearance === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>
    <title inertia>{{ config('app.name') }}</title>

    <link rel="icon" href="/favicon-covet-house.ico" sizes="any">
    <link rel="icon" href="/favicon-covet-house.png" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon-covet-house.png">

    @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    <style>
        .swiper-button-prev,
        .swiper-button-next {
            color: #ffffff83;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            transition: ease-in-out;
            transition-duration: .5s;
        }

        .swiper-button-prev:hover,
        .swiper-button-next:hover {
            color: #ffffff;
        }

        .swiper-button-prev::after,
        .swiper-button-next::after {
            font-size: 16px;
        }

        input[type="radio"] {
            accent-color: #a38d65;
        }

        @media (max-width: 756px) {

            .swiper-button-prev,
            .swiper-button-next {
                width: 9px;
                height: 9px;
            }
        }
    </style>
    @inertia
</body>

</html>
