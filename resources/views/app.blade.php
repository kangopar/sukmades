<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }

            #sukmades-boot {
                position: fixed;
                inset: 0;
                z-index: 40;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: #f3f3f9;
                color: #212529;
                font-family: sans-serif;
            }

            #sukmades-boot p {
                margin: 0;
            }

            #sukmades-boot-mark {
                color: #405189;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: 0.08em;
            }

            #sukmades-boot button {
                min-height: 40px;
                border: 0;
                border-radius: 4px;
                background: #405189;
                padding: 8px 14px;
                color: #fff;
                font-weight: 600;
            }

            html.dark #sukmades-boot {
                background: #212529;
                color: #f3f3f9;
            }

            @media (prefers-reduced-motion: reduce) {
                #sukmades-boot {
                    scroll-behavior: auto;
                }
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        {{-- Tampil setelah HTML diterima, sampai Vue siap. Tidak menutup waktu tunggu server sebelum HTML terkirim. --}}
        <div id="sukmades-boot" role="status" aria-live="polite" aria-busy="true">
            <p id="sukmades-boot-mark">SUKMADES</p>
            <p>Menyiapkan halaman…</p>
            <div id="sukmades-boot-error" hidden>
                <p>Halaman tidak selesai dimuat.</p>
                <button type="button" onclick="location.reload()">Coba lagi</button>
            </div>
        </div>
        <script>
            (function () {
                function showBootError() {
                    var boot = document.getElementById('sukmades-boot');

                    if (!boot) {
                        return;
                    }

                    var error = document.getElementById('sukmades-boot-error');

                    if (error) {
                        error.hidden = false;
                    }

                    boot.setAttribute('aria-busy', 'false');
                }

                window.setTimeout(showBootError, 45000);
                window.addEventListener('error', function (event) {
                    if (event.target && event.target !== window) {
                        return;
                    }

                    showBootError();
                });
                window.addEventListener('unhandledrejection', showBootError);
            })();
        </script>
        <x-inertia::app />
    </body>
</html>
