<?php
//Client Testimonial 2 Columns
?>
<div class="two-column-testimonial">
  <div class="overlay-people">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/user-1.png" class="lazy user1" alt="man1" width="111" height="110" />
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/user-3.png" class="lazy user2" alt="man1" width="97" height="99" />
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/user-4.png" class="lazy user3" alt="man1" width="131" height="133" />
  </div>
  <div class="container">
    <h2 class="section-heading"><?php echo $attributes['section-heading']; ?></h2>
    <div class="row testimonials">
      <div class="swiper-container">
        <div class="swiper-wrapper">
          <?php foreach ($attributes['testimonial-rows'] as $inner) : ?>
            <div class="col-12 col-md-6 swiper-slide">
              <div class="clients-says-desktop d-none d-xl-block testimonial-text">
                <?php if (isset($inner['testimonial-text-desktop']['url'])) : ?>
                  <img data-src="<?php echo esc_url( $inner['testimonial-text-desktop']['url'] ); ?>" class="swiper-lazy" alt="testimonial">
                <?php endif; ?>
              </div>
              <div class="clients-says-tablet d-none d-md-block d-xl-none testimonial-text">
                <?php if (isset($inner['testimonial-text-tablet']['url'])) : ?>
                  <img data-src="<?php echo esc_url( $inner['testimonial-text-desktop']['url'] ); ?>" class="swiper-lazy" alt="testimonial">
                <?php endif; ?>
              </div>
              <div class="clients-says-mobile d-block d-md-none testimonial-text">
                <?php if (isset($inner['testimonial-text-mobile']['url'])) : ?>
                  <img data-src="<?php echo esc_url( $inner['testimonial-text-desktop']['url'] ); ?>" class="swiper-lazy" alt="testimonial">
                <?php endif; ?>
              </div>
              <div class="client-desc">
                <div class="client-image">
                  <?php if (isset($inner['testimonial-author-image']['url'])) : ?>
                    <img data-src="<?php echo esc_url( $inner['testimonial-author-image']['url'] ); ?>" class="swiper-lazy" alt="testimonial">
                  <?php endif; ?>
                </div>
                <div class="client-about">
                  <h3 class="name"><?php echo $inner['author-name']; ?></h3>
                  <p class="designation"><?php echo $inner['author-designation']; ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <span class="company-wrapper__after after-image">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/das-watermark.svg" alt="logo watermark" width="349" height="349" class="lazy" />
  </span>
  <div class="circle_3d">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/cirlce-blue.svg" alt="blue ball" width="64" height="64" class="lazy" />
  </div>
</div>