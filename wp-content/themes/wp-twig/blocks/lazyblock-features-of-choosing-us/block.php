<div class="how-can-we-help">
  <div class="container">
    <div class="row">

      <?php foreach ($attributes['feature-list'] as $inner) : ?>
        <div class="how-can-we-help__list-item col-md-6 col-lg-6">
          <div class="how-can-we-help__list-item-wraper">

            <span class="how-can-we-help__list-item--icon">
              <?php if (isset($inner['icon-image']['url'])) : ?>
                <?php wp_twig_image($inner['icon-image']['id'], 60, 60); ?>
              <?php endif; ?>
            </span>

            <h4 class="how-can-we-help__list--title">
              <?php echo $inner['title']; ?>
            </h4>

            <div class="how-can-we-help__list--details">
              <p><?php echo $inner['content']; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</div>