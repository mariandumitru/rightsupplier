<x-app-layout>
    <div class="py-10">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <header class="mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    Create Invoice
                </h1>
                <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">
                    Choose a supplier and product type to generate an invoice.
                </p>
            </header>

            @if(session('success'))
                <div
                    class="mb-4 bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-2xl dark:bg-green-900 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div
                    class="mb-4 bg-red-100 border border-red-200 text-red-800 px-4 py-3 rounded-2xl dark:bg-red-900 dark:text-red-200">
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('invoice.call-oblio') }}" method="POST"
                  class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 ring-1 ring-gray-200 dark:ring-gray-700 space-y-8">
                @csrf

                <!-- Supplier Dropdown -->
                <div>
                    <label for="supplier" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Supplier
                    </label>
                    <select id="supplier" name="billing_profile_id" required
                            class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="" disabled selected>Select supplier…</option>
                        @foreach($suppliers as $user)
                            <option value="{{ $user->billingProfile->id ?? 0 }}">
                                {{ $user->getFullName() }} - {{ $user->company?->name ?? 'No Company' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Product Type Dropdown -->
                <div>
                    <label for="product_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Product Type
                    </label>
                    <select id="product_type" name="product_type" required
                            class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="" disabled selected>Select product type…</option>
                        @foreach($productTypes as $product)
                            <option value="{{ $product->value }}" name="product_type">{{ $product->value }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit"
                            class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4" />
                        </svg>
                        Create Invoice
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
