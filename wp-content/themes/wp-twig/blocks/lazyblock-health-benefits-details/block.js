jQuery(document).ready(function($) {
  // Set the first item as open
  $('.expanded-area').first().show().addClass('open');
  $('.benefit-header').first().addClass('active');
  $('.benefit-header .plus-icon').first().hide();
  $('.benefit-header .minus-icon').first().show();

  $('.benefit-header').click(function() {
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
      $('.expanded-area').not($(target)).slideUp(300).removeClass('open');
      $('.benefit-header').not($(this)).removeClass('active');
      $('.benefit-header .plus-icon').not(iconPlus).show();
      $('.benefit-header .minus-icon').not(iconMinus).hide();
  });
});
