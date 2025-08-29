
function loadFont() {
  WebFont.load({
    google: {
      families: ['Montserrat:800', 'Sail']
    }
  });
}

jQuery(document).ready(function ($) {
  loadFont();
  // Start timer
  var timer = null;
  jQuery(".ays_next").click(function () {

        if($('.ays-questions-container .step.active-step').length > 1) {
          $( ".step.active-step:first" ).removeClass("active-step");
        }
      

    if (timer) {
      clearInterval(timer)
    }
    
    setTimeout(function() {

      var activeStep = jQuery(".ays-questions-container .step.active-step");
      var step = jQuery(".ays-questions-container .step");
      var dataid = activeStep.attr("data-question-id");
      var count = 0;
      if (typeof dataid != "undefined" && activeStep.find('.counterwrapper')) {
        var count = +activeStep.find(".counter").text();
      }

      if (count != 0) {
        timer = setInterval(function () {
          activeStep.find(".counter").html(count--);
          if (count == 0) {
            clearTimeout(timer);
            activeStep.find('.ays_next.action-button').click();
          }
        }, 1000);
      }

    }, 300)



  });
  // end timer



  jQuery('.ays_buttons_div .start_button').on('click', function () {
    if (jQuery('.meta-top-text').length && jQuery('.meta-top-text')) {
      jQuery('body').addClass('page-type-objective');
    }
  });
  jQuery('.ays_buttons_div .ays_finish').on('click', function () {
    if (jQuery(".ays_thank_you_fs").length && !jQuery(".ays-quiz-container").hasClass('ays-thank-you-container')) {
      jQuery(".ays-quiz-container").addClass('ays-thank-you-container');
    }

  });
  jQuery('#ays-quiz-container-4 .ays_buttons_div .ays_finish').on('click', function () {
    if (jQuery("body").hasClass('page-type-objective')) {
      jQuery("body").addClass('descriptive-result-page');
    }
  });
  if (jQuery(".upload-documents").length) {
    jQuery("body").addClass("upload-info-page");
    /*jQuery(".upload-form input[type='file']").on('change', function (e) {
      var fileName = e.target.files[0].name;
      jQuery(this).siblings(".upload-custom-text").after('<span class="upload-value">' + fileName + '</span>');
    });*/

    // Custom file validation
    /*function validateUploadForm(el, v) {
      var v = v && v[0] ? v[0] : null;
      var hasError = false;
      var extenstions = ['.doc', '.docx', '.pdf', '.png', '.jpg', 'jpeg'];
      if (!v) {
        jQuery(el).next('.error-message').html('This field is required!');
        hasError = true;
        return hasError;
      }

      var isExtenstionMatched = false;
      extenstions.forEach(ext => {
        if (v.name.includes(ext)) {
          isExtenstionMatched = true;
        }
      });*/

      let checkArr=[];
      let resumeArr=[];
      let identityArr=[];
      let resume_field_empty='';
      let identity_field_empty='';

      jQuery('.resume-file').on('change', function (e) {
        let resume_file=e.target.files[0].name;
        let resume_file_ext=resume_file.split('.')[1];
        if(resume_file_ext==='doc' || resume_file_ext==='docx' || resume_file_ext==='pdf' || resume_file_ext==='png' || resume_file_ext==='jpg' || resume_file_ext==='jpeg')
        {
          if(resumeArr.length===0){
            resumeArr.push(resume_file_ext);
          }
          else{
            resumeArr.splice(0,1,resume_file_ext);
          }

        
          console.log('Res:'+resumeArr);
          console.log('Res len:'+resumeArr.length);
  
          checkArr.push(true);
          resume_field_empty=false;
          jQuery('.res-upload-value-show').addClass('resume-upload-value');
          jQuery('.res-upload-value-show').text(resume_file);
          jQuery('.resume-file_error').html('');
        }
        else{
          resumeArr.splice(0,1);
          jQuery('.res-upload-value-show').addClass('resume-upload-value');
          jQuery('.res-upload-value-show').text(resume_file);
          jQuery('.resume-file_error').html('Wrong format!!');
          resume_field_empty=true;
        }

     });

     jQuery('.identity-file').on('change', function (e) {
      let identity_file=e.target.files[0].name;

      let identity_file_ext=identity_file.split('.')[1];
      if(identity_file_ext==='doc' || identity_file_ext==='docx' || identity_file_ext==='pdf' || identity_file_ext==='png' || identity_file_ext==='jpg' || identity_file_ext==='jpeg')
      {
        if(identityArr.length===0){
          identityArr.push(identity_file_ext);
        }
        else{
          identityArr.splice(0,1,identity_file_ext);
        }

        console.log('iden:'+identityArr);
        console.log('iden len:'+identityArr.length);

        checkArr.push(true);
        identity_field_empty=false;
        jQuery('.iden-upload-value-show').addClass('identity-upload-value');
        jQuery('.iden-upload-value-show').text(identity_file);
        jQuery('.identity-file_error').html('');
      }
      else{
        identityArr.splice(0,1);
        jQuery('.iden-upload-value-show').addClass('identity-upload-value');
        jQuery('.iden-upload-value-show').text(identity_file);
        jQuery('.identity-file_error').html('Wrong format!!');
        identity_field_empty=true;
      }

    });


    jQuery('.resume-file, .identity-file').on('change', function (e) {
      if(resumeArr.length===1 && identityArr.length===1){
        jQuery(".upload-form input[type='submit']").addClass('btndenabled');
      }
      else{
        jQuery(".upload-form input[type='submit']").removeClass('btndenabled');
      }
    });


     
    jQuery('.upload-form').on('submit', function (e) {
      if (resumeArr.length<1 || identityArr.length<1) {
        e.preventDefault();
        
        if(resume_field_empty==='' && identity_field_empty===false){
          jQuery('.resume-file_error').html('Resume field is required!');
        }
        else if(resume_field_empty===true && identity_field_empty===false){
          jQuery('.resume-file_error').html('Resume field is required with correct file format!');
        }
        else if(resume_field_empty===true && identity_field_empty===''){
          jQuery('.identity-file_error').html('Identity field is required!');
          jQuery('.resume-file_error').html('Resume field is required with correct file format!');
        }
        else if(identity_field_empty==='' && resume_field_empty===false){
          jQuery('.identity-file_error').html('Identity field is required!');
        }
        else if(identity_field_empty===true && resume_field_empty===false){
          jQuery('.identity-file_error').html('Identity field is required with correct file format!');
        }
        else if(identity_field_empty===true && resume_field_empty===''){
          jQuery('.resume-file_error').html('Resume field is required!');
          jQuery('.identity-file_error').html('Identity field is required with correct file format!');
        }
        else if(identity_field_empty===true && resume_field_empty===true){
          jQuery('.resume-file_error').html('Resume field is required with correct file format!');
          jQuery('.identity-file_error').html('Identity field is required with correct file format!');
        }
        else{
          jQuery('.error-message').html('Field is required!');
        }
       
      }
      else{
        e.target.submit();
      }


    });
  }


});


