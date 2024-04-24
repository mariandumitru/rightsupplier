<x-app-layout>
    <script src="https://js.stripe.com/v3/"></script>

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Order Items (Left Part) -->
            <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-medium mb-4">Your Order</h2>
                <h2 class="text-lg font-medium mb-4">Unlock lead for {{ $price }} eur</h2>
            </div>

            <!-- Payment Form (Right Part) -->
            <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-medium mb-4">Payment</h2>

                <form method="post" action="{{ route('process-payment') }}" id="lead-payment-form">
                    @csrf
                    <div>
                        <input id="card_holder_name" type="text" name="card_holder_name"
                               placeholder="Card holder name"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                    <input type="hidden" name="price" value="{{ $price }}">
                    <input type="hidden" name="buyer_id" value="{{ $lead->buyer->id }}">
                    <input type="hidden" name="categories_ids" value="{{ $subCategoriesIds }}">

                    <input type="hidden" name="unit"
                           value="{{ \App\Services\Purchase\PurchaseServiceInterface::EURO_UNIT }}">
                    <input type="hidden" name="payment_method" class="payment-method">
                    <!-- Card Payment Input -->
                    <div class="mb-4">
                        <div id="card-element" class="p-2 border rounded"></div>
                        <div id="card-errors" role="alert" class="text-red-500 mt-2"></div>
                    </div>

                    <x-primary-button class="w-full mt-6">
                        Buy now for {{ $price }} eur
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

            document.getElementById('lead-payment-form').addEventListener('submit', function (e) {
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
            open3DSecureModalForLead("{{ session('trigger_3d_secure') }}");
            @endif

            function open3DSecureModalForLead(clientSecret) {
                stripe.confirmCardPayment(clientSecret).then(function (result) {
                    if ( result.error ) {
                        document.getElementById('card-errors').textContent = result.error.message;
                    } else {
                        if ( result.paymentIntent.status === 'succeeded' ) {
                            window.location.href = '/purchases/payment/complete?payment_intent=' + result.paymentIntent.id + '&lead_id=' + {{ $lead->id }};
                        }
                    }
                });
            }
        </script>
    </div>
</x-app-layout>
