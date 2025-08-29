<?php

/**
 * About page Portfolio statistics section
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>
<section class="portfolio-statistics about-portfolio-statistics">
  <div class="container-fluid">
    <div class="row">
      <?php foreach ($attributes['statistics-card'] as $inner) : ?>
        <div class="card-col">
          <div class="card-box">
            <div class="card-icon">
              <span>
                <?php if (isset($inner['icon']['url'])) : ?>
                  <?php wp_twig_image($inner['icon']['id']) ?>
                <?php endif; ?>
              </span>
            </div>
            <!-- <div class="card-num"><?php /*echo $inner['stat-number']*/ ?></div> -->
            <div class="card-num num-counter" data-max="<?php echo $inner['stat-number'] ?>"></div>
            <div class="card-title"><?php echo $inner['box-title'] ?></div>
          </div>
        </div>
      <?php endforeach; ?>
      <div class="card-btn">
        <a href="<?php echo $attributes['button-url'] ?>" class="btn">
          <?php echo $attributes['button-text'] ?>
        </a>
      </div>
    </div>
  </div>
</section>