// popup

// jQuery extend functions for popup
(function ($) {
  jQuery.fn.openPopup = function (settings) {
    var elem = jQuery(this);
    // Establish our default settings
    var settings = jQuery.extend({
      anim: 'fade'
    }, settings);
    elem.show();
    elem.find('.popup-content').addClass(settings.anim + 'In');
  }

  jQuery.fn.closePopup = function (settings) {
    var elem = jQuery(this);
    console.log(elem)
    // Establish our default settings
    var settings = jQuery.extend({
      anim: 'fade'
    }, settings);
    elem.find('.popup-content').removeClass(settings.anim + 'In').addClass(settings.anim + 'Out');

    setTimeout(function () {
      elem.hide();
      elem.find('.popup-content').removeClass(settings.anim + 'Out')
    }, 500);
  }
}(jQuery));


// Click functions for popup
jQuery('#open-popup').on('click', function () {
  jQuery('#' + jQuery(this).data('id')).openPopup({
    anim: (!jQuery(this).attr('data-animation') || jQuery(this).data('animation') == null) ? 'fade' : jQuery(this).data('animation')
  });
});
jQuery('.close-popup').click(function () {
  jQuery('#' + jQuery(this).data('id')).closePopup({
    anim: (!jQuery(this).attr('data-animation') || jQuery(this).data('animation') == null) ? 'fade' : jQuery(this).data('animation')
  });
});
jQuery('.start_button').click(function () {
  jQuery('.single-quiz-wrapper').remove()
})

