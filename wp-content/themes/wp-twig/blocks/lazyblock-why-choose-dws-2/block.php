<section class="whychoose">
  <div class="whychoose__header">
    <h2 class="title"><?php echo $attributes['why-choose-header-title']; ?></h2>
    <p><?php echo $attributes['why-choose-header-subtitle']; ?></p>
  </div>
  <div class="rewriting__item">
    <div class="container">
      <div class="row">
        <?php foreach ($attributes['why-choose-list'] as $inner) : ?>
          <div class="col-lg-2">
            <div class="rewriting__item--wrapper clearfix">
              <div class="rewriting__item--wrapper-image">
                <!-- <img src="assets/img/item-icon1.svg" class="img-fluid" alt=""> -->
                <?php if (isset($inner['why-choose-list-icon']['url'])) : ?>
                  <?php wp_twig_image($inner['why-choose-list-icon']['id'], 47, 47); ?>
                <?php endif; ?>
              </div>
              <h4><?php echo $inner['why-choose-list-title']; ?></h4>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="rewriting__item--button">
        <p><?php echo $attributes['why-choose-footer-details']; ?></p>
        <a href="<?php echo $attributes['read-more-button-link']; ?>" class="btn btn-secondary">
          <?php echo $attributes['read-more-button']; ?>
        </a>
      </div>
    </div>
  </div>
</section>