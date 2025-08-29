"use strict";

function loadFont() {
  WebFont.load({
    google: {
      families: ['Montserrat:800']
    }
  });
}

jQuery(window).on('load', function () {

  if (window.innerWidth < 1024) {
    setTimeout(() => {
      loadFont()
    }, 3000)
  } else {
    loadFont();
  }

  var swiper = new Swiper('.dws-career .real-stories-real-customers__list .swiper-container', {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    breakpoints: {
      320: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 3,
      }
    }
  });

  if(jQuery(window).width() > 1200) {
    //banner image -  left to right
    gsap.fromTo(".banner-img img", {
      opacity: 0,
      x: -20
    }, {
      opacity: 1,
      x: 0,
      duration: 1,
      delay: 1
    });
    //banner title -  bottom to top
    gsap.fromTo(".banner-content .banner-title", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 0.5
    });

    //banner button -  bottom to top
    gsap.fromTo(".banner-content .btn", {
      opacity: 0,
      y: 20
    }, {
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1
    });
    //article writting service list -  bottom to top
    gsap.fromTo(".check-out-our-services-image--item", {
      opacity: 0.1,
      y: 20
    }, {
      scrollTrigger: {
        trigger: ".check-out-our-services-image--item"
      },
      opacity: 1,
      y: 0,
      duration: 1,
      delay: 1,
      stagger: {
        each: 0.2
      }
    });


  }

  function saveFormData(key, val) {
    sessionStorage.setItem(key, val);
  }
  function careerModal(formId) {
    jQuery.magnificPopup.open({
      type:'inline',
      midClick: true ,
      items: {
        src: formId
      },
      callbacks: {
        open: function() {
          var uname = sessionStorage.getItem('uname');
          if (uname) {
            jQuery(formId + ' .portal-form input[name="uname"]').val(uname)
          }

          var uphone = sessionStorage.getItem('uphone');
          if (uphone) {
            jQuery(formId + ' .portal-form input[name="uphone"]').val(uphone)
          }

          var umessage = sessionStorage.getItem('umessage');
          if (umessage) {
            jQuery(formId + ' .portal-form textarea').val(umessage);
          }

          jQuery(formId + ' .portal-form input[name="uname"]').on('change', function() {
            saveFormData('uname', jQuery(this).val())
          })
          jQuery(formId + ' .portal-form input[name="uphone"]').on('change', function() {
            saveFormData('uphone', jQuery(this).val())
          })
          jQuery(formId + ' .portal-form textarea').on('change', function() {

            saveFormData('umessage', jQuery(this).val())
          })

          jQuery(formId + ' .portal-form').validate({
            rules: {
              uname: "required",
              uphone: {
                required: true,
                minlength:10,
                maxlength:10,
                number: true
              },
              umessage: 'required',
              cvPath: "required"
            },
            messages: {
              uphone: 'Enter valid phone no'
            },
            submitHandler: function(form) {
              form.submit();
            }
           });
        }
      }
    });
  }

//job portal popup
jQuery('.requirement-area .btn').on('click', function(e) {
  e.preventDefault();
  var formId = jQuery(this).attr('href');
  careerModal(formId);
  sessionStorage.setItem('careerModalFormId', formId);
})

if (location.href.includes('code') && sessionStorage.getItem('careerModalFormId')) {
  careerModal(sessionStorage.getItem('careerModalFormId'));
}
});

jQuery('body').on('change','#cvupload',function(){
var filesize = this.files[0].size;
if(filesize>1000000) {
jQuery("#file_error").html("File size is greater than 2MB");
jQuery('.apply-for-a-job input[type="submit"]').prop('disabled', true);

} else{
    jQuery('.apply-for-a-job input[type="submit"]').prop('disabled', false);

}
});

jQuery('body').on('change','#cvupload',function(){
var allowedExtensions = /(\.jpeg|\.png|\.pdf)$/i;
var fileUpload = document.getElementById("cvupload");
var filePath = fileUpload.value;
if(!allowedExtensions.exec(filePath))
  {
      jQuery("#file_error").html("Please upload file having extensions .jpeg /.png/.pdf only.");
      fileUpload.value = '';
      return false;
  }
  else{
    jQuery("#file_error").html("");
  }
});

// jQuery('body').on('change','#jobph',function(){
  //   var allowedExtensions = /^(\+91[\-\s]?)?[0]?(91)?[789]\d{9}$/i;
  //   var phno = document.getElementById("jobph");
  //   var phoneNo = phno.value;
  //   if(!allowedExtensions.test(phoneNo))
  //   {
  //       jQuery("#file_error1").html("Phone no must be Indian");
  //       phno.value = '';
  //       return false;
  //   }
  // })

// Filesize at career page
var uploadField = document.getElementById("jobfile");

uploadField.onchange = function() {
    if(this.files[0].size > 2000000){
       alert("Maximum 2mb file allowed");
       this.value = "";
    };
};
