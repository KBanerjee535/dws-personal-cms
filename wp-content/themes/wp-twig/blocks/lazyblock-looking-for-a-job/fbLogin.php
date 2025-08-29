
<?php

require_once __DIR__ . '/config.php';

$facebook_output = '';

$facebook_helper = $facebook->getRedirectLoginHelper();

if(isset($_GET['code']))
{
 if(isset($_SESSION['access_token']))
 {
  $access_token = $_SESSION['access_token'];
 }
 else
 {
  $access_token = $facebook_helper->getAccessToken();

  $_SESSION['access_token'] = $access_token;

  $facebook->setDefaultAccessToken($_SESSION['access_token']);
 }

 $_SESSION['user_id'] = '';
 $_SESSION['user_name'] = '';
 $_SESSION['user_email_address'] = '';
 $_SESSION['user_image'] = '';
 $_SESSION['user_phone_no'] = '';

 $graph_response = $facebook->get("/me?fields=name,email", $access_token);

 $facebook_user_info = $graph_response->getGraphUser();

 if(!empty($facebook_user_info['id']))
 {
  $_SESSION['user_image'] = 'http://graph.facebook.com/'.$facebook_user_info['id'].'/picture';
 }

 if(!empty($facebook_user_info['name']))
 {
  $_SESSION['user_name'] = $facebook_user_info['name'];
 }

 if(!empty($facebook_user_info['email']))
 {
  $_SESSION['user_email_address'] = $facebook_user_info['email'];
 }

 if(!empty($facebook_user_info['phone']))
 {
  $_SESSION['user_phone_no'] = $facebook_user_info['phone'];
 }
 
}
else
{
 // Get login url
    $facebook_permissions = ['email']; // Optional permissions

    $facebook_login_url = $facebook_helper->getLoginUrl(home_url( '/' ).'career/', $facebook_permissions);
    
    // Render Facebook login button
    $facebook_login_url = '<div align="center" class="fb-login-button"><a href="'.$facebook_login_url.'">Apply with Facebook</a></div>';
}


global $jal_db_version;
$jal_db_version = '1.0';

	global $wpdb;
	global $jal_db_version;

	$table_name = $wpdb->prefix . 'jobapplication';
	
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		postId tinytext NOT NULL,
		name tinytext NOT NULL,
		phone tinytext NOT NULL,
		fb_email text NULL,
		fb_name text NULL,
		fb_phone text NULL,
    message text NOT NULL,
		cvPath text NOT NULL,
		time datetime DEFAULT '0000-00-00' NOT NULL,
		PRIMARY KEY  (id)
	) $charset_collate;";

	require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
	dbDelta( $sql );

	add_option( 'jal_db_version', $jal_db_version );
?>
   