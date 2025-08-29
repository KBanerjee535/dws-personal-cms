<?php

class MailUser {
    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'dWsMailMenu' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__,'dwsEnqueScript' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__,'dwsEnqueFrontend' ) );
        add_action( 'wp_ajax_dws_users', array( __CLASS__,'dws_users' ) );
        add_action( 'wp_ajax_nopriv_dws_users', array( __CLASS__,'dws_users' ) );
        add_action( 'wp_ajax_my_dws_users', array( __CLASS__,'dws_users' ) );
        add_action( 'wp_ajax_dws_quizess', array( __CLASS__,'dws_quizess' ) );
        add_action( 'wp_ajax_nopriv_dws_quizess', array( __CLASS__,'dws_quizess' ) );
        add_action( 'wp_ajax_my_dws_quizess', array( __CLASS__,'dws_quizess' ) );
        add_action( 'wp_ajax_nopriv_descriptive_score', array( __CLASS__,'descriptive_score' ) );
        add_action( 'wp_ajax_descriptive_score', array( __CLASS__,'descriptive_score' ) );
        add_action( 'wp_ajax_nopriv_dws_uploadfrom_checkout', array( __CLASS__,'dws_uploadfrom_checkout' ) );
        add_action( 'wp_ajax_dws_uploadfrom_checkout', array( __CLASS__,'dws_uploadfrom_checkout' ) );
        add_action( 'init', array( __CLASS__,'dws_alter_table' ) );
        add_filter( 'wp_mail_content_type',array( __CLASS__,'dws_set_content_type' ) );


    }

    Public static  function dws_set_content_type(){
    return "text/html";
    }
    Public static function dws_alter_table(){
        global $wpdb;
        $tableprefix=  $wpdb->prefix;
        $tablename = $wpdb->prefix.'aysquiz_quizes';
        if($wpdb->get_var("SHOW TABLES LIKE '$tablename'") == $tablename) {
             $column = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = %s AND TABLE_NAME = %s AND COLUMN_NAME = %s ",
            DB_NAME, $tablename, 'time_pquestions'
        ) );
        if (  empty( $column ) ) {
            $wpdb->query("ALTER TABLE $tablename ADD time_pquestions INT(11) NULL");
        }
        }
        $tablepost = $wpdb->prefix.'posts';

        if($wpdb->get_var("SHOW TABLES LIKE '$tablepost'") == $tablepost) {
             $column = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = %s AND TABLE_NAME = %s AND COLUMN_NAME = %s ",
            DB_NAME, $tablepost, 'user_ip'
        ) );


        if (  empty( $column ) ) {
            $wpdb->query("ALTER TABLE $tablepost ADD user_ip JSON NULL");
        }
        }

        // $tablejob = $wpdb->prefix.'jobapplication';

        // if($wpdb->get_var("SHOW TABLES LIKE '$tablejob'") == $tablejob) {
        //      $column = $wpdb->get_results( $wpdb->prepare(
        //     "SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = %s AND TABLE_NAME = %s AND COLUMN_NAME = %s ",
        //     DB_NAME, $tablejob, 'application_time'
        // ) );


        // if (  empty( $column ) ) {
        //     $wpdb->query("ALTER TABLE $tablejob ADD application_time date NULL");
        // }
        // }



    }
    public static function dwsEnqueScript(){
        wp_register_script( 'dws_custom_script', get_template_directory_uri().'/dwstemplate/js/admin.js', array(), '1.0' );
        
        wp_localize_script('dws_custom_script','dwsuser',array( 'ajaxurl' => admin_url( 'admin-ajax.php' ))
        );
        
        wp_enqueue_script('dws_custom_script');

        wp_register_style( 'admin_css', get_template_directory_uri() . '/dwstemplate/css/admin.css', array(), '1.0.0' );
        wp_enqueue_style( 'admin_css', get_template_directory_uri() . '/dwstemplate/css/admin.css', array(), '1.0.0' );

        wp_enqueue_script( 'jquery-ui-datepicker' );

        // You need styling for the datepicker. For simplicity I've linked to the jQuery UI CSS on a CDN.
        wp_register_style( 'jquery-ui', get_template_directory_uri() . '/dwstemplate/css/datepicker.css' );
        wp_enqueue_style( 'jquery-ui' );
    }

    Public static function dwsEnqueFrontend(){

      if(is_page("4297")||is_singular('quizpage')||is_page("4525")|| is_woocommerce()|| is_cart() || is_checkout()){

        wp_enqueue_style(
          'frontend-style',
          get_template_directory_uri() . '/dwstemplate/css/custom.css'
        );
        wp_register_script( 'frontend-js', get_template_directory_uri().'/dwstemplate/js/custom.js',  array( 'jquery' ), null, true );
        wp_localize_script(
          'frontend-js',
          'dwsfrontend',
          array( 'ajaxurl' => admin_url( 'admin-ajax.php' ))
      );
        wp_enqueue_script( 'frontend-js' );
        wp_enqueue_script( 'webfont-js' );

    } else{
        wp_dequeue_script( 'customForm' );
        wp_deregister_script( 'customForm' );
        wp_deregister_script( 'wp-i18n' );
        wp_dequeue_script( 'wp-i18n' );
        wp_dequeue_script('c4wp_google_recaptcha');
      }
    }
    public static function dWsMailMenu() {
        // add_menu_page(
        //     __( 'Mail User', 'dws' ),
        //     __( 'Mail User', 'dws' ),
        //     'manage_options',
        //     'mail-user',
        //     array( __CLASS__, 'generateMail' ),
        //     'dashicons-tagcloud',
        //     6
        // );

    add_menu_page(
         __( 'Examinee', 'dws' ),
         __( 'Examinee', 'dws' ),
         'manage_options',
         'manage-examinee',
         array( __CLASS__, 'exmineelink' ),
         'dashicons-external',
          3 );
    }

    public static function exmineelink(){
        wp_redirect(admin_url( 'users.php?role=examinee' ));

    }

    public static function generateMail(){

        global $wpdb;
        $quizsql = "SELECT * FROM {$wpdb->prefix}aysquiz_quizcategories WHERE published = 1";
        $quizsqlresults = $wpdb->get_results($quizsql, 'ARRAY_A');
        $customPostTaxonomies = get_object_taxonomies('quizpage');
        $terms = get_terms( array(
            'taxonomy' => $customPostTaxonomies[0],
            'hide_empty' => false,
        ) );

      echo '<div class="quiz-email-form">
             <h2 class="section-title">Enter valid Email IDs to send mails for online examination</h2>
              <form id="mail-form" action="" method="POST">
                <label for="fname">Mail Id:</label>
                <textarea class="form-control" cols="35" rows="4" name="mailid" id="mailid"> </textarea>
                <p class="input-message">Multiple emails can be added separated by comma</p>

                <div class="user-list"> </div>

                <label for="lname">Select Quiz</label>
                <input type="hidden" class="question-hidden question" name="question">
                <select class="form-control" name="quizcat" id="quizcat">
                <option value="">Choose a category</option>';
                //      <label for="lname">Phone No</label><br>
                // <input type="text" id="phno" name="phno">(optional)<br><br>
                // foreach ($quizsqlresults as $key => $value) {
                //     echo'  <input type="checkbox" class="question" name="question[]" value="'.$value['id'].'">'.$value['title'];

                // }

                foreach($terms as $term){
                   echo'  <option value="'.$term->term_id.'">'.$term->name.'</option>';

                }

      echo  '</select><span class="quizforms"> </span>
            <input type="submit" id="mailsubmit" name="mailsubmit" value="Send">
            </form> ';
            if(isset($_SESSION['successmessage'])){
                 echo '<div class="success-message">'. $_SESSION['successmessage'].'</div>';
                 unset($_SESSION['successmessage']);
            }elseif(isset($_SESSION['errormessage'])){
                 echo '<div class="error-message">'. $_SESSION['errormessage'].'</div>';
                 unset($_SESSION['errormessage']);
            }
      echo '</div>';

    }

    public static function generateLink(){
        session_start();
        if(isset($_POST['mailsubmit'])){
            $mailids = $_POST['mailid'];
            //$phnos = $_POST['phno'];
           $mailidss = explode(",",$mailids);
           //$phnoss = explode(",",$phnos);
        // die();
    // if(count($mailidss) == count($phnoss)){



        for ($j=0; $j < count($mailidss); $j++) {
            $mailid = $mailidss[$j];
            $mailid=trim($mailid," ");
            if(!filter_var($mailid, FILTER_VALIDATE_EMAIL)){
                $_SESSION['errormessage'] = "Add a valid mail id";
                return __return_false();
           }elseif($_POST['question']==''){
                $_SESSION['errormessage'] = "choose a quiz";
                return __return_false();
           }
            // $phno = $phnoss[$j];
        //    if($i == 1){
        //     die();
        //    }
           if(isset($_POST['question'])){
                $question = $_POST['question'];
            }
            $randomString  = rand(0,9999999) ;

            $exists = email_exists( $mailid );
            if ( $exists ) {
                $user_id = get_user_by( 'email', $mailid );
                // update_user_meta( $user_id->ID, 'user_status', 'deactivate');
                update_user_meta( $user_id->ID, 'dws_user_verify', $randomString);
            } else {
                $username = strstr($mailid, '@', true); //"username"
                $userdata = array(
                    'user_login' =>  $username,
                    'user_email' =>  $mailid,
                    'user_pass'  =>  NULL, // When creating an user, `user_pass` is expected.
                );

                $user_id = wp_insert_user( $userdata ) ;
                $u = new WP_User( $user_id );

                // Remove role
                $u->remove_role( 'subscriber' );

                // Add role
                $u->add_role( 'examinee' );
                if ( ! is_wp_error( $user_id ) ) {
                    // update_user_meta( $user_id, 'user_status', 'deactivate');
                    $verify_id = get_user_meta( $user_id,'dws_user_verify');
                    //if(count($verify_id)==0){
                     update_user_meta( $user_id, 'dws_user_verify', $randomString);
                  //  }

                }
            }

            $user_details = get_user_by( 'email', $mailid );
            $user_names = $user_details->user_login;
            //$quest = urlencode(serialize($question));
            //$quest = http_build_query($question);
            $email_encoded = rtrim(strtr(base64_encode($mailid), '+/', '-_'), '=');
            // if($phno!=''){
            // // $phno_encoded = rtrim(strtr(base64_encode($phno), '+/', '-_'), '=');
            //  //$phoneurl= '&phno='.$phno_encoded;
            // $email_encoded = array('mid'=>$email_encoded,
            //                         'qid'=>$question,
            //                         'phno'=>$phno_encoded,
            //                         'vid'=> $randomString  );
            // // $generatemail = get_site_url().'/exam-rules?mid='.$email_encoded.$phoneurl.'&forms='.$quest;
            //  $generatemail = get_site_url().'/exam-rules?'.http_build_query($email_encoded);

            // }else{
                $email_encoded = array('mid'=>$email_encoded,
                                    'qid'=>$question,
                                    'vid'=> $randomString
                                    );
               // $generatemail = get_site_url().'/exam-rules?mid='.$email_encoded.'&forms='.$quest;
               $generatemail = get_site_url().'/exam-rules?'.http_build_query($email_encoded);

            //}
            $subject = 'Online exam link for DWS';


            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers = 'From:'.get_option( 'admin_email', true );
            // $filename= get_template_directory_uri()."/dwstemplate/mail_template.php";
            // $message = file_get_contents($filename);
            $message = '
<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
​
<head>

  <!--[if gte mso 9]>

<xml>

  <o:OfficeDocumentSettings>

    <o:AllowPNG/>

    <o:PixelsPerInch>96</o:PixelsPerInch>
  </o:OfficeDocumentSettings>
</xml>
<![endif]-->
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <!--[if !mso]><!-->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!--<![endif]-->
  <title></title>
  <style type="text/css">
    a {
      color: #0000ee;

      text-decoration: underline;

    }



    @media only screen and (min-width: 620px) {

      .u-row {

        width: 600px !important;

      }

      .u-row .u-col {

        vertical-align: top;

      }

      .u-row .u-col-100 {
        width: 600px !important;
      }
    }

    @media (max-width: 620px) {

      .u-row-container {

        max-width: 100% !important;
        padding-left: 0px !important;
        padding-right: 0px !important;
      }

      .u-row .u-col {
        min-width: 320px !important;
        max-width: 100% !important;
        display: block !important;
      }

      .u-row {
        width: calc(100% - 40px) !important;
      }

      .u-col {
        width: 100% !important;
      }

      .u-col>div {
        margin: 0 auto;
      }
    }

    body {
      margin: 0;
      padding: 0;
    }

    table,
    tr,
    td {
      vertical-align: top;
      border-collapse: collapse;
    }

    p {
      margin: 0;
    }

    .ie-container table,
    .mso-container table {
      table-layout: fixed;
    }

    * {
      line-height: inherit;
    }

    a[x-apple-data-detectors="true"] {
      color: inherit !important;
      text-decoration: none !important;
    }
  </style>

  <!--[if !mso]><!-->

  <link href="https://fonts.googleapis.com/css?family=Cabin:400,700&display=swap" rel="stylesheet" type="text/css">

  <!--<![endif]-->
</head>

<body class="clean-body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f9f9f9">
<?php session_start();?>
  <!--[if IE]><div class="ie-container"><![endif]-->

  <!--[if mso]><div class="mso-container"><![endif]-->

  <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f9f9f9;width:100%" cellpadding="0" cellspacing="0">

    <tbody>

      <tr style="vertical-align: top">

        <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">

          <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="background-color: #f9f9f9;"><![endif]-->


          <div class="u-row-container" style="padding: 0px;background-color: transparent">

            <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: transparent;">
              <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
                <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
                <!--[if (mso)|(IE)]><td align="center" width="600" style="width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;" valign="top"><![endif]-->
                <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">

                  <div style="width: 100% !important;">

                    <!--[if (!mso)&(!IE)]><!-->

                    <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">

                      <!--<![endif]-->

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                        <tbody>

                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Cabin,sans-serif;" align="left">

                              <div style="color: #afb0c7; line-height: 170%; text-align: center; word-wrap: break-word;">

                                <p style="font-size: 14px; line-height: 170%;"><span style="font-size: 14px; line-height: 23.8px;">View Email in Browser</span></p>

                              </div>

                            </td>

                          </tr>

                        </tbody>

                      </table>

                      <!--[if (!mso)&(!IE)]><!-->

                    </div>

                    <!--<![endif]-->

                  </div>

                </div>

                <!--[if (mso)|(IE)]></td><![endif]-->

                <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->

              </div>

            </div>

          </div>

          <div class="u-row-container" style="padding: 0px;background-color: transparent">

            <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">

              <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">

                <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: #ffffff;"><![endif]-->

                <!--[if (mso)|(IE)]><td align="center" width="600" style="width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;" valign="top"><![endif]-->

                <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">

                  <div style="width: 100% !important;">

                    <!--[if (!mso)&(!IE)]><!-->

                    <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">

                      <!--<![endif]-->

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">

                        <tbody>

                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:20px;font-family:Cabin,sans-serif;" align="left">

                              <table width="100%" cellpadding="0" cellspacing="0" border="0">

                                <tr>

                                  <td style="padding-right: 0px;padding-left: 0px;" align="center">



                                    <img align="center" border="0" src="https://s3.amazonaws.com/unroll-images-production/projects%2F16525%2F1618575499144-dws_logo.png" alt="Image" title="Image" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 32%;max-width: 179.2px;"

                                      width="179.2" />

                                  </td>

                                </tr>

                              </table>

                            </td>

                          </tr>

                        </tbody>

                      </table>

                      <!--[if (!mso)&(!IE)]><!-->

                    </div>

                    <!--<![endif]-->

                  </div>

                </div>

                <!--[if (mso)|(IE)]></td><![endif]-->

                <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->

              </div>

            </div>

          </div>

          <div class="u-row-container" style="padding: 0px;background-color: transparent">

            <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #003399;">

              <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">

                <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: #003399;"><![endif]-->

                <!--[if (mso)|(IE)]><td align="center" width="600" style="width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;" valign="top"><![endif]-->

                <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">

                  <div style="width: 100% !important;">

                    <!--[if (!mso)&(!IE)]><!-->

                    <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">

                      <!--<![endif]-->

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">

                        <tbody>

                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:0px 10px 10px;font-family:Cabin,sans-serif;" align="left">

                              <div style="color: #e5eaf5; line-height: 100%; text-align: center; word-wrap: break-word;">

                                <p dir="ltr" style="font-size: 14px; line-height: 100%;">&nbsp;</p>

                                <p style="font-size: 14px; line-height: 100%;"><span style="font-size: 28px; line-height: 28px;"><strong><span style="line-height: 28px; font-size: 28px;">Welcome to DWS</span></strong>

                                  </span>

                                </p>

                              </div>

                            </td>

                          </tr>

                        </tbody>

                      </table>

                      <!--[if (!mso)&(!IE)]><!-->

                    </div>

                    <!--<![endif]-->

                  </div>

                </div>

                <!--[if (mso)|(IE)]></td><![endif]-->

                <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->

              </div>

            </div>

          </div>

          <div class="u-row-container" style="padding: 0px;background-color: transparent">

            <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">

              <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">

                <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: #ffffff;"><![endif]-->

                <!--[if (mso)|(IE)]><td align="center" width="600" style="width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;" valign="top"><![endif]-->

                <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">

                  <div style="width: 100% !important;">

                    <!--[if (!mso)&(!IE)]><!-->

                    <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">

                      <!--<![endif]-->

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">

                        <tbody>

                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:33px 55px;font-family:Cabin,sans-serif;" align="left">

                              <div style="color: #000000; line-height: 160%; text-align: center; word-wrap: break-word;">

                                <p style="font-size: 14px; line-height: 160%;"><span style="font-size: 22px; line-height: 35.2px; text-transform: capitalize;">Hi '.$user_names.', </span></p>

                                <p style="line-height: 160%; font-size: 14px;"><span style="font-size: 18px; line-height: 28.8px;">Please click the below button to start the examination for being a part of the DWS team.</span></p>

                              </div>

                            </td>

                          </tr>

                        </tbody>

                      </table>

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">

                        <tbody>

                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Cabin,sans-serif;" align="left">

                              <div align="center">

                                <!--[if mso]><table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-spacing: 0; border-collapse: collapse; mso-table-lspace:0pt; mso-table-rspace:0pt;font-family:Cabin,sans-serif;"><tr><td style="font-family:Cabin,sans-serif;" align="center"><v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="" style="height:46px; v-text-anchor:middle; width:158px;" arcsize="8.5%" stroke="f" fillcolor="#079adb"><w:anchorlock/><center style="color:#FFFFFF;font-family:Cabin,sans-serif;"><![endif]-->

                                <a href="'.$generatemail.'" target="_blank" style="box-sizing: border-box;display: inline-block;font-family:Cabin,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #079adb; border-radius: 4px; -webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">

                                  <span style="display:block;padding:14px 44px 13px;line-height:120%;"><span style="font-size: 16px; line-height: 19.2px;"><strong><span style="line-height: 19.2px; font-size: 16px;">Click Here</span></strong>

                                  </span>

                                  </span>

                                </a>

                                <!--[if mso]></center></v:roundrect></td></tr></table><![endif]-->

                              </div>

                            </td>

                          </tr>

                        </tbody>

                      </table>

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">

                        <tbody>

                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:33px 55px 60px;font-family:Cabin,sans-serif;" align="left">

                              <div style="color: #000000; line-height: 160%; text-align: center; word-wrap: break-word;">

                              </div>

                            </td>

                          </tr>

                        </tbody>

                      </table>

                      <!--[if (!mso)&(!IE)]><!-->

                    </div>

                    <!--<![endif]-->

                  </div>

                </div>

                <!--[if (mso)|(IE)]></td><![endif]-->

                <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->

              </div>

            </div>

          </div>

          <div class="u-row-container" style="padding: 0px;background-color: transparent">

            <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #e5eaf5;">

              <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">

                <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: #e5eaf5;"><![endif]-->

                <!--[if (mso)|(IE)]><td align="center" width="600" style="width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;" valign="top"><![endif]-->

                <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">

                  <div style="width: 100% !important;">

                    <!--[if (!mso)&(!IE)]><!-->

                    <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">

                      <!--<![endif]-->

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">

                        <tbody>

                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:41px 55px 18px;font-family:Cabin,sans-serif;" align="left">

                              <div style="color: #003399; line-height: 160%; text-align: center; word-wrap: break-word;">

                                <p style="font-size: 14px; line-height: 160%;"><span style="font-size: 20px; line-height: 32px;"><strong>Get in touch</strong></span></p>

                                <p style="font-size: 14px; line-height: 160%;">Phone: Call: +(91) 9433822497</p>

                                <p style="font-size: 14px; line-height: 160%;">Support: admin@daswritingservices.com</p>

                                <p style="font-size: 14px; line-height: 160%;">&nbsp;</p>

                              </div>

                            </td>

                          </tr>

                        </tbody>

                      </table>

                      <!--[if (!mso)&(!IE)]><!-->

                    </div>

                    <!--<![endif]-->

                  </div>

                </div>

                <!--[if (mso)|(IE)]></td><![endif]-->

                <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->

              </div>

            </div>

          </div>

          <div class="u-row-container" style="padding: 0px;background-color: transparent">

            <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #003399;">

              <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">

                <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: #003399;"><![endif]-->

                <!--[if (mso)|(IE)]><td align="center" width="600" style="width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;" valign="top"><![endif]-->

                <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">

                  <div style="width: 100% !important;">

                    <!--[if (!mso)&(!IE)]><!-->

                    <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">

                      <!--<![endif]-->

                      <table style="font-family:Cabin,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">

                        <tbody>
                          <tr>

                            <td style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Cabin,sans-serif;" align="left">

                              <div style="color: #fafafa; line-height: 180%; text-align: center; word-wrap: break-word;">

                                <p style="font-size: 14px; line-height: 180%;"><span style="font-size: 16px; line-height: 28.8px;">Copyrights &copy; DWS All Rights Reserved</span></p>

                              </div>

                            </td>

                          </tr>
                        </tbody>

                      </table>


                      <!--[if (!mso)&(!IE)]><!-->

                    </div>

                    <!--<![endif]-->

                  </div>

                </div>

                <!--[if (mso)|(IE)]></td><![endif]-->

                <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->

              </div>

            </div>

          </div>

​

​

          <!--[if (mso)|(IE)]></td></tr></table><![endif]-->

        </td>

      </tr>

    </tbody>

  </table>

  <!--[if mso]></div><![endif]-->

  <!--[if IE]></div><![endif]-->

</body>

​
</html>

';


               if( wp_mail($mailid, $subject, $message, $headers)){
                $_SESSION['successmessage'] = "Mail sent successfully for online quiz to the added users. ";
               }else{
                $_SESSION['errormessage'] = "Could not sent mail for online quiz to the added users. ";
               }


        }
    //}
    }
    }

    public static function dws_users(){
        global $wpdb;
        $output='';
        $userstablename = $wpdb->prefix.'users';
        $userdata = $_POST['userdata'];

        $sql = "SELECT SQL_CALC_FOUND_ROWS $userstablename.* FROM $userstablename WHERE 1=1 AND (user_login LIKE '%$userdata%' OR user_email LIKE '%$userdata%' OR display_name LIKE '%$userdata%') ORDER BY user_login ASC ";
        $usersets = $wpdb->get_results($sql );
        $output.="<ul class='userlist'>";
            foreach ( $usersets as $user ) {
                $output.= '<li value="'.$user->ID.'" data-phno="'.get_user_meta( $user->ID, 'dws_user_phno', true ).'">' . $user->user_email . '</li>';
            }
        $output.="</ul>";
        echo $output;
        die();
        }

        public static function dws_quizess(){

            $catid = $_POST['catid'];
            $args = array(
                'post_type' => 'quizpage',
               // 'cat'   => $ourteam_category_check,
                'orderby' => 'post_date',
                'order' => 'DESC',
                'post_status' => 'publish',
                'tax_query' => array(
                        array(
                            'taxonomy' => 'quiz_categories',
                            'field' => 'term_id',
                            'terms'    => $catid
                        ),
                ),
       );

            $query = new WP_Query($args);

            while ($query->have_posts()) : $query->the_post();
            $outputresult.='<div class="q-list"><input type="radio" class="question" name="question" value="'.get_the_id().'">'.get_the_title().'</div>';
            endwhile;
            echo $outputresult;
            // global $wpdb;
            //  $catid = $_POST['catid'];
            //  $args = array(
            //     'post_type' => 'quizpage',
            //     'tax_query' => array(
            //         array(
            //         'taxonomy' => 'quiz_categories',
            //         'field' => 'term_id',
            //         'terms' => $catid
            //          )
            //       )
            //     );
            //     $query = new WP_Query( $args );
            //  while ( $query->have_posts() ) : $query->the_post();
            //         $outputresult.='<input type="checkbox" class="question" name="question" value="'.get_the_id().'">'.get_the_title();

            // endwhile;
            //     echo $outputresult;

            die();
        }



       public static function descriptive_score(){

            $catid = $_POST['id'];
            $points = $_POST['point'];
            $question_id = $_POST['question_id'];
            $question_id = 'question_id_'.$question_id;
           global $wpdb;
            $tableprefix=  $wpdb->prefix;
            $tablename = $wpdb->prefix.'aysquiz_reports';
            if($wpdb->get_var("SHOW TABLES LIKE '$tablename'") == $tablename) {
                $results = $wpdb->get_results ( "SELECT * FROM  $tablename WHERE id = $catid" );
                $json_result = json_decode($results[0]->options , true );
                $total_results = $json_result['correctness'];
                $newarr = array();
                $exsisting_points = $results[0]->points;
                foreach ($total_results as $key => $value) {
                  if($key == $question_id){
                    $newarr[$key] = intval($points);
                    $newpoints = $exsisting_points + $points;
                  }else{
                    $newarr[$key] = $value;
                  }

                }

              foreach ($json_result as $key => $value) {
                  if($key =='correctness'){
                    $json_result[$key] = $newarr;
                  }
              }

               $jsona = json_encode($json_result, true );

                  $updateq = $wpdb->query("UPDATE $tablename SET points = '$newpoints' WHERE id = $catid");
                  $updateq = $wpdb->query("UPDATE $tablename SET options = '$jsona' WHERE id = $catid");
                 if($updateq){
                   echo '<td>'.__('Points').'</td>
                            <td colspan="3">' . $newpoints.'/'.$results[0]->max_points . '</td>';

                 }

            }
            die();
        }


     public function dwsSearch($string){
        return $sql;
    }

    public function dws_uploadfrom_checkout(){
      $filename=  $_POST['fileName'];
      $order_id=  $_POST['orderId'];
      print_r($filename);
      wp_die();
    }



}

MailUser::init();
MailUser::generateLink();

?>