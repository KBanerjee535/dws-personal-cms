<div class="hiring-us">

  <!-- Section 1 -->
  <div class="hiring-us__sec1">
    <div class="container">
      <div class="hiring-us--wraper">
        <h2 class="hiring-us--title"> <?php echo $attributes['title']; ?> </h2>
        <ul class="hiring-us__step d-lg-none">
          <?php foreach ($attributes['added-steps'] as $inner) : ?>
            <li class="hiring-us__step-item"><?php echo $inner['step-item']; ?> </li>
          <?php endforeach; ?>
        </ul>

        <div class="hiring-us__step-typo d-none d-lg-block">
          <?php if (isset($attributes['added-step-typo']['url'])) : ?>
            <?php wp_twig_image($attributes['added-step-typo']['id'], 1163, 601); ?>
          <?php endif; ?>
          <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/creative-pencil-ball.svg" alt="blue ball" class="lazy floated-ball" width="152" height="172" />
        </div>

      </div>

      <div class="hiring-us__aside-image">
        <?php if (isset($attributes['hiring-us-aside-image']['url'])) : ?>
          <?php wp_twig_image($attributes['hiring-us-aside-image']['id'], 557, 281); ?>
        <?php endif; ?>
      </div>


    </div>

  </div>

  <!-- Section 2 -->
  <div class="hiring-us__sec2">
    <div class="container">
      <div class="hiring-us--wraper">
        <h2 class="hiring-us--subtitle"> <?php echo $attributes['sub-title']; ?> </h2>
        <ul class="hiring-us__list">
          <?php foreach ($attributes['added-list'] as $inner) : ?>
            <li class="hiring-us__list-item"><?php echo $inner['added-list-item']; ?> </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>

  <!-- Section 3 -->
  <div class="hiring-us__sec3">
    <div class="container">
      <div class="hiring-us--wraper">
        <p class="hiring-us--footer-note"> <?php echo $attributes['footer-note']; ?> </p>
        <div class="hiring-us--footer-buttons">
          <a href="<?php echo $attributes['know-more-button-link']; ?>" class="btn-ghost">
            <?php echo $attributes['know-more-button']; ?>
          </a>
          <a href="<?php echo $attributes['skill-button-link']; ?>" class="btn-green">
            <?php echo $attributes['skill-button']; ?>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Testimonial Watermark -->
  <span class="testimonial-watermark">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/12/newslatter.svg" alt="contact text" width="211" height="847" class="lazy" />
  </span>

  <!-- W watermark -->
  <div class="container w-watermark-container">
    <span class="w-watermark">
      <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/12/w-watermark.svg" alt="contact text" width="526" height="410" class="lazy" />
    </span>
  </div>

</div>