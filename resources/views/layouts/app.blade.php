<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SaaS Route Planning and Logistics Dashboard - Optimize your routes with ease.">
    <title>Route Planning - Modern Map Dashboard</title>

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Tailwind CSS (Play CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Outfit', 'sans-serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#2563EB',
                            hover: '#1D4ED8',
                            soft: 'rgba(37, 99, 235, 0.1)',
                        },
                        success: {
                            DEFAULT: '#10B981',
                            hover: '#059669',
                            soft: 'rgba(16, 185, 129, 0.1)',
                        },
                        danger: {
                            DEFAULT: '#EF4444',
                            hover: '#DC2626',
                            soft: 'rgba(239, 68, 68, 0.1)',
                        },
                        warning: {
                            DEFAULT: '#F59E0B',
                            hover: '#D97706',
                            soft: 'rgba(245, 158, 11, 0.1)',
                        },
                        info: {
                            DEFAULT: '#06B6D4',
                            hover: '#0891B2',
                            soft: 'rgba(6, 182, 212, 0.1)',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Modern Scrollbar Configuration */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.2);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.4);
        }

        /* Leaflet Dark Theme Integration */
        .leaflet-container {
            background-color: #0f172a !important;
        }
        .leaflet-tile {
            filter: brightness(0.6) invert(1) contrast(3) hue-rotate(200deg) saturate(0.3);
        }

        /* Leaflet Popups Custom Styling */
        .leaflet-popup-content-wrapper {
            background: rgba(15, 23, 42, 0.85) !important;
            backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #f8fafc !important;
            border-radius: 1rem !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.4) !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .leaflet-popup-tip {
            background: rgba(15, 23, 42, 0.85) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
        }
        .leaflet-popup-close-button {
            color: #94a3b8 !important;
            padding: 8px !important;
        }
        .leaflet-popup-close-button:hover {
            color: #ef4444 !important;
        }

        /* Custom Leaflet Tooltip Styling */
        .custom-leaflet-tooltip {
            background: rgba(15, 23, 42, 0.9) !important;
            backdrop-filter: blur(8px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            color: #f1f5f9 !important;
            border-radius: 0.75rem !important;
            padding: 4px 8px !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.4) !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .custom-leaflet-tooltip:before {
            border-top-color: rgba(15, 23, 42, 0.9) !important;
        }

        /* Print Media Style overrides */
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
            #map {
                height: 400px !important;
                border: 2px solid #334155 !important;
                border-radius: 0.75rem !important;
                margin-top: 1.5rem !important;
                page-break-inside: avoid !important;
            }
            .leaflet-tile {
                filter: none !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="h-full font-body overflow-hidden flex flex-col md:flex-row antialiased">
    @yield('content')

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @stack('scripts')
</body>
</html>
