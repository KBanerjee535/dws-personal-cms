<section class="choose_a_package--wrapper">
  <span class="choose_a_package--before">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/package-watermark.png" alt="package watermark" width="154" height="595" class="lazy" />
  </span>
  <div class="container">
    <h3 class="home_v1--title">
      <?php echo esc_html( $attributes['title'] ); ?>
    </h3>
    <div class="row">
      <?php echo $attributes['package-content']; ?>
    </div>
  </div>
</section>