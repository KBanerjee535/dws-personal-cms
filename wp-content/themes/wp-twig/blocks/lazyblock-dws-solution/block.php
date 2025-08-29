<div class="dws-solution">
  <div class="container dws-solution__wraper">
    <div class="dws-solution__left">
      <div class="dws-poster">
        <?php if ( isset( $attributes['dws-poster']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['dws-poster']['id']); ?>
        <?php endif; ?>
      </div>
      <a href="<?php echo $attributes['button-link']; ?>" class="btn btn-shop">
        <?php echo $attributes['button']; ?>
      </a>
      <div class="dws-bounce-ball">
        <?php if ( isset( $attributes['bounce-ball']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['bounce-ball']['id']); ?>
        <?php endif; ?>
      </div>
    </div>
    <div class="dws-solution__right">
      <h3 class="dws-solution--title"><?php echo $attributes['dws-title']; ?></h3>
      <div class="dws-solution--details"> <?php echo $attributes['dws-details']; ?> </div>
    </div>
  </div>

  <div class="dws-watermark">
    <?php if ( isset( $attributes['watermark']['url'] ) ) : ?>
      <?php wp_twig_image($attributes['watermark']['id']); ?>
    <?php endif; ?>
  </div>
</div>

