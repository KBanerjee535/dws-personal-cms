<div class="business-goals">
  <div class="container">

    <div class="row">
      <div class="business-goals__poster">
        <?php if ( isset( $attributes['business-goal-poster']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['business-goal-poster']['id'], 588, 787 ); ?>
        <?php endif; ?>
      </div>
    
      <div class="business-goals__content">
        <h3 class="business-goals--title"><?php echo $attributes['business-goal-title']; ?></h3>
        <ul class="business-goals__list">
          <?php foreach ( $attributes['goal-list'] as $inner ): ?>
            <li class="business-goals__list-item">
                <span class="business-goals__list--icon">
                  <?php if ( isset( $inner['icon']['url'] ) ) : ?>
                    <?php wp_twig_image($inner['icon']['id']); ?>
                  <?php endif; ?>
                </span>
                <h4 class="business-goals__list--title"><?php echo $inner['title']; ?></h4>
                <div class="business-goals__list--details"><?php echo $inner['details']; ?></div>
            </li>
          <?php endforeach; ?>
        </ul> 

        <a href="<?php echo $attributes['button-link']; ?>" class="btn btn-skill">
          <?php echo $attributes['button']; ?>
        </a>
      </div>
    </div>

  </div>
</div>

