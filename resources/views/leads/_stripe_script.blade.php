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

