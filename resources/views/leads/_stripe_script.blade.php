<script src="https://js.stripe.com/v3/"></script>
<script>
    let modal = document.getElementById('paymentModal');

    function openModal() {
        modal.classList.remove('hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
    }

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

    let card = elements.create('card', { style : style });
    card.mount('#card-element');

    document.getElementById('paymentForm').addEventListener('submit', function (e) {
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

    function open3DSecureModal(clientSecret, leadsIds) {
        document.getElementById('3d-secure-modal').classList.remove('hidden');

        stripe.confirmCardPayment(clientSecret).then(function (result) {
            if ( result.error ) {
                document.getElementById('3d-secure-errors').textContent = result.error.message;
            } else {
                window.location.href = '/purchases/payment/complete?payment_intent=' + result.paymentIntent.id + '&leads_ids=' + encodeURIComponent(JSON.stringify(leadsIds));
            }
        });
    }

    @if(session('trigger_3d_secure'))
        open3DSecureModal("{{ session('trigger_3d_secure') }}", {{ $data['leads'] }});
    @endif
</script>
