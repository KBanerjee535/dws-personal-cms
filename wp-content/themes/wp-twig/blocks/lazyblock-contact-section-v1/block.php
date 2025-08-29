<section class="contact_form--wrapper">
  <div class="container">
    <div class="row contact_row">
      <div class="col-md-6">
        <div class="contact_form--img">
          <span class="img-before">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/contact-text.png" alt="contact text" width="128" height="494" class="lazy" />
          </span>
          <h3 class="contact_title">
            <?php echo esc_html( $attributes['title'] ); ?>
          </h3>
          <?php if ( isset( $attributes['contact-image']['url'] ) ) : ?>
            <img class="lazy" width="435" height="434" data-src="<?php echo esc_url( $attributes['contact-image']['url'] ); ?>" alt="<?php echo esc_attr( $attributes['contact-image']['alt'] ); ?>">
          <?php endif; ?>
        </div>
      </div>
      <div class="col-md-6">
        <div class="contact_form">
          <?php echo do_shortcode( $attributes['contact-form'] ); ?>
        </div>
      </div>
    </div>
  </div>
</section>