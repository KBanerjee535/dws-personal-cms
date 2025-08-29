<?php
  require_once __DIR__ . '/fbLogin.php';
  $args['post_type'] = 'careers';
  $args['order'] = 'DESC';
  $args['posts_per_page'] = '-1';
  $post_list = get_posts( $args );
?>
<div class="career-image-with-content">
  <div class="container">
    <div class="row">

      <div class="col-12 col-md-6 heading-area">
        <h2><?php echo $attributes['heading']; ?></h2>
      </div>

      <div class="col-12 col-md-6 content-image">
        <?php wp_twig_image($attributes['image']['id'], 506, 260); ?>
      </div>
    </div>
  </div>
</div>
<div class="job-posts">
  <div class="container">
  <?php
        foreach ( $post_list as $post ) {
      ?>
      <div class="job">
    <div class="row heading-line">

      <div class="col-12 col-md-8 content-area">
      <?php
          echo '<h3>'.$post->post_title.'</h3>';
          echo '<div class="career-vacancies">'.get_post_meta( $post->ID, 'career_meta_vacancies', TRUE ).'</div>';
      ?>
      </div>
      <div class="col-12 col-md-4 requirement-area">
      <a href="#job-form-<?php echo $post->ID ?>" class="btn btn-green">Apply for This job</a>
      </div>
    </div>
    <div class="row details-row">
    <div class="col-12 col-md-8 job-content-area">
      <?php
          echo '<div class="job-skills"><h4>Skills</h4>';
          $skillsList = get_post_meta( $post->ID, 'career_skills_group', TRUE );
          foreach ( $skillsList as $skills) {
            echo '<span>'.$skills['title'].'</span>';
          }
          echo '</div>';
          echo '<p>'.$post->post_content.'</p>';
        ?>
        <div class="mfp-hide white-popup" id="job-form-<?php echo $post->ID ?>">
        <div class="apply-for-a-job">
           <div class="row">
             <div class="col-12 col-lg-6">
              <h2>Apply for this Job</h2>
              <form action="" method="post" enctype="multipart/form-data" class="portal-form">
              <div class="inputs"><input type="text" name="uname" value="<?php if(!empty($_SESSION['user_name'])) { echo $_SESSION['user_name']; } ?>" placeholder="Name" class="form-control"></div>
              <input type="hidden" name="postId" value="<?php echo $post->ID; ?>">
              <input type="hidden" name="fbName" value="<?php if(!empty($_SESSION['user_name'])) { echo $_SESSION['user_name']; } ?>">
              <input type="mail" name="fbEmail" value="<?php if(!empty($_SESSION['user_email_address'])) { echo $_SESSION['user_email_address']; } ?>" class="form-control" required placeholder="Email*">
              <input type="hidden" name="fbPhone" value="<?php if(!empty($_SESSION['user_phone_no'])) { echo $_SESSION['user_phone_no']; } ?>">
              <div class="inputs"><input type="tel" name="uphone" value="<?php if(!empty($_SESSION['user_phone_no'])) { echo $_SESSION['user_phone_no']; } ?>" placeholder="+91 Phone" class="form-control"></div>
              <textarea rows="4" cols="50" name="umessage" placeholder="Message" class="form-control"></textarea>

              <?php if(!isset($facebook_login_url)) : ?>
              <div class="uploads">
                <span>Upload your CV *<small>(only jpeg, png, pdf, doc, docx files are allowed. Maximum size 2MB.)</small></span>
                <input type="file" id="jobfile" name="cvPath" value="" placeholder="">
                <span id="file_error"></span>
              </div>
              <?php endif; ?>

              </div>
              <div class="col-12 col-lg-6">
                <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/modal-graphic.svg" class="lazy" width="477" height="362" alt="modal graphic" />
              </div>
            </div>
            <?php

            if(isset($facebook_login_url))
            {
             echo $facebook_login_url;
            }
            else
            {
            ?>
            <div class="text-center"><input type="submit"  value="Submit"></div>
            <?php } ?>
            <p class="text-center">Drop in your details & we will get back to you within <span>72 hours</span></p>
            </form>

        </div>
      <?php
        $button = 'uname';
        if(isset($_POST['postId']) && $_POST['postId'] == $post->ID) {

        $name = $_POST['uname'];
        $postId = $_POST['postId'];
        $fbName = $_POST['fbName'];
        $fbEmail = $_POST['fbEmail'];
        $fbPhone = $_POST['fbPhone'];
        $phone = $_POST['uphone'];
        $message = $_POST['umessage'];

        require( __DIR__ . '/../../../../../wp-load.php' );

        $wordpress_upload_dir = wp_upload_dir();

        $NewFileName = str_replace(" ","_", $name);
        $cvPath = $_FILES['cvPath'];
        $new_file_path = $wordpress_upload_dir['path'] . '/' . $NewFileName .'_' . $cvPath['name'];
        $new_file_mime = mime_content_type( $cvPath['tmp_name'] );

        if( empty( $cvPath ) )
          die( 'File is not selected.' );

        if( $cvPath['error'] )
          die( $cvPath['error'] );

        // if( $cvPath['size'] > 1000000 )
        //   die( 'It is too large than expected.' );

        $fileMimeType = $_FILES['cvPath']['type'];
        $allowmimeType = array( 'png' => 'image/png', 'jpeg' => 'image/jpeg', 'pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        if(!in_array($fileMimeType,$allowmimeType) )
        {
          return __return_false();
        }
        // print_r($_FILES['cvPath']);die('mmmmmmmmmmmmmmmmmm');

        if( !in_array( $new_file_mime, get_allowed_mime_types() ) )
          die( 'WordPress doesn\'t allow this type of uploads.' );

        while( file_exists( $new_file_path ) ) {
          $i++;
          $new_file_path = $wordpress_upload_dir['path'] . '/' . $i . '_' .$NewFileName .'_' . $cvPath['name'];
        }

        if( move_uploaded_file( $cvPath['tmp_name'], $new_file_path ) ) {


          $upload_id = wp_insert_attachment( array(
            'guid'           => $new_file_path,
            'post_mime_type' => $new_file_mime,
            'post_title'     => preg_replace( '/\.[^.]+$/', '', $NewFileName .'_.' . $cvPath['name']          ),
            'post_content'   => '',
            'post_status'    => 'inherit'
          ), $new_file_path );

          require_once( ABSPATH . 'wp-admin/includes/image.php' );

          wp_update_attachment_metadata( $upload_id, wp_generate_attachment_metadata( $upload_id, $new_file_path ) );
        }

         $attachmentUrl = wp_get_attachment_url( $upload_id );
         global $wpdb;
         $table_name = $wpdb->prefix . 'jobapplication';

         $sql = $wpdb->insert(
           $table_name,
           array(
              'postId' => $postId,
              'name' => $name,
              'phone' => $phone,
              'fb_name' => $fbName,
              'fb_email' => $fbEmail,
              'fb_phone' => $fbPhone,
              'message' => $message,
              'cvPath' => $attachmentUrl,
              'time' => date('Y-m-d H:i:s')
           )
         );
         if($sql){
          $successLink = get_theme_opt('application_success_url');
          $failedLink = get_theme_opt('application_failed_url');
          $to      = $fbEmail;
          $subject = 'Info. reguarding Job Application';
          // $message = 'JOB Title: '.$post->post_title.'<br>Name: '.$name.'<br>Email: '.$fbEmail.'<br>Phone: '.$phone.'<br>Message: '.$message.'<br>Cvpath: '.$attachmentUrl.'<br>';

          $body = '<!DOCTYPE html>
                  <html>
                  <head>
                    <style>
                      th, td {padding: 0; margin: 0; text-align: left;}
                    </style>

                  </head>
                  <body>
                  <h2>Job Application Details</h2>
                  <table>
                    <tr>
                      <th width="120">Job Title</th>
                      <td>'.$post->post_title.'</td>
                    </tr>
                    <tr>
                      <th>Name</th>
                      <td>'.$name.'</td>
                    </tr>
                    <tr>
                      <th>FB Email</th>
                      <td>'.$fbEmail.'</td>
                    </tr>

                    <tr>
                      <th>Phone</th>
                      <td>'.$phone.'</td>
                    </tr>

                    <tr>
                      <th>Message </th>
                      <td>'.$message.'</td>
                    </tr>
                    <tr>
                      <th>CV </th>
                      <td>
                        <a href="' . $attachmentUrl .' "> CV download link </a>
                      </td>
                    </tr>
                  </table>
                  </body>
                  </html>';

          $from = get_theme_opt('job-admin-email');
          $bcc = get_theme_opt('job-admin-email');
          $headers = 'From: '.$name.' <wordpress@dws.wordpress-studio.io>' . "\r\n";
          $headers = 'CC: '. $from . "\r\n";
          $headers .= "MIME-Version: 1.0 \n";
          $headers .= "Content-type: text/html; charset=utf8 \n";

           $mail = wp_mail($to, $subject, $body, $headers);
             if($mail){
              // echo '<p>Mail sent successful</p>';
              wp_redirect( $successLink );
             }
             else{
              wp_redirect( $failedLink  );
             }
         }
         else{
           echo '<p>Something went wrong, try again!!</p>';
         }
        }
        ?>
        </div>
      </div>
      <div class="col-12 col-md-4 requirement-area">
      <h4>Requirements</h4>
        <?php
          echo '<div class="career-availability"><span>Availability:</span>'.get_post_meta( $post->ID, 'career_meta_availability', TRUE ).'</div>';
          echo '<div class="career-exp-level"><span>Experiance Level:</span>'.get_post_meta( $post->ID, 'career_meta_experience_level', TRUE ).'</div>';
          echo '<div class="career-language"><span>Languages:</span>'.get_post_meta( $post->ID, 'career_meta_languages', TRUE ).'</div>';
        ?>
        </div>
        </div>
  </div>
  <?php
        }
      ?>
  </div>
</div>
