<div class="registered-company">
  <section class="container">
    <h2 class="registered-company--title"><?php echo $attributes['title']; ?></h2>

    <div class="registered-company__list">
      <div class="swiper-container">
        <div class="swiper-wrapper">
          <?php foreach ($attributes['registered-companies'] as $inner) : ?>
            <div class="swiper-slide">
              <div class="registered-company__list--item ">
                <div class="registered-company__list-icon">
                  <?php wp_twig_image($inner['registered-companies-logo']['id']); ?>
                </div>

              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>

    </div>

    <div class="d-flex justify-content-center">
      <?php if (isset($attributes['button']) && !empty($attributes['button']) && isset($attributes['button-link']) && !empty($attributes['button-link']) ) : ?>
        <a href="<?php echo $attributes['button-link']; ?>" class="btn-green">
          <?php echo $attributes['button']; ?>
        </a>
      <?php endif; ?>
    </div>
  </section>

</div>