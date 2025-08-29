

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="{{site_favicon}}" />


<main id="site-content" class="quizpage" role="main">
<?php
wp_head();
?>
<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/css/vendor/bootstrap.css">
<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/css/main.css">
<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/css/components/header.css">
<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/css/components/footer.css">
<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/css/pages/single-quizepage.css">
</head>
<body>
<!-- Messenger চ্যাট প্লাগ-ইন Code -->
<div id="fb-root"></div>

<!-- Your চ্যাট প্লাগ-ইন code -->
<div id="fb-customer-chat" class="fb-customerchat">
</div>

<script>
  var chatbox = document.getElementById('fb-customer-chat');
  chatbox.setAttribute("page_id", "107239944893631");
  chatbox.setAttribute("attribution", "biz_inbox");
  window.fbAsyncInit = function() {
    FB.init({
      xfbml            : true,
      version          : 'v10.0'
    });
  };

  (function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));
</script>

