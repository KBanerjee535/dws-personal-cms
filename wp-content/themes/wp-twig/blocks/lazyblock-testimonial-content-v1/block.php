<?php
/**
 * Project Testimonial section 
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<section class="testimonial_v1--wrapper">
  <div class="container">
    <div class="row">
      <div class="col-12 testimonial_title--wrapper">
        <h3 class="home_v1--title testimonial_title"><?php echo esc_html( $attributes['testimonial-title'] ); ?></h3>
      </div>
      <?php 
        foreach( $attributes['testimonial-steps'] as $column ):
      ?>
      <div class="col-md-4 testimonial_cols">
        <div class="testimonial_details--wrapper">
          <div class="testimonial_img--wrapper">
            <?php wp_twig_image($column['testimonial-image']['id']); ?>
          </div>
          <h4 class="testimonial_contents"><?php echo $column['testimonial-content']; ?></h4>
          <div class="author_details--wrapper">
            <span><?php echo $column['author-name']; ?></span>
            <span class="author_address"><?php echo $column['author-address']; ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="circle_3d1--wrapper">

        <svg width="175" height="175" viewBox="0 0 175 175" fill="none" xmlns="http://www.w3.org/2000/svg">
          <g filter="url(#filter0_d)">
            <circle cx="127.5" cy="57.5" r="47.5" fill="url(#paint0_radial)" />
          </g>
          <defs>
            <filter id="filter0_d" x="0" y="0" width="175" height="175" filterUnits="userSpaceOnUse"
              color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix" />
              <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
              <feOffset dx="-40" dy="30" />
              <feGaussianBlur stdDeviation="20" />
              <feColorMatrix type="matrix" values="0 0 0 0 0.0776042 0 0 0 0 0.187406 0 0 0 0 0.620833 0 0 0 0.1 0" />
              <feBlend mode="multiply" in2="BackgroundImageFix" result="effect1_dropShadow" />
              <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape" />
            </filter>
            <radialGradient id="paint0_radial" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse"
              gradientTransform="translate(148.303 20.7482) rotate(103.87) scale(86.7821)">
              <stop stop-color="#62D0FF" />
              <stop offset="1" stop-color="#3071AD" />
            </radialGradient>
          </defs>
        </svg>

      </div>
      <div class="circle_3d2--wrapper">
        <svg transform="scale(1.5)" width="175" height="175" viewBox="0 0 175 175" fill="none"
          xmlns="http://www.w3.org/2000/svg">
          <g filter="url(#filter0_d)">
            <circle cx="127.5" cy="57.5" r="47.5" fill="url(#paint0_radial)" />
          </g>
          <defs>
            <filter id="filter0_d" x="0" y="0" width="175" height="175" filterUnits="userSpaceOnUse"
              color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix" />
              <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
              <feOffset dx="-40" dy="30" />
              <feGaussianBlur stdDeviation="20" />
              <feColorMatrix type="matrix" values="0 0 0 0 0.0776042 0 0 0 0 0.187406 0 0 0 0 0.620833 0 0 0 0.1 0" />
              <feBlend mode="multiply" in2="BackgroundImageFix" result="effect1_dropShadow" />
              <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape" />
            </filter>
            <radialGradient id="paint0_radial" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse"
              gradientTransform="translate(148.303 20.7482) rotate(103.87) scale(86.7821)">
              <stop stop-color="#62D0FF" />
              <stop offset="1" stop-color="#3071AD" />
            </radialGradient>
          </defs>
        </svg>
      </div>
    </div>
  </div>
</section>