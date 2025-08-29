<?php /* Template Name: Welcomepage */ ?>
 
<?php 
session_start();
get_header(); 
// $url = dws_user_visited();
// if($url){
//  wp_redirect($url);
//  exit;
// }
the_content(); 

 if(isset($_GET['phno'])){
  $phno= rtrim(strtr(base64_decode($_GET['phno']), '+/', '-_'), '=');
    $phno= '+'.$phno;
 }
if(isset($_GET['qid'])){

     $_SESSION['quizlink'] = esc_url( get_permalink( $_GET['qid'] ) );
}
    
if(isset($_GET['mid'])){
    $emailid= rtrim(strtr(base64_decode($_GET['mid']), '+/', '-_'), '=');
}
if(isset($_GET['vid'])){
    $vid= $_GET['vid'];
}
 if(isset($_POST['subm'])){
     $emailid = $_POST['useremail'];
  if(email_exists( $emailid )){

        $user = get_user_by( 'email', $emailid );
        $user_id = $user->ID;
        $verify_id = get_user_meta( $user_id,'dws_user_verify');
        if($verify_id[0] == $vid){
            if ( ! is_wp_error( $user_id ) ) {
                update_user_meta( $user_id, 'dws_user_phno', $_POST['verifyphno']);
                wp_set_current_user ( $user_id ); // Set the current user detail
                wp_set_auth_cookie  ( $user_id ); // Set auth details in cookie 
               // wp_redirect(  get_page_link( 63 ) );
               wp_redirect(  $_SESSION['quizlink'] );

                exit();
            }   
        }   
    }else{
      //  wp_redirect(  home_url() );
        wp_redirect(  get_page_link( 63 ) );

        exit(); 
    }
}
?>



<div class="popup-block">
<button id="open-popup"  class="btn open-popup" data-id="popup_4" data-animation="scaleDown">START YOUR TEST</button>



</div>
<?php get_footer(); ?>
