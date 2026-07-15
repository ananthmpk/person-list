<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Person Dashboard')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary": "#faf8ff",
                        "primary-fixed-dim": "#386bef",
                        "on-error-container": "#6e0523",
                        "surface-container-lowest": "#ffffff",
                        "surface-dim": "#d5dbdd",
                        "on-tertiary-fixed": "#463157",
                        "outline-variant": "#adb3b5",
                        "on-tertiary-container": "#5a446b",
                        "on-tertiary": "#fff6fe",
                        "tertiary-fixed": "#edcfff",
                        "inverse-primary": "#638aff",
                        "secondary-fixed-dim": "#cfd3eb",
                        "primary-dim": "#0047c6",
                        "surface-bright": "#f8f9fa",
                        "primary-container": "#4878fd",
                        "background": "#f8f9fa",
                        "secondary-fixed": "#dde1f9",
                        "tertiary-container": "#edcfff",
                        "inverse-surface": "#0c0f10",
                        "on-background": "#2d3335",
                        "on-surface": "#2d3335",
                        "primary-fixed": "#4878fd",
                        "surface-variant": "#dee3e6",
                        "primary": "#1554d9",
                        "error": "#a8364b",
                        "tertiary-dim": "#614a72",
                        "error-container": "#f97386",
                        "on-error": "#fff7f7",
                        "on-surface-variant": "#5a6062",
                        "secondary-container": "#dde1f9",
                        "on-secondary-fixed": "#3a3f51",
                        "error-dim": "#6b0221",
                        "on-primary": "#faf8ff",
                        "surface-container-low": "#f1f4f5",
                        "outline": "#767c7e",
                        "surface-container-highest": "#dee3e6",
                        "on-primary-fixed": "#ffffff",
                        "secondary": "#595e72",
                        "surface-tint": "#1554d9",
                        "on-secondary-container": "#4c5164",
                        "surface-container-high": "#e5e9eb",
                        "surface-container": "#ebeef0",
                        "secondary-dim": "#4e5266",
                        "on-tertiary-fixed-variant": "#644d75",
                        "tertiary": "#6d567e",
                        "inverse-on-surface": "#9b9d9e",
                        "on-secondary-fixed-variant": "#565b6f",
                        "on-primary-fixed-variant": "#fefcff",
                        "tertiary-fixed-dim": "#dec2f0",
                        "on-primary-container": "#000000",
                        "surface": "#f8f9fa"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .bg-primary-gradient {
            background: linear-gradient(135deg, #1554d9 0%, #4878fd 100%);
        }

        .btn-primary-gradient {
            background: linear-gradient(135deg, #1554d9 0%, #4878fd 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: 'Manrope', sans-serif;
        }

        .brand-logo {
            font-family: 'Manrope', sans-serif;
        }

        .form-input-focus:focus {
            outline: none;
            border-color: rgba(21, 84, 217, 1);
            box-shadow: none;
        }
    </style>
</head>

<body class="bg-surface text-on-surface min-h-screen">
    <!-- TopAppBar (Shared Component) -->
    <header
        class="w-full h-16 flex justify-between items-center px-8 bg-[#f8f9fa] border-b border-outline-variant/10">
        <div class="flex items-center gap-6">
            <span class="font-['Manrope'] text-xl font-bold tracking-tighter text-[#2d3335]">PersonLink</span>
        </div>
        <div class="flex items-center gap-4">
            <button
                class="material-symbols-outlined text-on-surface-variant p-2 hover:bg-[#f1f4f5] rounded-lg transition-colors active:scale-95 duration-150">notifications</button>
            <button
                class="material-symbols-outlined text-on-surface-variant p-2 hover:bg-[#f1f4f5] rounded-lg transition-colors active:scale-95 duration-150">settings</button>
        </div>
    </header>
    <!-- Main Content Area (Now full width) -->
    <main class="min-h-screen">
        @yield('content')
    </main>
</body>

</html>