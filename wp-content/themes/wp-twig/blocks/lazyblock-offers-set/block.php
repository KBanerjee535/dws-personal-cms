<div class="offer-sets">
  <div class="row">
    <?php foreach($attributes['offers'] as $offer) : ?>
      <div class="offer-col col-12 col-md-6 col-lg-4">
        <a href="<?php echo esc_url($offer['offer-url']); ?>" class="offer-box">
          <?php if (isset($offer['image']['url'])) : ?>
            <?php wp_twig_image($offer['image']['id'], 630, 373, 'lazy', false) ?>
          <?php endif; ?>
          <span class="overlay"><span class="content"><?php echo $offer['content']; ?></span></span>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>