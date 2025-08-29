<div class="order-today-image">
  <div class="container">
    <div class="order-today-image__wraper">
      <div class="order-today-image__left">
        <h3 class="order-today-image--title">
          <?php if (isset($attributes['order-heading']['url'])) : ?>
            <?php wp_twig_image($attributes['order-heading']['id'], 718, 96); ?>
          <?php endif; ?>
        </h3>

        <a href="callto:<?php echo $attributes['contact-no-link']; ?>" class="contact-no">
          <?php if (isset($attributes['contact-no']['url'])) : ?>
            <?php wp_twig_image($attributes['contact-no']['id'], 230, 45); ?>
          <?php endif; ?>
        </a>
        <a href="mailto:<?php echo $attributes['contact-email-link']; ?>" class="contact-email">
          <?php if (isset($attributes['contact-email']['url'])) : ?>
            <?php wp_twig_image($attributes['contact-email']['id'], 355, 45); ?>
          <?php endif; ?>
        </a>
      </div>

      <div class="order-today-image__right">
        <a href="<?php echo $attributes['order-button-link']; ?>" class="btn btn-order-now">
          <?php if (isset($attributes['order-button']['url'])) : ?>
            <?php wp_twig_image($attributes['order-button']['id'], 204, 60); ?>
          <?php endif; ?>
        </a>
      </div>
    </div>
  </div>
</div>