<div class="how-can-we-help">
  <div class="sliding-text before-image">
    <?php if (isset($attributes['watermark']['url'])) : ?>
        <?php wp_twig_image($attributes['watermark']['id'], 211, 1735); ?>
      <?php endif; ?>
  </div>
  <div class="container">
    <div class="row">
      <div class="how-can-we-help__header col-12 col-xl-8">
        <h2 class="how-can-we-help--title"><?php echo $attributes['title']; ?></h2>
        <p class="how-can-we-help--details"><?php echo $attributes['details']; ?> </p>
        <span class="how-can-we-help--subtitle"><?php echo $attributes['sub-title']; ?></span>
      </div>

      <?php foreach ($attributes['help-list'] as $inner) : ?>
        <div class="how-can-we-help__list-item col-md-6 col-lg-4">
          <div class="how-can-we-help__list-item-wraper">

            <span class="how-can-we-help__list-item--icon">
              <?php if (isset($inner['help-list-item-icon']['url'])) : ?>
                <?php wp_twig_image($inner['help-list-item-icon']['id'], 60, 60); ?>
              <?php endif; ?>
            </span>

            <h4 class="how-can-we-help__list--title">
              <?php echo $inner['help-list-item-title']; ?>
            </h4>

            <div class="how-can-we-help__list--details">
              <p><?php echo $inner['help-list-item-details']; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>


      <div class="how-can-we-help__footer">
        <a href="<?php echo $attributes['know-more-button-link']; ?>" class="btn-ghost">
          <?php echo $attributes['know-more-button']; ?>
        </a>
        <a href="<?php echo $attributes['check-out-service-button-link']; ?>" class="btn-green">
          <?php echo $attributes['check-out-service-button']; ?>
        </a>
      </div>

    </div>

    <span class="dotted-image">
      <img data-src="<?php echo get_template_directory_uri() ?>/static/images/checkout-dots.svg" alt="blue dots" width="213" height="472" class="lazy" />
    </span>
  </div>

</div>