// Calling ajax function 'ajaxremoveproduct' for the removal of all the sample-packs if the last remaining main product is removed.
jQuery(document).ready(function ($) {
  // When page onload:
  var data = {
    action: "ajaxremoveproduct",
    variationId: "null_id",
  };

  $.post(ajax_object.ajaxurl, data, function (res) {
    console.log(" onload: " + res);
    if (res == "Only-sample-packs-in-cart") {
      jQuery(".wc-proceed-to-checkout a").remove();
      jQuery(".wc-proceed-to-checkout").html(
        "<p class='checkout-no-main-product'>You cannot checkout only with sample packs!</p>"
      );
    }
  });

  // When cart item remove link is clicked:
  $(".product-remove .remove").on("click", function (event) {
    event.preventDefault();

    var variation_id = $(this).data("variation_id");
    console.log("variation_id : " + variation_id);

    var data = {
      action: "ajaxremoveproduct",
      variationId: parseInt(variation_id),
    };

    $.post(ajax_object.ajaxurl, data, function (res) {
      console.log(" click: " + res);
      if (res == "Only-sample-packs-in-cart") {
        jQuery(".wc-proceed-to-checkout a").remove();
        jQuery(".wc-proceed-to-checkout").html(
          "<p class='checkout-no-main-product'>You cannot checkout only with sample packs!</p>"
        );
      }
      location.reload();
    });
  });
});
