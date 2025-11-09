jQuery(document).ready(function($) {
  // Set the first item as open
  $('.accordion-content').first().show().addClass('open');
  $('.accordion-header').first().addClass('active');
  $('.accordion-header .plus-icon').first().hide();
  $('.accordion-header .minus-icon').first().show();

  $('.accordion-header').click(function() {
      var target = $(this).data('target');
      var iconPlus = $(this).find('.plus-icon');
      var iconMinus = $(this).find('.minus-icon');
      
      // Toggle current item
      $(target).slideToggle(300);
      iconPlus.toggle();
      iconMinus.toggle();
      
      // Toggle active class on current item
      $(this).toggleClass('active');
      
      // Close other items and update their icons and classes
      $('.accordion-content').not($(target)).slideUp(300).removeClass('open');
      $('.accordion-header').not($(this)).removeClass('active');
      $('.accordion-header .plus-icon').not(iconPlus).show();
      $('.accordion-header .minus-icon').not(iconMinus).hide();
  });
});
