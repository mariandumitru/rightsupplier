<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" type="image/png" sizes="32x32" href="{{ url('/images/favicon-32x32.png') }}">

        <title>RightSupplier</title>

        @vite(['resources/css/app.css','resources/js/app.js'])
    </head>
    <body>
                <div class="relative flex flex-col bg-white shadow-lg rounded-xl pointer-events-auto m-20 w-3/5">
                    <div class="relative z-10 -mt-12">
                        <!-- Icon -->
                        <span
                            class="mx-auto flex justify-center items-center size-[62px] rounded-full border border-gray-200 bg-white text-gray-700 shadow-sm">
                            <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png" width="150" height="150" alt="RightSupplier Logo" />
                        </span>
                        <!-- End Icon -->
                    </div>
                    <!-- Body -->
                    <div class="p-4 sm:p-7 overflow-y-auto">
                        <div class="text-center">
                            <h3 class="text-lg font-semibold text-gray-800">
                                Invoice from RightSupplier
                            </h3>
                            <p class="text-sm text-gray-500">
                                Invoice RS vasile
                            </p>
                        </div>

                        <!-- Grid -->

                        <div class="mt-5 sm:mt-10 grid grid-cols-2 sm:grid-cols-3 gap-5">
                            <div>
                                <span class="block text-xs uppercase text-gray-500">From:</span>
                                <span class="block text-sm font-medium text-gray-800">RIGHT SUPPLIER SRL</span>
                                <span
                                    class="block text-sm font-medium text-gray-800">Bucharest, Romania, Sector 3, Str. Patriotilor no.9</span>
                                <span class="block text-sm font-medium text-gray-800">CUI 49816711</span>
                            </div>
                            <!-- End Col -->

                            <div>
                            </div>
                            <!-- End Col -->

                            <div>
                            </div>
                            <!-- End Col -->
                        </div>
                        <div class="mt-5 sm:mt-10 grid grid-cols-2 sm:grid-cols-3 gap-5">
                            <div>
                                <span class="block text-xs uppercase text-gray-500">For:</span>
                                <span class="block text-sm font-medium text-gray-800">vasile</span>
                                <span class="block text-sm font-medium text-gray-800">vasile</span>
                                <span
                                    class="block text-sm font-medium text-gray-800">vasile</span>
                                <span
                                    class="block text-sm font-medium text-gray-800">vasile</span>
                            </div>
                            <!-- End Col -->
                            <div>
                            </div>
                            <!-- End Col -->

                            <div>
                            </div>
                            <!-- End Col -->
                        </div>

                        <div class="mt-5 sm:mt-10 grid grid-cols-2 sm:grid-cols-3 gap-5">
                            <div>
                                <span class="block text-xs uppercase text-gray-500">Amount paid:</span>
                                <span class="block text-sm font-medium text-gray-800">€vasile</span>
                            </div>
                            <!-- End Col -->

                            <div>
                                <span class="block text-xs uppercase text-gray-500">Date paid:</span>
                                <span class="block text-sm font-medium text-gray-800">vasile</span>
                            </div>
                            <!-- End Col -->

                            <div>
                                <span class="block text-xs uppercase text-gray-500">Payment method:</span>
                                <div class="flex items-center gap-x-2">
{{--                                        <svg class="size-5" width="400" height="248" viewBox="0 0 400 248" fill="none"--}}
{{--                                             xmlns="http://www.w3.org/2000/svg">--}}
{{--                                            <g clip-path="url(#clip0)">--}}
{{--                                                <path d="M254 220.8H146V26.4H254V220.8Z" fill="#FF5F00" />--}}
{{--                                                <path--}}
{{--                                                    d="M152.8 123.6C152.8 84.2 171.2 49 200 26.4C178.2 9.2 151.4 0 123.6 0C55.4 0 0 55.4 0 123.6C0 191.8 55.4 247.2 123.6 247.2C151.4 247.2 178.2 238 200 220.8C171.2 198.2 152.8 163 152.8 123.6Z"--}}
{{--                                                    fill="#EB001B" />--}}
{{--                                                <path--}}
{{--                                                    d="M400 123.6C400 191.8 344.6 247.2 276.4 247.2C248.6 247.2 221.8 238 200 220.8C228.8 198.2 247.2 163 247.2 123.6C247.2 84.2 228.8 49 200 26.4C221.8 9.2 248.6 0 276.4 0C344.6 0 400 55.4 400 123.6Z"--}}
{{--                                                    fill="#F79E1B" />--}}
{{--                                            </g>--}}
{{--                                            <defs>--}}
{{--                                                <clipPath id="clip0">--}}
{{--                                                    <rect width="400" height="247.2" fill="white" />--}}
{{--                                                </clipPath>--}}
{{--                                            </defs>--}}
{{--                                        </svg>--}}
                                    <svg class="size-5" width="400" height="248" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 248">
                                        <g clip-path="url(#clip0)">
                                            <!-- Background -->
                                            <rect width="400" height="248" fill="#1A1F71"/>
                                            <!-- Blue Stripe -->
                                            <path fill="#1A1F71" d="M0 82.6667H400V165.333H0V82.6667Z"/>
                                            <!-- Gold Stripe -->
                                            <path fill="#FFA200" d="M0 99H400V149H0V99Z"/>
                                            <!-- White Stripe -->
                                            <path fill="#FFFFFF" d="M0 107H400V141H0V107Z"/>
                                            <!-- Text "VISA" at the center-right -->
                                            <text fill="#FFFFFF" xml:space="preserve" style="white-space: pre" font-family="Arial" font-size="50" letter-spacing="0em">
            <tspan x="80" y="186">VISA</tspan>
        </text>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0">
                                                <rect width="400" height="248" fill="white"/>
                                            </clipPath>
                                        </defs>
                                    </svg>

                                    <span
                                        class="block text-sm font-medium text-gray-800">•••• vasile</span>
                                </div>
                            </div>
                            <!-- End Col -->
                        </div>
                        <!-- End Grid -->

                        <div class="mt-5 sm:mt-10">
                            <h4 class="text-xs font-semibold uppercase text-gray-800">Summary</h4>

                            <ul class="mt-3 flex flex-col">
                                <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                                    <div class="flex items-center justify-between w-full">
                                        <span>Description</span>
                                        <span>vasile</span>
                                    </div>
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm font-semibold bg-gray-50 border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                                    <div class="flex items-center justify-between w-full">
                                        <span>Amount paid</span>
                                        <span>€vasile</span>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <!-- Button -->
                        <div class="mt-5 flex justify-end gap-x-2">
                            <a class="py-2 px-3 inline-flex justify-center items-center gap-2 rounded-lg border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm"
                               href="#">
                                <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                     height="24"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" x2="12" y1="15" y2="3" />
                                </svg>
                                Invoice PDF
                            </a>
                            <a class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none"
                               href="#">
                                <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                     height="24"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 6 2 18 2 18 9" />
                                    <path
                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                    <rect width="12" height="8" x="6" y="14" />
                                </svg>
                                Print
                            </a>
                        </div>
                        <!-- End Buttons -->
                    </div>
                    <!-- End Body -->
                </div>
    </body>
</html>
<!-- End Modal -->
