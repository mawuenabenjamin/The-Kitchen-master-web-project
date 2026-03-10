  // Function to get URL parameters
  function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

// Set the phone and amount from URL parameters
document.addEventListener('DOMContentLoaded', function() {
    const phone = getQueryParam('phone');
    const amount = getQueryParam('amount');

    if (phone) {
        document.getElementById('phone-number').value = phone;
    }
    if (amount) {
        document.getElementById('amount').value = amount;
    }
});

const paymentForm = document.getElementById('paymentForm');
paymentForm.addEventListener("submit", payWithPaystack, false);

function payWithPaystack(e) {
    e.preventDefault();

    let handler = PaystackPop.setup({
        key: '', // Replace with your public key
        email: document.getElementById("email-address").value,
        amount: document.getElementById("amount").value * 100,
        currency: 'GHS',
        ref: '' + Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference
        onClose: function() {
            alert('Window closed.');
        },
        callback: function(response) {
            let message = 'Payment complete! Reference: ' + response.reference;
            alert(message);
            window.location.href='index.html?message=Payment%20successful!%20Your%20food%20will%20be%20delivered%20soon.';
        }
    });

    handler.openIframe();
}
