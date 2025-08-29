<section class="portfolio-contact">
  <div class="container">

    <span class="img-before">
      <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/contact-text.png" alt="contact text" width="128" height="494" class="lazy" />
    </span>
    
    <div class="row contact_row">

      <div class="col-lg-11">
        <h3 class="portfolio-contact--title">
          <?php echo esc_html( $attributes['portfolio-contact-title'] ); ?>
        </h3>
      </div>

      <div class="col-lg-4">
        <div class="portfolio-contact--bgimg">
          <?php if ( isset( $attributes['portfolio-contact-image']['url'] ) ) : ?>
            <img class="lazy" width="435" height="434" data-src="<?php echo esc_url( $attributes['portfolio-contact-image']['url'] ); ?>" alt="<?php echo esc_attr( $attributes['portfolio-contact-image']['alt'] ); ?>">
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="contact_form">
          <?php echo do_shortcode( $attributes['contact-form'] ); ?>
        </div>
      </div>

    </div>
  </div>
</section>