<footer class="bg-white dark:bg-gray-900">
    <div class="mx-auto w-full max-w-screen-xl">
        <div class="grid grid-cols-2 gap-8 px-4 py-6 lg:py-8 md:grid-cols-4">
            <div>
                <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Company</h2>
                <ul class="text-gray-500 dark:text-gray-400 font-medium">
                    <li class="mb-4">
                        <a href="{{ route('about') }}" class=" hover:underline">About</a>
                    </li>
                    <li class="mb-4">
                        <a role="link" aria-disabled="true" class="hover:underline">Careers</a>
                    </li>
                    <li class="mb-4">
                        <a role="link" aria-disabled="true" class="hover:underline">Brand Center</a>
                    </li>
                    <li class="mb-4">
                        <a role="link" aria-disabled="true" class="hover:underline">Blog</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Social</h2>
                <ul class="text-gray-500 dark:text-gray-400 font-medium">
                    <li class="mb-4">
                        <a role="link" aria-disabled="true" class="hover:underline">Linkedin</a>
                    </li>
                    <li class="mb-4">
                        <a role="link" aria-disabled="true" class="hover:underline">Twitter</a>
                    </li>
                    <li class="mb-4">
                        <a role="link" aria-disabled="true" class="hover:underline">Facebook</a>
                    </li>
                    <li class="mb-4">
                        <a role="link" aria-disabled="true" class="hover:underline">Instagram</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Legal</h2>
                <ul class="text-gray-500 dark:text-gray-400 font-medium">
                    <li class="mb-4">
                        <a href="{{ route('terms.conditions') }}" class="hover:underline">Terms &amp; Conditions</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('privacy') }}" class="hover:underline">Privacy Policy</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('cookie') }}" class="hover:underline">Cookie Policy</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('advertising') }}" class="hover:underline">Advertising Policy</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('copyright') }}" class="hover:underline">Copyright Policy</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('branding') }}" class="hover:underline">Brand Policy</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('general.policies') }}" class="hover:underline">General Policies</a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Help Center</h2>
                <ul class="text-gray-500 dark:text-gray-400 font-medium">
                    <li class="mb-4">
                        <a href="{{ route('contact.index') }}" class="hover:underline">Contact Us</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('how_it_works.sellers') }}" class="hover:underline"
                           target="_blank">How it works for suppliers</a>
                    </li>
                    <li class="mb-4">
                        <a href="{{ route('how_it_works.buyers') }}" class="hover:underline"
                           target="_blank">How it works for HoReCa owners</a>
                    </li>
                </ul>
            </div>
        </div>
        @include('layouts._low_footer')
    </div>
</footer>
