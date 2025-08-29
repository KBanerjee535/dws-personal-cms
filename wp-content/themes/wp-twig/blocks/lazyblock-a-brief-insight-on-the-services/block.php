<?php
// A brief insight on the services Section
?>
<div class="a-brief-insight">

  <div class="container">
  <h2 class="title"><?php echo $attributes['title']; ?></h2>
    <div class="row">
      <div class="a-brief-insight__header col-12 col-xl-3">
      <?php wp_twig_image($attributes['image']['id'], 211, 1735); ?>
      </div>

      <?php foreach ($attributes['service-list'] as $inner) : ?>
        <div class="a-brief-insight__list-item col-md-6 col-lg-3">
          <div class="a-brief-insight__list-item-wraper">

            <span class="a-brief-insight__list-item--icon">
              <?php if (isset($inner['icon']['url'])) : ?>
                <?php wp_twig_image($inner['icon']['id'], 60, 60); ?>
              <?php endif; ?>
            </span>

            <h4 class="a-brief-insight__list--title">
              <?php echo $inner['heading']; ?>
            </h4>

            <div class="a-brief-insight__list--details">
              <p><?php echo $inner['details']; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>


      <div class="row justify-content-center">
          <a href="<?php echo $attributes['button-url']; ?>" class="btn-center">
            <?php echo $attributes['button-text']; ?>
          </a>
      </div>

    </div>

  </div>

</div>