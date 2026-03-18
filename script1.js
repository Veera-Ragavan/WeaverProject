document.addEventListener('DOMContentLoaded', function() {
   // Select the main image and all sub-images
   let mainImage = document.querySelector('.quick-view .box .row .image-container .main-image img');
   let subImages = document.querySelectorAll('.quick-view .box .row .image-container .sub-image img');

   // Loop through each sub-image and attach a click event listener
   subImages.forEach(subImage => {
      console.log('Attaching event listener to sub-image:', subImage);
      subImage.addEventListener('click', function() {
          console.log('Sub-image clicked:', subImage.src);
          mainImage.src = subImage.src;
      });
  });
  
});