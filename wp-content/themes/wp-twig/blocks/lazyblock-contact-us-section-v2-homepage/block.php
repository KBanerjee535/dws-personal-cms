<?php
/**
 * Contact us section v2 Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>

<section class="contact-us-v2">
  <div class="container">
    <div class="row">
      <div class="col-md-8 col-xl-8 offset-xl-1">
        <span class="contact_link--text">
          <?php echo esc_html( $attributes['content'] ); ?>
        </span>
      </div>
      <div class="col-md-4 col-xl-3">
        <div class="contact_link--btn">
          <a href="<?php echo esc_html( $attributes['button-link'] ); ?>" class="btn-home contact_us--btn">
            <?php echo esc_html( $attributes['button-text'] ); ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>