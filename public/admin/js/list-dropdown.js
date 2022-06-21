$(function() {
  $('.dropdown-menu a').click(function() {
    $('.btn').text($(this).text());
    $('.btn').val($(this).text());
  });
});
