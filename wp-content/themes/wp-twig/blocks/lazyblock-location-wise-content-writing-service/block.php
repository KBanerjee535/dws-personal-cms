<div class="location-wise-content-writing-service">
  <section class="container">
    <h2 class="location-wise-content-writing-service--title"><?php echo $attributes['title']; ?></h2>

    <div class="location-wise-content-writing-service--subtitle">
      <?php echo $attributes['subtitle']; ?>
    </div>

    <div class="location-wise-content-writing-service__detailsbox">
      <div class="location-wise-content-writing-service__poster">
        <?php wp_twig_image($attributes['poster']['id'], 506, 260); ?>
      </div>
      <div class="location-wise-content-writing-service__details">
        <p><?php echo $attributes['details']; ?></p>
      </div>
    </div>

  </section>

  <span class="watermark">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/why-choose_watermark.svg" alt="contact text" width="211" height="815" class="lazy" />
  </span>
</div>