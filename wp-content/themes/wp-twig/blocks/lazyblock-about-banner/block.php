<?php
/**
 * About page banner
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

 $image_width = $attributes['image-width'] ? $attributes['image-width'] : 1209;
 $image_height = $attributes['image-height'] ? $attributes['image-height'] : 717;
 $customClassname = $attributes['className'] ? $attributes['className'] : '';
?>


<div class="wp-block-lazyblock-about-banner real-estate-banner <?php echo $customClassname; ?>"
<?php if (isset($attributes['background-image'])): ?>
style="background-image: url(<?php echo esc_url( $attributes['background-image']['url'] ); ?>);"
<?php endif; ?>
>
<div class="container">
<div class="row align-items-center">
  <div class="col-md-6 banner-img">
    <?php if ( isset( $attributes['image']['url'] ) ) : ?>
        <?php wp_twig_image($attributes['image']['id'], $image_width, $image_height, '', false); ?>
    <?php endif; ?>
  </div>
  <div class="col-md-6 banner-content">
    <h1 class="banner-title opacity-0"><?php echo $attributes['heading']; ?></h1>
    <a href="<?php echo $attributes['button-link']; ?>" class="btn btn-primary">
      <?php echo $attributes['button']; ?>
    </a>
  </div>
</div>
</div>
</div>
