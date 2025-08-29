<?php

/**
 * Section 3 - Four Column Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<section class="home-section__four">
  <div class="container-fluid">
    <div class="row">
      <?php foreach ($attributes['columns'] as $inner) : ?>
        <div class="col-12 col-md-3 sec-col">
          <div class="wraper">
            <div class="col-icon">
              <?php
                $icon_width = isset($inner['icon-width']) ? $inner['icon-width'] : '100';
                $icon_height = isset($inner['icon-height']) ? $inner['icon-height'] : '100';
              ?>
              <?php if ( isset( $inner['icon']['url'] ) ) : ?>
                <?php wp_twig_image($inner['icon']['id'], $icon_width , $icon_height, 'lazy', true) ?>
              <?php endif; ?>
            </div>
            <div class="col-title">
              <?php echo $inner['column-title']; ?>
            </div>
            <div class="col-desc">
              <?php echo $inner['column-description']; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>