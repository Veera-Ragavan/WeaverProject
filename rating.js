

document.addEventListener('DOMContentLoaded', function() {
  var formData = new FormData(document.getElementById('ratingForm'));
  const stars = document.querySelectorAll('.star');
  const ratingMessage = document.getElementById('rating-message');
  const ratingForm = document.getElementById('rating-form');

  stars.forEach(star => {
    star.addEventListener('click', function() {
      const value = parseInt(this.getAttribute('data-value'));
      setRating(value);
    });
  });

  ratingForm.addEventListener('submit', function(event) {
     // Prevent the default form submission

    const ratingValue = document.getElementById('rating-value').value;
    const feedbackValue = document.getElementById('feedback').value;

    saveRatingAndFeedback(ratingValue, feedbackValue);
  });

  function setRating(value) {
    stars.forEach(star => {
      if (parseInt(star.getAttribute('data-value')) <= value) {
        star.classList.add('active');
      } else {
        star.classList.remove('active');
      }
    });
    document.getElementById('rating-value').value = value; // Set the rating value in a hidden input field
  }

  document.getElementById('payButton').addEventListener('click', function() {
// Send form data to server for processing
fetch('rating.php', {
  method: 'POST',
  body: formData
})
.then(response => response.json())
.then(data => {
  if (data.success) {
      // Payment successful
      alert('Your Feedback is submitted Successfully!');
  } else {
      // Payment failed
      alert('your Feedback is not submitted.');
  }
})
.catch(error => {
  console.error('Error:', error);

        
    });
  });
});
