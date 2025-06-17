<x-app-layout>
    {{--    <section class="bg-white dark:bg-gray-900 min-h-screen py-10">--}}
    {{--        <div class="max-w-7xl mx-auto px-4">--}}
    {{--            <div class="mb-8 flex flex-col items-center">--}}
    {{--                <p class="font-extrabold text-2xl text-red-500 dark:text-gray-300 tracking-tight text-center">Sellers</p>--}}
    {{--            </div>--}}

    {{--            @if($sellers->count() === 0)--}}
    {{--                <div class="flex flex-col items-center justify-center h-56">--}}
    {{--                    <p class="text-lg font-semibold text-gray-400 dark:text-gray-500">No sellers for the moment</p>--}}
    {{--                </div>--}}
    {{--            @else--}}
    {{--                <div--}}
    {{--                    class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-x-auto ring-1 ring-gray-100 dark:ring-gray-700">--}}
    {{--                    <table class="min-w-full text-sm align-middle">--}}
    {{--                        <thead class="sticky top-0 bg-gray-50 dark:bg-gray-800 z-10">--}}
    {{--                            <tr>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Company</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Contact</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Phone</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Offerings</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Unlocked leads</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Credits</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Login as</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Add Credits 💳</th>--}}
    {{--                                <th class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider">Delete</th>--}}
    {{--                            </tr>--}}
    {{--                        </thead>--}}
    {{--                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">--}}
    {{--                            @foreach($sellers as $seller)--}}
    {{--                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition rounded-xl">--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        {{ $seller->company ? $seller->company->name : ' - '}}--}}
    {{--                                    </td>--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        {{ $seller->getFullName() }}--}}
    {{--                                    </td>--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        @if($seller->company)--}}
    {{--                                            <a href="tel:{{ $seller->company->phone ?? ''}}"--}}
    {{--                                               class="text-blue-500 font-semibold hover:underline">{{ $seller->company->phone ?? ''}}</a>--}}
    {{--                                        @else--}}
    {{--                                            <span class="text-gray-400"> - </span>--}}
    {{--                                        @endif--}}
    {{--                                    </td>--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        @if($seller->company && $seller->company->offerings->count() > 0)--}}
    {{--                                            <a href="{{ route('offerings-per-seller.index', ['company' => $seller->company]) }}"--}}
    {{--                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 font-semibold text-xs hover:bg-blue-100">--}}
    {{--                                                {{ $seller->company->offerings->count() }}--}}
    {{--                                            </a>--}}
    {{--                                        @else--}}
    {{--                                            <span--}}
    {{--                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-400 font-semibold text-xs">0</span>--}}
    {{--                                        @endif--}}
    {{--                                    </td>--}}
    {{--                                    @php--}}
    {{--                                        $bgColour = 'bg-red-100 dark:bg-red-900';--}}
    {{--                                        if ($seller->company && $seller->company->leads->count() > 0 && $seller->company->unlockedLeads()->count() > 0) {--}}
    {{--                                            $bgColour = $seller->company->leads->count() / ($seller->company->unlockedLeads()->count()) == 1 ? 'bg-green-100 dark:bg-green-900' : 'bg-yellow-100 dark:bg-yellow-900';--}}
    {{--                                        }--}}
    {{--                                    @endphp--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        @if($seller->company && $seller->company->leads->count())--}}
    {{--                                            <a href="{{ route('leads-per-seller.locked.index', ['company' => $seller->company]) }}"--}}
    {{--                                               class="inline-block font-bold px-2 py-1 rounded-xl {{ $bgColour }} text-xs text-gray-800 dark:text-gray-100">--}}
    {{--                                                {{ sprintf('%d / %d', $seller->company->unlockedLeads()->count(), $seller->company->leads->count()) }}--}}
    {{--                                            </a>--}}
    {{--                                        @else--}}
    {{--                                            <span--}}
    {{--                                                class="inline-block font-bold px-2 py-1 rounded-xl bg-gray-100 dark:bg-gray-700 text-xs text-gray-400">0</span>--}}
    {{--                                        @endif--}}
    {{--                                    </td>--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        <span--}}
    {{--                                            class="inline-block font-semibold rounded-full bg-gray-100 dark:bg-gray-700 px-3 py-1 text-xs text-gray-600 dark:text-gray-300">--}}
    {{--                                            {{ $seller->company ? $seller->company->credits : 0 }}--}}
    {{--                                        </span>--}}
    {{--                                    </td>--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        <form action="{{ route('impersonate.start', ['user' => $seller]) }}"--}}
    {{--                                              method="POST">--}}
    {{--                                            @csrf--}}
    {{--                                            <button type="submit"--}}
    {{--                                                    class="inline-flex items-center gap-1 text-white bg-blue-500 hover:bg-blue-700 transition-colors font-medium rounded-xl text-xs px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 dark:focus:ring-blue-700 shadow">--}}
    {{--                                                Login as {{ $seller->first_name }}--}}
    {{--                                            </button>--}}
    {{--                                        </form>--}}
    {{--                                    </td>--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        @if(!is_null($seller->company))--}}
    {{--                                            @include('admin.credits._add_credits_modal', ['company' => $seller->company])--}}
    {{--                                        @else--}}
    {{--                                            <span class="text-gray-500 dark:text-gray-600">No company</span>--}}
    {{--                                        @endif--}}
    {{--                                    </td>--}}
    {{--                                    <td class="px-6 py-4">--}}
    {{--                                        @include('admin.users._delete_modal', ['user' => $seller])--}}
    {{--                                    </td>--}}
    {{--                                </tr>--}}
    {{--                            @endforeach--}}
    {{--                        </tbody>--}}
    {{--                    </table>--}}
    {{--                </div>--}}
    {{--                <div class="flex justify-center mt-10">--}}
    {{--                    {{ $sellers->links() }}--}}
    {{--                </div>--}}
    {{--            @endif--}}
    {{--        </div>--}}
    {{--    </section>--}}
    <livewire:admin.user-list />
</x-app-layout>
