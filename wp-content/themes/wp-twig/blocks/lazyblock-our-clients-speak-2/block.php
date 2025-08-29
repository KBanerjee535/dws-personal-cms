<div class="our-clients-speak-2">
  <div class="dws-bounce-ball">
    <svg width="235" height="235" viewBox="0 0 175 175" fill="none" xmlns="http://www.w3.org/2000/svg">
      <g filter="url(#filter0_d)">
        <circle cx="127.5" cy="57.5" r="47.5" fill="url(#paint0_radial)" />
      </g>
      <defs>
        <filter id="filter0_d" x="0" y="0" width="175" height="175" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
          <feFlood flood-opacity="0" result="BackgroundImageFix" />
          <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
          <feOffset dx="-40" dy="30" />
          <feGaussianBlur stdDeviation="20" />
          <feColorMatrix type="matrix" values="0 0 0 0 0.0776042 0 0 0 0 0.187406 0 0 0 0 0.620833 0 0 0 0.1 0" />
          <feBlend mode="multiply" in2="BackgroundImageFix" result="effect1_dropShadow" />
          <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape" />
        </filter>
        <radialGradient id="paint0_radial" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(148.303 20.7482) rotate(103.87) scale(86.7821)">
          <stop stop-color="#62D0FF" />
          <stop offset="1" stop-color="#3071AD" />
        </radialGradient>
      </defs>
    </svg>
  </div>

  <section class="container">
    <div class="our-clients-speak-2__header">
      <h2 class="our-clients-speak-2--title"><?php echo $attributes['title']; ?></h2>
      <span class="inspired-by"><?php echo $attributes['sub-title']; ?></span>
    </div>

    <div class="our-clients-speak-2__list">
      <div class="swiper-container">
        <div class="swiper-wrapper">
          <?php foreach ($attributes['our-clients-speak2-list'] as $inner) : ?>
            <div class="swiper-slide">
              <div class="our-clients-speak-2__list--item ">
                <?php if (isset($inner['client-says-card']['url'])) : ?>
                  <img data-src="<?php echo esc_url($inner['client-says-card']['url']); ?>" class="swiper-lazy" alt="client testimonial">
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- avater -->
    <div class="avater avter-1">
      <div class="avter-pic">
        <?php if (isset($attributes['avater1']['url'])) : ?>
          <?php wp_twig_image($attributes['avater1']['id'], 97, 97); ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="avater avter-2">
      <div class="avter-pic">
        <?php if (isset($attributes['avater2']['url'])) : ?>
          <?php wp_twig_image($attributes['avater2']['id'], 130, 130); ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="avater avter-3">
      <div class="avter-pic">
        <?php if (isset($attributes['avater3']['url'])) : ?>
          <?php wp_twig_image($attributes['avater3']['id'], 110, 110); ?>
        <?php endif; ?>
      </div>
    </div>

    <span class="bg-text-image">
      <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/12/testimony-watermark-1.svg" alt="contact text" width="211" height="815" class="lazy" />
    </span>
  </section>

</div>