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

                        <button onclick="openModal()"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-6">
                            {{ __('Unlock lead for EUR 10') }}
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

                <div id="paymentModal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center">
                    <div class="bg-white p-8 rounded-lg shadow-lg">
                        <form id="paymentForm" method="POST" action="{{ route('process-payment') }}" class="card-form space-y-4">
                            @csrf
                            <input type="hidden" name="payment_method" class="payment-method">
                            <input type="hidden" name="leads_ids" value="{{ json_encode($data['leads']) }}">
                            <div class="flex flex-col">
                                <label for="card_holder_name" class="text-lg font-medium">Card holder name</label>
                                <input id="card_holder_name" type="text" name="card_holder_name" placeholder="Card holder name"
                                       required class="StripeElement p-2 border rounded m-3">
                            </div>
                            <div id="card-element" class="p-2 border rounded"></div>
                            <div id="card-errors" role="alert" class="text-red-500 mt-2"></div>
                            <button type="submit"
                                    class="inline-flex items-center justify-center w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md text-lg">
                                Purchase
                            </button>
                        </form>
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
