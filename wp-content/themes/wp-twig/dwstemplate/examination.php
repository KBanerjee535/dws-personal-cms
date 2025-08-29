<?php /* Template Name: Examination */ ?>

<?php get_header();

$url = dws_user_visited();
if($url){
wp_redirect($url);
exit;
}?>
<?php 
session_start();
$user_id = get_current_user_id();
update_user_meta( $user_id, 'dws_user_visited', 'on');
$formid = $_SESSION['firstform'];
 echo do_shortcode("[ays_quiz id='$formid']"); ?> 
 <?php get_footer(); ?>
