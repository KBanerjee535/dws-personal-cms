<!-- start format section -->
<?php

// if(isset($_GET['phno'])){
//   $phno= rtrim(strtr(base64_decode($_GET['phno']), '+/', '-_'), '=');
//     $phno= '+'.$phno;
//  }
if(isset($_GET['qid'])){

     $_SESSION['quizlink'] = esc_url( get_permalink( $_GET['qid'] ) );
}

if(isset($_GET['mid'])){
    $emailid= rtrim(strtr(base64_decode($_GET['mid']), '+/', '-_'), '=');
}
if(isset($_GET['vid'])){
    $vid= $_GET['vid'];
    $_SESSION['vid'] = $vid;
}else{
  // Todo: Prosenjit
  // Disucuss with Satyajit
  // wp_redirect(  get_site_url() );
}

//visitedUserRedirection($_SESSION['vid']);

 if(isset($_POST['subm'])){
     $emailid = $_POST['useremail'];
  if(email_exists( $emailid )){

        $user = get_user_by( 'email', $emailid );
        $user_id = $user->ID;
        $verify_id = get_user_meta( $user_id,'dws_user_verify');
        if($verify_id[0] == $vid){

            if ( ! is_wp_error( $user_id ) ) {
                update_user_meta( $user_id, 'dws_user_phno', $_POST['verifyphno']);
                update_user_meta( $user_id, 'dws_user_visited', 'on');
                wp_set_current_user ( $user_id ); // Set the current user detail
                wp_set_auth_cookie  ( $user_id ); // Set auth details in cookie
               // wp_redirect(  get_page_link( 63 ) );
                userIpUpdate($_SESSION['vid']);
               wp_redirect(  $_SESSION['quizlink'] );

                exit();
            }
        }
    }else{

      // Todo: Prosenjit
      // Disucuss with Satyajit
      //  wp_redirect(  home_url() );
        // wp_redirect(  get_site_url() );

        exit();
    }
}

?>
<section class="format">
  <div class="dws-wattermark">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/dws-wattermark.png" width="1135" height="498" class="lazy" alt="dws-wattermark">
  </div>
  <div class="format-top-section">
    <div class="container">
      <div class="format-top-section-wrapper">
        <div class="format-header-content">
          <h2><?php echo $attributes['exam-format-header-title']; ?></h2>
          <?php echo $attributes['exam-format-header-content']; ?>
        </div>
        <div class="row justify-content-md-center">
          <div class="col-md-4">
            <div class="format-item">
              <?php if ( isset( $attributes['exam-format-offer-first-image']['url'] ) ) : ?>
                <img data-src="<?php echo esc_url( $attributes['exam-format-offer-first-image']['url'] ); ?>" width="97" height="89" class="lazy" alt="exam image">
              <?php endif; ?>
              <h4><?php echo $attributes['exam-format-offer-first-heading']; ?></h4>
              <?php echo $attributes['exam-format-offer-first-content']; ?>
            </div>
          </div>
          <div class="col-md-4">
            <div class="format-item">
              <?php if ( isset( $attributes['exam-format-offer-second-image']['url'] ) ) : ?>
                <img data-src="<?php echo esc_url( $attributes['exam-format-offer-second-image']['url'] ); ?>" width="87" height="89" class="lazy" alt="exam image">
              <?php endif; ?>
              <h4><?php echo $attributes['exam-format-offer-second-heading']; ?></h4>
              <?php echo $attributes['exam-format-offer-second-content']; ?>
            </div>
          </div>
          <div class="col-md-4">
            <div class="format-item">
              <?php if ( isset( $attributes['exam-format-offer-third-image']['url'] ) ) : ?>
                <img data-src="<?php echo esc_url( $attributes['exam-format-offer-third-image']['url'] ); ?>" width="66" height="88" class="lazy" alt="exam image">
              <?php endif; ?>
              <h4><?php echo $attributes['exam-format-offer-third-heading']; ?></h4>
              <?php echo $attributes['exam-format-offer-third-content']; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="format-bottom-section">
    <div class="container">
      <div class="format-bottom-section-wrapper">
        <div class="row align-items-center">
          <div class="col-md-5">
            <div class="format-content-image">
            <?php if ( isset( $attributes['exam-format-bottom-image']['url'] ) ) : ?>
                <img data-src="<?php echo esc_url( $attributes['exam-format-bottom-image']['url'] ); ?>" height="584" width="421" class="lazy" alt="exam bottom">
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-7">
            <div class="format-content-desc">
              <?php echo $attributes['exam-format-bottom-content']; ?>
            </div>
          </div>
        </div>
        <div class="button-info">
          <a href="<?php echo esc_url( $attributes['format-button-link'] ); ?>" onclick="openForm(myForm)" class="btn-primary-blue"><img data-src="<?php echo get_template_directory_uri(); ?>/static/images/btn-triangle-icon.png" width="38" height="38" class="lazy" alt="btn triangle icon"><?php echo $attributes['format-button-text']; ?> </a>


         <div class="form-popup mfp-hide" id="myForm">
           <h3 class="block-title">Verify Your OTP Here</h3>
             <form method="post" action="" class="popup-form">
                <input type="email" name="useremail" placeholder="Email *" id="verify-email" class="verifydetails" readonly value="<?php if(isset($emailid)!=''){echo $emailid;}else{} ?>">
                <input type="text" name="verifyphno" placeholder="Phone *" id="verify-phno" class="verifydetails" value="<?php if(isset($_GET['phno'])!=''){echo $phno;}else{} ?>">

                <div class="submit-button"> <input type="submit" id="subbutton" name="subm" value="Submit"> </div>
                <div class="error-message"> </div>
                  <div class="success-mesage"></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end format section -->
