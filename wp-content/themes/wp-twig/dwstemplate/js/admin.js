jQuery(document).ready(function($){
    // $("#mailid").bind('change keyup',function (){
    //     var userdata = this.value;
    //     var data = { 
    //         action: "dws_users",
    //         userdata:userdata,
    //     };

    //     $.post(dwsuser.ajaxurl, data, function(response) {
    //         $('.user-list').empty();
    //         $('.user-list').append(response);
    //     });
    // })

     $('body').on('submit','.descriptive-score',function(event){
       event.preventDefault();  
        console.log($(this))
        var point = $(this).find(".desc-score").val();
        var maxscore = $(this).find(".desc-score").data("max-score");
        console.log(maxscore);
        if(point <= maxscore){
            $(this).find('.button').prop('disabled',true)
            var id = $(this).find(".desc-score").data("id")
            var question_id = $(this).find(".desc-score").data("question-id")
            var data = { 
                action: "descriptive_score",
                id:id,
                question_id:question_id,
                point:point,
            };

            $.post(dwsuser.ajaxurl, data, function(response) {
                var selectid = '#question_id_'+question_id;
                $(selectid).attr('disabled',true)
                $('#custom-score').empty();
            $('#custom-score').append(response);

            });
        }else{
                    $(this).find('span').text('Please add score upto '+maxscore)

        }
    });


$("#quizcat").change(function() {
        var catid = this.value;
        var data = { 
            action: "dws_quizess",
            catid:catid,
        };

        $.post(dwsuser.ajaxurl, data, function(response) {

            $('.quizforms').empty();
            $('.quizforms').append(response);
        });
    });

    

    $('body').on('click', '.userlist li', function (){
        var usermail = $(this).text()
       // var userphno = $(this).data('phno')
        $('#mailid').val(usermail)
        //$('#phno').val(userphno)
        $('.user-list').empty()
    })

    
     // add to mail in textarea


    jQuery(':checkbox[name=application-list-addition]').on('click', function() {
        var assignedTo = $(':checkbox[name=application-list-addition]:checked').map(function() {
            return this.id
        }).get();
       var assignmail = jQuery("#mailid").val();
        if(assignmail.length<1){
             assignedTo = assignmail +','+ assignedTo;
        }
        jQuery("#mailid").val(assignedTo);
    });

    $("#start_date").datepicker({ dateFormat: 'yy-mm-dd' });
    $("#end_date").datepicker({ dateFormat: 'yy-mm-dd' });


    //job listing filter
    
    jQuery("#joblist-filter").click(function() {
    var jobid = $('#job-title-box option:selected').val();
    var startdate = $('#start_date').datepicker({ dateFormat: 'dd-mm-yy' }).val();
    var enddate = $('#end_date').datepicker({ dateFormat: 'yy-mm-dd' }).val();

    if(jobid != 0 || startdate != ""){
        var data = { 
            action: "dws_joblisting",
            jobid:jobid,
            startdate:startdate,
            enddate:enddate,
        };

        jQuery.post(dwsuser.ajaxurl, data, function(response) {
            jQuery('.job-listing-table').empty();
            jQuery('.job-listing-table').append(response);
        });
      }else{
        jQuery('.action-block .error-message').empty()
        jQuery('.action-block .error-message').append("Please choose job or start date")
      }
    });

$('body').on('click', '.question', function (){
    if($(this).is(":checked")) {
        $('.question-hidden').remove();
    }else{
        $('.input-message').append('<input type="hidden" class="question-hidden" name="question">')

    }
});
$("#send_user_notification").prop('checked', false)

$("#mail-form").submit(function(e) {
     var textareavalue = $.trim($("#mailid").val())
    if( textareavalue == ''){
         alert("Please add a mail ");
              e.preventDefault();
    }else{
        //$(this).find('.question').each(function () { 
            if($('.question').is(':checked')){
                return true;
            }else{
                alert("Please select at least one Quiz.");
                  e.preventDefault();
            }
      //  });
   }
});

jQuery('.delete-job-link').click(function(){
     if (!confirm("Do you want to delete")){
      return false;
    }
})


})

