<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Explore your opportunities</h2>
        </div>
    </section>
    @if($companiesWithCategories->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No opportunities for the moment.</p>
            </div>
        </section>
    @else
        <div class="bg-white">
            @foreach($companiesWithCategories as $data)
                <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-12 lg:max-w-7xl lg:px-8">
                    @if($data['isUnlocked'])
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Name: {{ $data['buyer']->name }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Email: {{ $data['buyer']->email }}, Phone: {{ $data['buyer']->phone }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Address: {{ $data['buyer']->address->country }}, {{ $data['buyer']->address->state }}, {{ $data['buyer']->address->city }}, {{ $data['buyer']->address->address }}</h2>
                    @else

                        <button data-modal-target="paymentModal" data-modal-toggle="paymentModal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">
                            Purchase lead for eur 20
                        </button>
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Name: *****</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Email: *****, Phone: *****</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Address: *****</h2>
                    @endif
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                        @foreach($data['demands'] as $demand)
                            <div class="group relative">
                                <div
                                    class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                                    <img
                                        src="{{ $demand->category->image_url }}"
                                        alt="Front of men&#039;s Basic Tee in black."
                                        class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                </div>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                        <h3 class="font-bold text-gray-700">
                                            {{ $demand->category->name }}
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">{{ $demand->description }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

{{--                <div id="paymentModal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center">--}}
{{--                    <div class="bg-white p-8 rounded-lg shadow-lg">--}}
{{--                        <form id="paymentForm" method="POST" action="{{ route('process-payment') }}" class="card-form space-y-4">--}}
                            @csrf
{{--                            <input type="hidden" name="payment_method" class="payment-method">--}}
{{--                            <input type="hidden" name="leads_ids" value="{{ json_encode($data['leads']) }}">--}}
{{--                            <div class="flex flex-col">--}}
{{--                                <label for="card_holder_name" class="text-lg font-medium">Card holder name</label>--}}
{{--                                <input id="card_holder_name" type="text" name="card_holder_name" placeholder="Card holder name"--}}
{{--                                       required class="StripeElement p-2 border rounded m-3">--}}
{{--                            </div>--}}
{{--                            <div id="card-element" class="p-2 border rounded"></div>--}}
{{--                            <div id="card-errors" role="alert" class="text-red-500 mt-2"></div>--}}
{{--                            <button type="submit"--}}
{{--                                    class="inline-flex items-center justify-center w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md text-lg">--}}
{{--                                Purchase--}}
{{--                            </button>--}}
{{--                        </form>--}}
{{--                    </div>--}}
{{--                </div>--}}



                <!-- Main modal -->
                <div id="paymentModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-md max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Sign in to our platform
                                </h3>
                                <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="paymentModal">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="p-4 md:p-5">
                                <form id="paymentForm" method="POST" action="{{ route('process-payment') }}" class="space-y-4">
                                    @csrf
                                    <input type="hidden" name="payment_method" class="payment-method">
                                    <input type="hidden" name="leads_ids" value="{{ json_encode($data['leads']) }}">
                                    <div>
                                        <input id="card_holder_name" type="text" name="card_holder_name" placeholder="Card holder name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white">
                                    </div>
                                    <div id="card-element"></div>
                                    <div id="card-errors" role="alert"></div>
                                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Purchase</button>
                                    <button type="button" onclick="closeModal()" class="text-white bg-red-500 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach

        </div>
    @endif

    <!-- Stripe Script -->
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        let modal = document.getElementById('paymentModal');

        function openModal() {
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        let stripe   = Stripe("{{ env('STRIPE_KEY') }}");
        let elements = stripe.elements();
        let style    = {
            base    : {
                color           : '#32325d',
                fontFamily      : '"Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing   : 'antialiased',
                fontSize        : '16px',
                '::placeholder' : {
                    color : '#aab7c4'
                }
            },
            invalid : {
                color     : '#fa755a',
                iconColor : '#fa755a'
            }
        };
        let card     = elements.create('card', { style : style });
        card.mount('#card-element');

        document.getElementById('paymentForm').addEventListener('submit', function (e) {
            e.preventDefault();
            stripe.createPaymentMethod('card', card, {
                billing_details : { name : document.querySelector('input[name=card_holder_name]').value }
            }).then(function (result) {
                if ( result.error ) {
                    document.getElementById('card-errors').textContent = result.error.message;
                } else {
                    // Add paymentMethod to hidden input
                    let paymentMethodInput   = document.querySelector('.payment-method');
                    paymentMethodInput.value = result.paymentMethod.id;
                    // Manually submit the form to the intended endpoint
                    e.target.submit();
                }
            });
        });
    </script>

</x-app-layout>
