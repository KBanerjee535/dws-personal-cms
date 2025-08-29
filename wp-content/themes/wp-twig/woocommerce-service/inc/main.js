jQuery(document).ready(function ($) {
    

    $('.update-cart').on('click',function(event)
    {
        event.preventDefault(); 
         var hrf=$(this).attr('href');
        var data = {
                action: "ws_service_callback",
            };
            $.post(wssettings.ajaxurl, data, function (res) 
            {
                window.location=hrf;
            });

       
    });
     $('.checkout-button').on('click',function(event)
    {
        event.preventDefault(); 
         var hrf=$(this).attr('href');
        var data = {
                action: "ws_service_unset",
            };
            $.post(wssettings.ajaxurl, data, function (res) 
            {

                window.location=hrf;
            });

       
    });
    // $('#ws-cart-form .sub_price').change(function () {
    // $('.checkout-button').click(function () {
    //     var price = $('#ws-cart-form .sub_price:checked').val();
    //     var name = $('#ws-cart-form .sub_price:checked').data("name")
    //     console.log(price);
    //     console.log(name);

    //     var data = {
    //         action: "ws_service_callback",
    //         data_price: price,
    //         data_name: name
    //     };
    //     $.post(ws_ajax_object.ajax_url, data, function (res) {
    //         console.log(res);
    //     });
    // });
});