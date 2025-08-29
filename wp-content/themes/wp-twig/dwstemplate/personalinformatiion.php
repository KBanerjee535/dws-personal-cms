<?php /* Template Name: Personalaize */ ?>

<?php
get_header();
// $url = dws_user_visited();
// if($url){
// wp_redirect($url);
// exit;
// }

?>

<div class="header-titles-wrapper">
  <div class="container">
    <div class="row">
      <div class="col-12 col-md-3 site-logo">
      <a href="<?php echo get_site_url(); ?>"><img src="<?php bloginfo('template_url'); ?>/static/images/das-short-logo.svg" width="88" height="87" alt="logo" /></a>
      </div>
      <div class="col-12 col-md-4 col-xl-4 meta-top-text">
        <?php echo get_post_meta( get_the_id(), 'dws_quiz_top_text',true ); ?>
      </div>
      <div class="col-12 col-md-5 col-xl-5 header--top-row">
      <div class="segment phone">
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13.6042 10.2746L11.6505 8.32084C10.9527 7.62307 9.76654 7.90221 9.48743 8.80927C9.2781 9.43729 8.58034 9.78617 7.95235 9.64659C6.55682 9.29771 4.67286 7.48352 4.32398 6.01822C4.11465 5.3902 4.53331 4.69244 5.1613 4.48313C6.06839 4.20403 6.3475 3.01783 5.64973 2.32007L3.69599 0.366326C3.13778 -0.122109 2.30046 -0.122109 1.81203 0.366326L0.486277 1.69208C-0.839475 3.08761 0.62583 6.78576 3.90532 10.0652C7.18481 13.3447 10.883 14.8798 12.2785 13.4843L13.6042 12.1585C14.0927 11.6003 14.0927 10.763 13.6042 10.2746Z" fill="#174FA2"/>
          </svg>
          <a href="tel:+919433822497">+(91) 9433822497</a>
        </div>
        <div class="segment mail">
          <svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13.2071 0.667969H1.66803C1.47862 0.667969 1.30129 0.714535 1.14087 0.791289L7.41022 7.06064L8.81539 5.71021C8.81539 5.71021 8.8155 5.71007 8.81552 5.71002C8.81555 5.70996 8.81566 5.70991 8.81566 5.70991L13.7344 0.791398C13.574 0.71459 13.3966 0.667969 13.2071 0.667969Z" fill="#174FA2"/>
            <path d="M14.3144 1.37109L9.68555 5.99968L14.3142 10.6283C14.391 10.4679 14.4375 10.2906 14.4375 10.1012V1.89806C14.4375 1.70876 14.3911 1.53146 14.3144 1.37109Z" fill="#174FA2"/>
            <path d="M0.56082 1.37109C0.484066 1.53152 0.4375 1.70884 0.4375 1.89825V10.1014C0.4375 10.2907 0.484012 10.468 0.560711 10.6284L5.18954 5.99982L0.56082 1.37109Z" fill="#174FA2"/>
            <path d="M9.10553 6.58013L7.70017 7.93072C7.62006 8.01084 7.51511 8.0509 7.41019 8.0509C7.30527 8.0509 7.2003 8.01084 7.12021 7.93072L5.76954 6.58008L1.14062 11.2087C1.30108 11.2855 1.47851 11.3321 1.66798 11.3321H13.207C13.3965 11.3321 13.5738 11.2856 13.7342 11.2088L9.10553 6.58013Z" fill="#174FA2"/>
          </svg>
          <a href="mailto:admin@daswritingservices.com">admin@daswritingservices.com</a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="upload-documents">
 <div class="container">
   <div class="upload-form-wrapper">
   <h1 class="page-title">Required Documents</h1>
    <form action="" method="post" enctype="multipart/form-data" class="upload-form">
      <div class="form-row"> <label>CV</label> <div class="form-field"><span class="upload-custom-text">Upload Your Resume</span>
      <span class="res-upload-value-show"></span>
      <input type="file" class="resume-file" name="upload_attachment[]" size="25" multiple = false />
      <div class="error-message resume-file_error">
      </div>
      <span class="upload-message">  Only allowed extenstions  .doc, .docx, .pdf, .jpg, .jpeg and .png</span>  </div></div>
      <div class="form-row upload-id"> <label>Identity Proof</label> <div class="form-field"><span class="upload-custom-text">Upload Id Proof</span>
      <span class="iden-upload-value-show"></span>
      <input type="file" name="upload_attachment[]" size="25" multiple = false class="identity-file" />
      <div class="error-message identity-file_error">
      </div>
      <span class="upload-message">  Only allowed extenstions  .doc, .docx, .pdf, .jpg, .jpeg and .png
      </span> </div></div>

      <input type="submit"  value="Submit" />

    </form>
