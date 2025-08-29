<div class="client-portfolio">

  <div class="client-portfolio__header">
    <div class="container client-portfolio__header-wraper">
      <h2 class="client-portfolio--title"><?php echo $attributes['portfolio-title']; ?></h2>
      <span class="client-portfolio--subtitle"><?php echo $attributes['portfolio-subtitle']; ?></span>
    </div>
  </div>

  <div class="client-portfolio__list">

    <?php foreach ($attributes['portfolio-list'] as $inner) : ?>
      <div class="client-portfolio__list-item">
        <div class="client-portfolio__list-item-watermark">

          <?php if (isset($inner['watermark-image']['url'])) : ?>
            <?php wp_twig_image($inner['watermark-image']['id']); ?>
          <?php endif; ?>

        </div>
        <div class="container">
          <div class="client-portfolio__list-item-wraper">
            <div class="client-portfolio__logo">
              <?php if (isset($inner['portfolio-logo']['url'])) : ?>
                <?php wp_twig_image($inner['portfolio-logo']['id'], '380', '480'); ?>
              <?php endif; ?>
            </div>
            <div class="client-portfolio__content">
              <div class="content-details">
                <p><?php echo $inner['portfolio-txt']; ?></p>
                <blockquote>
                  <?php echo $inner['client-says']; ?>
                </blockquote>
              </div>
              <div class="author-details">
                <span class="author-dp">
                  <?php if (isset($inner['author-image']['url'])) : ?>
                    <?php wp_twig_image($inner['author-image']['id']); ?>
                  <?php endif; ?>
                </span>
                <h4 class="author-name">
                  <?php echo $inner['author-name']; ?>
                </h4>
                <span class="author-desig">
                  <?php echo $inner['author-desig']; ?>
                </span>
              </div>

              <a href="<?php echo $inner['button-url']; ?>" class="btn btn-casestudy">
                <?php echo $inner['button']; ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</div>