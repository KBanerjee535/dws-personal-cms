<div class="check-out-our-services-image">
  <section class="container">
    <h2 class="check-out-our-services-image--title"><?php echo $attributes['section-title']; ?></h2>
    <div class="row check-out-our-services-image--row">
      <?php foreach ($attributes['service-list'] as $inner) : ?>
        <a href="<?php echo $inner['service-page-link']; ?>" class="col-sm-6 col-md-6 col-lg-4  d-flex align-items-center check-out-our-services-image--item">
          <div class="check-out-our-services-image--item-icon pr-2">
            <?php wp_twig_image($inner['service-logo']['id'], 183, 183); ?>
          </div>

          <h4 class="check-out-our-services-image--item-title">
            <?php wp_twig_image($inner['service-name']['id'], 450, 50); ?>
          </h4>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-center">
      <a href="<?php echo $attributes['button-link']; ?>" class="btn btn-knowmore">
        <?php echo $attributes['button']; ?>
      </a>
    </div>
  </section>

  <span class="check-out-our-services-image--watermark">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/our-services_watermark.svg" alt="portfolio watermark" width="154" height="610" class="lazy" />
  </span>

  <div class="dws-bounce-ball">

    <svg width="175" height="175" viewBox="0 0 175 175" fill="none" xmlns="http://www.w3.org/2000/svg">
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
</div>