<?php
//Client Testimonial Version 3
?>
<div class="client-says__v3">
  <div class="container">
    <div class="row">
      <div class="col-12 col-md-7 left-content">
        <h2 class="section-title"><?php echo $attributes['section-heading']; ?></h2>
        <p class="section-desc"><?php echo esc_html($attributes['section-sub-heading']); ?></p>
        <div class="testimonial-card">
          <div class="swiper-container">
            <div class="swiper-wrapper">
              <?php foreach ($attributes['testimonial-cards'] as $testimonial) : ?>
                <div class="swiper-slide">
                  <div class="testimonial-blocks">
                    <div class="testimonial-card__mobile">
                      <div class="card-desc">
                        <?php if (isset($testimonial['description-mobile-version']['url'])) : ?>
                          <?php wp_twig_image($testimonial['description-mobile-version']['id'], 'lazy', false); ?>
                        <?php endif; ?>
                      </div>
                      <div class="card-author">
                        <?php if (isset($testimonial['author-mobile-version']['url'])) : ?>
                          <?php wp_twig_image($testimonial['author-mobile-version']['id'], 'lazy', false); ?>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="testimonial-card__tab">
                      <div class="card-desc">
                        <?php if (isset($testimonial['description-tablet-version']['url'])) : ?>
                          <?php wp_twig_image($testimonial['description-tablet-version']['id'], 'lazy', false); ?>
                        <?php endif; ?>
                      </div>
                      <div class="card-author">
                        <?php if (isset($testimonial['author-tablet-version']['url'])) : ?>
                          <?php wp_twig_image($testimonial['author-tablet-version']['id'], 'lazy', false); ?>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="testimonial-card__desk">
                      <div class="card-desc">
                        <?php if (isset($testimonial['description-desktop-version']['url'])) : ?>
                          <?php wp_twig_image($testimonial['description-desktop-version']['id'], 'lazy', false); ?>
                        <?php endif; ?>
                      </div>
                      <div class="card-author">
                        <?php if (isset($testimonial['author-desktop-version']['url'])) : ?>
                          <?php wp_twig_image($testimonial['author-desktop-version']['id'], 'lazy', false); ?>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-5">
        <?php if (isset($attributes['right-side-image']['url'])) : ?>
          <?php wp_twig_image($attributes['right-side-image']['id'], 'lazy', false); ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>