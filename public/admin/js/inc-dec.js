$(document).ready(function() {
  var quantitiy = 0;
  $('.quantity-right-plus').click(function(e) {
    // Stop acting like a button
    e.preventDefault();
    // Get the field name
    var quantity = parseInt($('.input-number').val());

    // If is not undefined

    $('.input-number').val(quantity + 1);

    // Increment
  });

  $('.quantity-left-minus').click(function(e) {
    // Stop acting like a button
    e.preventDefault();
    // Get the field name
    var quantity = parseInt($('.input-number').val());

    // If is not undefined

    // Increment
    if (quantity > 0) {
      $('.input-number').val(quantity - 1);
    }
  });
});
