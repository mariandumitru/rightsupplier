<x-app-layout>
    <script src="https://js.stripe.com/v3/"></script>

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Order Items (Left Part) -->
            <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-medium mb-4">Your Order</h2>
                <h2 class="text-lg font-medium mb-4">Buy 50 credits for 45 eur</h2>
            </div>

            @if (session('error'))
                <div
                    class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800"
                    role="alert">
                    <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                         fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                    </svg>
                    <span class="sr-only">Info</span>
                    <div>
                        {{ __('categories.pending_subcategory_success') }}
                    </div>
                </div>
            @endif

            <!-- Payment Form (Right Part) -->
            <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-medium mb-4">Payment</h2>

                <form method="post" action="{{ route('process-credits-payment') }}" id="credits-payment-form">
                    @csrf
                    <div>
                        <input id="card_holder_name" type="text" name="card_holder_name"
                               placeholder="Card holder name"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <input type="hidden" name="price" value="45">
                    <input type="hidden" name="payment_method" class="payment-method">
                    <!-- Card Payment Input -->
                    <div class="mb-4">
                        <div id="card-element" class="p-2 border rounded"></div>
                        <div id="card-errors" role="alert" class="text-red-500 mt-2"></div>
                    </div>

                    <x-primary-button class="w-full mt-6">
                        Buy now for 45 eur
                    </x-primary-button>
                </form>
            </div>
        </div>
        <script src="https://js.stripe.com/v3/"></script>
        <script>
            let stripePublicKey = "{{ config('stripe.publishable') }}";
            let stripe          = Stripe(stripePublicKey);
            let elements        = stripe.elements();

            let style = {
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
            let card  = elements.create('card', { style : style });
            card.mount('#card-element');

            document.getElementById('credits-payment-form').addEventListener('submit', function (e) {
                e.preventDefault();
                stripe.createPaymentMethod('card', card, {
                    billing_details : { name : document.querySelector('input[name=card_holder_name]').value }
                }).then(function (result) {
                    if ( result.error ) {
                        document.getElementById('card-errors').textContent = result.error.message;
                    } else {
                        let paymentMethodInput   = document.querySelector('.payment-method');
                        paymentMethodInput.value = result.paymentMethod.id;
                        e.target.submit();
                    }
                });
            });

            @if(session('trigger_3d_secure'))
            open3DSecureModalForCredits("{{ session('trigger_3d_secure') }}");
            @endif

            function open3DSecureModalForCredits(clientSecret) {
                stripe.confirmCardPayment(clientSecret).then(function (result) {
                    if ( result.error ) {
                        document.getElementById('card-errors').textContent = result.error.message;
                    } else {
                        if ( result.paymentIntent.status === 'succeeded' ) {
                            window.location.href = "/credits/complete/45?payment_intent=" + result.paymentIntent.id;
                        }
                    }
                });
            }
        </script>
    </div>
</x-app-layout>
