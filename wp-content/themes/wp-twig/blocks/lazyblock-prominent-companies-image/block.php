<section class="prominent_companies-image--wrapper">
  <div class="container">
    <div class="row">
      <div class="col-lg-4">
        <div class="prominent_companies-image--title">
          <h3 class="home_v1--title">
            <?php if (isset($attributes['title']['url'])) : ?>
              <?php wp_twig_image($attributes['title']['id'], 349, 189); ?>
            <?php endif; ?>
          </h3>
          <a href="<?php echo esc_html($attributes['button-link']); ?>" class="btn">
            <?php if (isset($attributes['button-text-image']['url'])) : ?>
              <?php wp_twig_image($attributes['button-text-image']['id'], 259, 60); ?>
            <?php endif; ?>
          </a>
        </div>
      </div>


      <?php foreach ($attributes['prominent-column'] as $inner) : ?>
        <div class="col-sm-6 col-lg-4 companies_cols">
          <div class="companies_details--wrapper">
            <?php if (isset($inner['company-logo-image']['url'])) : ?>
              <?php wp_twig_image($inner['company-logo-image']['id']); ?>
            <?php endif; ?>

            <?php if (isset($inner['text-image']['url'])) : ?>
              <?php wp_twig_image($inner['text-image']['id'], 357, 175); ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>



    </div>
  </div>

  <span class="company-wrapper__after after-image">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/das-watermark.svg" alt="logo watermark" width="349" height="349" class="lazy" />
</section>