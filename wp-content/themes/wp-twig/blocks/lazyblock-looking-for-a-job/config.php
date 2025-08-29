<?php
// require_once __DIR__ . '/vendor/autoload.php';

if (!session_id())
{
    session_start();
}

// Call Facebook API
$appId = get_theme_opt('fb_login_app_id');
$appScret = get_theme_opt('fb_login_secret_key');

$facebook = new \Facebook\Facebook([
  'app_id'      => $appId,
  'app_secret'     => $appScret,
  'default_graph_version'  => 'v10.0'
]);

?>