
<div class="order-today">
  <div class="container">
    <div class="order-today__wraper">
      <div class="order-today__left">
        <h3 class="order-today--title"><?php echo $attributes['order-heading']; ?></h3>

        <a href="callto:<?php echo $attributes['contact-no']; ?>" class="contact-no" >
          <span class="call-icon">
            <?php if ( isset( $attributes['call-icon']['url'] ) ) : ?>
              <?php wp_twig_image($attributes['call-icon']['id']); ?>
            <?php endif; ?>
          </span>
          <?php echo $attributes['contact-no']; ?>
        </a>
        <a href="mailto:<?php echo $attributes['contact-email']; ?>" class="contact-email" >
          <span class="mail-icon">
            <?php if ( isset( $attributes['mail-icon']['url'] ) ) : ?>
              <?php wp_twig_image($attributes['mail-icon']['id']); ?>
            <?php endif; ?>
          </span>
          <?php echo $attributes['contact-email']; ?>
        </a>
      </div>

      <div class="order-today__right">
        <a href="<?php echo $attributes['order-button-link']; ?>" class="btn btn-order-now">
          <?php echo $attributes['order-button']; ?>
        </a>
      </div>
    </div>
  </div>
</div>