</div>
</div>
</div>
<div class="footer_main">
  <div class="footer_bottom--wrapper">
      <div class="container">
        <span class="copyright_wrapper">
          Copyright © 2019 Das Writing Services, All Right Reserved.
        </span>
      </div>
    </div>
</div>
<?php

$current_user = wp_get_current_user();
 if(isset($_FILES['upload_attachment']) && $current_user){

  // Required dependency
    if (!function_exists('wp_generate_attachment_metadata')) {
      require_once(ABSPATH . "wp-admin" . '/includes/image.php');
      require_once(ABSPATH . "wp-admin" . '/includes/file.php');
      require_once(ABSPATH . "wp-admin" . '/includes/media.php');
    }
    
    $wordpress_upload_dir = wp_upload_dir();

    echo "<pre>";
    print_r($wordpress_upload_dir);
    echo "</pre>";
$i=1;
$j=1;

if ($_FILES) {

    $files = $_FILES['upload_attachment'];


    foreach ($files['name'] as $key => $value) {

         $new_file_path = $wordpress_upload_dir['path'] . '/' .$current_user->user_login.'_'. $files['name'][$key];
         $new_file_mime = mime_content_type( $files['tmp_name'][$key] );

        while( file_exists( $new_file_path ) ) {
            $i++;
            $new_file_path = $wordpress_upload_dir['path'] . '/' . $i .'_'.$current_user->user_login. '_' . $files['name'][$key];
        }
          $src_file_name = $files['name'][$key];
        $supported_image = array('pdf','doc','docx','jpg','jpeg','png');
        $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
         if (!in_array($ext, $supported_image)){ return __return_false(); }
            // if ($files["size"][$key] > 1000000) {
            //     echo "image is larger";
            // }    // Validate image file dimension
//      # uploaded file type
//      $fileMimeType = $_FILES[$file_handler]['type'];
//      # allowed types
//      $allowmimeType = array(     ["pdf"]=> "application/pdf", );
//       # check if mime type type
//      if(!in_array($fileMimeType,$allowmimeType) ){ return __return_false(); }


        if( move_uploaded_file( $files['tmp_name'][$key], $new_file_path ) ) {


            $upload_id = wp_insert_attachment( array(
                'guid'           => $new_file_path,
                'post_mime_type' => $new_file_mime,
                'post_title'     => preg_replace( '/\.[^.]+$/', '', $current_user->user_login. '_' .$files['name'][$key] ),
                'post_content'   => '',
                'post_status'    => 'inherit'
            ), $new_file_path );
            wp_update_attachment_metadata( $upload_id, wp_generate_attachment_metadata( $upload_id, $new_file_path ) );
            $attachurl= wp_get_attachment_url($upload_id);
            $user_id = get_current_user_id();
            switch ($j) {
              case 1:
               // update_user_meta( $user_id, 'dws_user_avatar', $attachurl );
                update_user_meta( $user_id, 'dws_user_cv', $attachurl );
              break;
              case 2:
               // update_user_meta( $user_id, 'dws_user_cv', $attachurl );
                  update_user_meta( $user_id, 'dws_user_identityproof', $attachurl );
                  if(get_post_meta(get_the_id(), 'page_redirection', true)!=''){
                    wp_redirect(get_post_meta(get_the_id(), 'page_redirection', true));
                  }else{
                    $_SESSION['message'] = "Please add the thank you page URL";
                    header('Location: '.$_SERVER['REQUEST_URI']);
                  }
              // break;
              // case 3:
              //   update_user_meta( $user_id, 'dws_user_identityproof', $attachurl );
              // break;
              // case 4:
              //   update_user_meta( $user_id, 'dws_user_address', $attachurl );
              // break;
              // case 5:
              //   update_user_meta( $user_id, 'dws_user_salaryslip', $attachurl );
                exit;
              break;
            }

        }

        $j++;
    }
}
}

?>
<?php get_footer(); ?>
