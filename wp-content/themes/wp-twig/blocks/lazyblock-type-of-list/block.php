<section class="type-of-list">
  <div class="container">
    <div class="row">
      <?php foreach ($attributes['type-of-list'] as $inner) : ?>
        <a href="<?php echo $inner['service-link']; ?>" class="type-of-list__item">
          <div class="type-of-list__item-wrapper clearfix">
            <div class="type-of-list--icon">
              <?php if (isset($inner['icon']['url'])) : ?>
                <?php wp_twig_image($inner['icon']['id'], 47, 47); ?>
              <?php endif; ?>
            </div>
            <h4 class="type-of-list--title"><?php echo $inner['title']; ?></h4>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>