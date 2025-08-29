<?php
/**
 * Project Latest blog
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<section class="latest_blogs--wrapper">
  <div class="container">
    <div class="row">
      <div class="col-lg-4">
        <div class="latest_blog--heading">
          <h3 class="home_v1--title"><?php echo esc_html( $attributes['blog-title'] ); ?></h3>
          <a class="btn-home-v1" href="<?php echo $attributes['button-link']; ?>">
            <?php echo esc_html( $attributes['button-text'] ); ?>
          </a>
        </div>
      </div>
      <?php
      $recent_posts = wp_get_recent_posts(array(
          'numberposts' => 4, // Number of recent posts thumbnails to display
          'post_status' => 'publish' // Show only the published posts
      ));
      foreach($recent_posts as $post) : ?>
          <div class="col-md-6 col-lg-4">
            <div class="latest_blog--cards">
              <a class="" href="<?php echo get_permalink($post['ID']) ?>">
                <?php 
                  $attachment_id = get_post_thumbnail_id($post['ID']);
                  wp_twig_image($attachment_id);
                ?> 
                <div class="blog_card--details">
                  <span class="date_schedule"><?php echo get_the_date( 'M d,y' ); ?></span>
                  <h4 class="post_title"><?php echo $post['post_title'] ?></h4>
                  <a href="<?php echo get_permalink($post['ID']) ?>" class="blog_btn">
                    Read More
                  </a>
                </div>
              </a>
            </div>
          </div>
      <?php endforeach; wp_reset_query(); ?>
    </div>
  </div>
</section>
