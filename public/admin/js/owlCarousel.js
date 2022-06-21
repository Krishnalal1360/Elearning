$(document).ready(function () {
  var owl = $('.filter');
  owl.owlCarousel({
    margin: 10,
    nav: true,
    /*loop: false,*/
    margin: 10,
    dots: false,
    navText: [
      "<i class='fa fa-angle-left'></i>",
      "<i class='fa fa-angle-right'></i>"
    ],
    responsive: {
      0: {
        items: 1
      },
      600: {
        items: 2
      },
      1000: {
        items: 3
      },
      1500: {
        items: 4
      }
    }
  });

  //choices 
  var owlChoice = $('.choices');
  owlChoice.owlCarousel({
    margin: 10,
    nav: true,
    /*loop: true,*/
    margin: 20,
    dots: false,
    navText: [
      "<i class='fa fa-angle-left'></i>",
      "<i class='fa fa-angle-right'></i>"
    ],
    responsive: {
      0: {
        items: 1
      },
      600: {
        items: 2
      },
      900: {
        items: 2
      },
      1300: {
        items: 3
      },
      1600: {
        items: 4
      }
    }
  });

});
