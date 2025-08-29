<span class="chooseus-register__before">
  <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/why-choose-bg.svg" alt="why choose bg" width="542" height="1033" class="lazy" />
</span>
<section class="why_choose_us--wrapper">
  <span class="chooseus-wrapper__before">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/why-choose-watermark.png" alt="why choose watermark" width="260" height="533" class="lazy" />
  </span>
  <div class="container">
    <div class="row">
      <div class="col-12 choose_title--wrapper">
        <h3 class="home_v1--title">
          <?php echo esc_html( $attributes['title'] ); ?>
        </h3>
        <?php echo $attributes['description']; ?>
      </div>
      <?php 
        foreach( $attributes['choose-steps'] as $column ):
      ?>
        <div class="col-md-6 col-lg-4 choose_cols">
          <div class="choose_details--wrapper">
            <div class="choose_details--img">
              <?php wp_twig_image($column['choose-image']['id']) ?>
            </div>
            <div class="choose_details">
              <h4 class="choose_heading"><?php echo $column['choose-heading']; ?></h4>
              <p><?php echo $column['choose-detail']; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <div class="col-12 know_more--wrapper">
        <a href="<?php echo esc_html( $attributes['know-more-link'] ); ?>" class="btn-home know_more--btn">
          <?php echo esc_html( $attributes['know-more-text'] ); ?>
        </a>
      </div>
    </div>
  </div>
</section>