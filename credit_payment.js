document.getElementById('payButton').addEventListener('click', function() {
    // Get form data
    var formData = new FormData(document.getElementById('creditCardForm'));
    var cardnumber = document.getElementById('card_number').value;
    var expiration_date = document.getElementById('expiration_date').value;
    var cvv = document.getElementById('cvv').value;
    if(cardnumber === "" || expiration_date === "" || cvv === ""){
        alert('please filled your details');
        return false;
    }
    // Send form data to server for processing
    fetch('credit_payment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Payment successful
            window.location.href = 'otp_generation.html';
        } else {
            // Payment failed
            alert('Payment failed. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
