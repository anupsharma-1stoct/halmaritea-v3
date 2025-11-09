jQuery(document).ready(function($) {
  // Set the first item as open
  $('.info-accordion-content').first().show().addClass('open');
  $('.info-header').first().addClass('active');
  $('.info-header .info-plus').first().hide();
  $('.info-header .info-minus').first().show();

  // Set the rest items as closed
  $('.info-accordion-content').not(':first').hide().removeClass('open');
  $('.info-header').not(':first').removeClass('active');
  $('.info-header .info-plus').not(':first').show();
  $('.info-header .info-minus').not(':first').hide();

  $('.info-header').click(function() {
      var target = $(this).data('target');
      var iconPlus = $(this).find('.info-plus');
      var iconMinus = $(this).find('.info-minus');
      
      // Toggle current item
      $(target).slideToggle(300);
      iconPlus.toggle();
      iconMinus.toggle();
      
      // Toggle active class on current item
      $(this).toggleClass('active');
      
      // Close other items and update their icons and classes
      $('.info-accordion-content').not($(target)).slideUp(300).removeClass('open');
      $('.info-header').not($(this)).removeClass('active');
      $('.info-header .info-plus').not(iconPlus).show();
      $('.info-header .info-minus').not(iconMinus).hide();
  });
});