function openForm(formId) {
  jQuery.magnificPopup.open({
    type: 'inline',
    midClick: true,
    items: {
      src: formId
    },
    callbacks: {
      open: function () {
        jQuery(formId).find('.mo_send_otp_button')
          .on('click', function () {
            jQuery('.error-message').html('');

            setInterval(function () {
              if (jQuery('.success-mesage').html() === 'OTP verified') {
                jQuery('.error-message').html('');
              }
            }, 1000);
          });
      }
    }
  })
}

if (jQuery(".button-info .btn-primary-blue").length) {
  //jQuery(".button-info .btn-primary-blue").magnificPopup();
}

jQuery('.ays-text-input').on("cut copy paste", function (e) {
  e.preventDefault();
});

jQuery('#verify-phno').keyup(function () {
  var phno = jQuery(this).val()
  if (phno.length == 13) {
    var firstpart = phno.substring(0, 3);
    var lastpart = phno.substring(3, 13);

    var intRegex = /^\d+$/;
    if (firstpart == "+91" && intRegex.test(lastpart)) {
      jQuery(".mo_send_otp_button").prop("disabled", false);
      jQuery(".error-message").text("Phone number is valid")
    } else {
      jQuery(".mo_send_otp_button").prop("disabled", true);
      jQuery(".error-message").text("Phone number should be 10 digits with +91 country code.");
    }

  } else {
    jQuery(".mo_send_otp_button").prop("disabled", true);
    jQuery(".error-message").text("Phone number should be 10 digits with +91 country code.")

  }
})



jQuery(".check-button").click(function (e) {

  e.preventDefault();
  var customer_wordcount = jQuery("#customer_wordcount").val();
  var variation = jQuery('.variation_id').val();

  var productid = jQuery("input[name=product_id]").val();
  var totalquantity = jQuery("input.input-text.qty.text").val();
  var taotalwordcount = customer_wordcount * totalquantity;
  if (variation == 0) {
    jQuery('.error-message').empty()
    jQuery('.error-message').append("Choose a variation")
    return false;
  }

  if (customer_wordcount != "") {
    jQuery('.error-message').empty()

    var data = {
      action: "dws_product_pricecalcuating",
      customer_wordcount: customer_wordcount,
      variation: variation,
      productid: productid,
      totalquantity: totalquantity,

    };

    jQuery.post(dwsfrontend.ajaxurl, data, function (response) {
      console.log(response)
      jQuery(".single-total-price").empty()
      jQuery(".single-total-price").append(response)
      jQuery(".button.single_add_to_cart_button.button.alt").css("display", "block")
    });
  } else {
    jQuery('.error-message').empty()
    jQuery('.error-message').append("Please add word count")
  }
});

jQuery(".woocommerce .quantity .qty").bind('keyup mouseup', function () {
  jQuery(".single-product button.single_add_to_cart_button.button.alt").css("display", "none")
});

jQuery(".variations select").on('change', function () {
  var variation = jQuery(this).val()
  jQuery(".name-category").text(variation)
  jQuery(".single-product button.single_add_to_cart_button.button.alt").css("display", "none")
});

jQuery("#alg_checkout_files_upload_form_1").insertAfter(".woocommerce-additional-fields")



jQuery('body').on('click', '.mo_verify_otp_button', function () {
  jQuery("#verify-phno").prop("readonly", "true")
})

var i = 0;
jQuery("section.related.products li").each(function () {
  var $this = jQuery(this).children(".woocommerce-LoopProduct-link")
  jQuery(this).find(".price").insertAfter($this)
  jQuery(this).find(".woocommerce-loop-product__title").insertAfter($this)
  jQuery(this).find(".product_type_variable").text("Check")


})


jQuery('#express_checkoutfile').on('change', function () {
  Object.values(this.files).forEach(function (file) {
    if (file.type == 'application/pdf') {
      jQuery('.error-message').empty()
      jQuery('#place_order').hide()
    } else {
      jQuery('.error-message').empty()
      jQuery('.error-message').append("Choose a pdf file")
      jQuery('#place_order').show()

      return false;
    }
  })
})


jQuery(document).ready(function ($) {
  $('.woocommerce-form-login__submit').on('click', function (e) {
    if (grecaptcha.getResponse() == "") {
      $('.woocommerce-notices-wrapper').append('<ul class="woocommerce-error" role="alert"><li><strong>Error:</strong> Invalid Captcha </li></ul>')
      return false;
    }
  });
});