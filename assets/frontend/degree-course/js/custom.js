$(document).ready(function () {
  // Initialize Magnific Popup Gallery
  $('.popup-gallery').magnificPopup({
    delegate: 'a', // Selector for child elements (the <a> tags)
    type: 'image',
    tLoading: 'Loading image #%curr%...',
    mainClass: 'mfp-img-mobile',
    gallery: {
      enabled: true, // Enable gallery functionality (previous/next buttons)
      navigateByImgClick: true,
      preload: [0, 1] // Will preload 0 - before current, and 1 after the current image
    },
    image: {
      tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
      // Use the 'title' attribute of the <a> tag as the caption
      titleSrc: function (item) {
        return item.el.attr('title');
      }
    }
  });
});


// $('.hero-carousel').owlCarousel({
//   items: 1,
//   loop: true,
//   autoplay: false,
//   autoplayTimeout: 3000,
//   autoplayHoverPause: true,

//   nav: false,
//   dots: true,

//   animateOut: 'fadeOut',
//   animateIn: 'fadeIn',

//   responsive: {
//     0: { items: 1 },
//     768: { items: 1 },
//     1200: { items: 1 }
//   }
// });


$('.hero-carousel').owlCarousel({
  items: 1,
  loop: true,
  nav: true,
  autoplay: true,
  autoplayTimeout: 2000,
  autoplayHoverPause: true,
  navText: [
    "<span class='owl-prev-btn'>&#10094;</span>",
    "<span class='owl-next-btn'>&#10095;</span>"
  ],
  dots: true,

  animateOut: 'fadeOut',
  animateIn: 'fadeIn',

  responsive: {
    0: { items: 1 },
    768: { items: 1 },
    1200: { items: 1 }
  }
});


$('.cert-popup').magnificPopup({
  type: 'image',
  gallery: {
    enabled: true
  },
  mainClass: 'mfp-fade',
  removalDelay: 300,
  closeOnContentClick: true,
  image: {
    verticalFit: true
  }
});