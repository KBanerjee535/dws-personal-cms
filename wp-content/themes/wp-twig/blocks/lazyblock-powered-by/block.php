<div class="powered-by">
  <div class="container">
    <ul class="powered-by__list">
      <?php foreach ($attributes['powered-by-list'] as $inner) : ?>
        <li class="powered-by__list-item">
          <?php if (isset($inner['powered-by-image-url']) && !empty($inner['powered-by-image-url'])) : ?>
            <a href="<?php echo esc_url( $inner['powered-by-image-url'] ); ?>" target="_blank">
              <?php if (isset($inner['powered-by-image']['url'])) : ?>
                <?php wp_twig_image($inner['powered-by-image']['id'], 100, 100); ?>
              <?php endif; ?>
            </a>
            <?php else: ?>
              <?php if (isset($inner['powered-by-image']['url'])) : ?>
                <?php wp_twig_image($inner['powered-by-image']['id'], 100, 100); ?>
              <?php endif; ?>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>