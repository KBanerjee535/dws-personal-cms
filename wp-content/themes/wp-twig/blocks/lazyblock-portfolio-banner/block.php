<?php

/**
 * Portfolio Banner
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>
<div class="portfolio-banner row">
  <div class="col-md-6 portfolio-banner--poster">
    <?php if (isset($attributes['banner-image']['url'])) : ?>
      <?php wp_twig_image($attributes['banner-image']['id'], 602, 603, 'lazy', true, true); ?>
    <?php endif; ?>
  </div>
  <div class="col-md-6 col-xl-5 portfolio-banner--cntbox">
    <h1 class="banner-title"><?php echo $attributes['heading']; ?></h1>
    <a href="<?php echo $attributes['button-link']; ?>" class="btn btn-primary">
      <?php echo $attributes['button']; ?>
    </a>
  </div>
</div>