<?php

/**
 * Service Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<section class="home-service">
  <div class="container">
    <h2 class="section-title"><?php echo $attributes['section-title']; ?></h2>
    <div class="row">
      <?php foreach ($attributes['service-box'] as $service) : ?>
        <div class="col-12 col-md-4 service-box">
          <div class="service-box--header">
            <div class="box-icon">
              <?php if (isset($service['icon']['url'])) : ?>
                <a href="<?php echo esc_url($service['box-link']); ?>"><?php wp_twig_image($service['icon']['id']) ?></a>
              <?php endif; ?>
            </div>
            <div class="box-title">
              <a href="<?php echo esc_url($service['box-link']); ?>"><?php echo $service['box-title']; ?></a>
            </div>
          </div>
          <div class="box-desc">
            <?php echo $service['box-description']; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="row justify-content-center">
      <a href="<?php echo esc_url($attributes['button-url']); ?>" class="btn">
        <?php echo $attributes['button-text']; ?>
      </a>
    </div>
  </div>
  <div class="circle_3d1--wrapper">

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
</section>