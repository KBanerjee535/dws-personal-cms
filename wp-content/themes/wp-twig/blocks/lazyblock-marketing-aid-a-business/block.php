<div class="service-list-with-poster">
  <section class="container">
    <div class="section-header">
      <h2 class="service-list--title"><?php echo $attributes['heading']; ?></h2>
      <p><?php echo $attributes['content']; ?></p>
    </div>
    <div class="service-list-with-poster__wraper row">
      <div class="service-list__wraper col-12 col-xl-8">
        <div class="row">
          <div class="col-12 col-md-4 list-column">
            <?php foreach ($attributes['first-service-list'] as $inner) : ?>
              <div class="type-of-list__item-wrapper clearfix">
                <div class="type-of-list--icon">
                  <?php if (isset($inner['icon-image']['url'])) : ?>
                    <?php wp_twig_image($inner['icon-image']['id'], false); ?>
                  <?php endif; ?>
                </div>
                <h4 class="type-of-list--title"><?php echo $inner['title']; ?></h4>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="col-12 col-md-4 list-column">
            <?php foreach ($attributes['second-service-list'] as $inner) : ?>
              <div class="type-of-list__item-wrapper clearfix">
                <div class="type-of-list--icon">
                  <?php if (isset($inner['icon-image']['url'])) : ?>
                    <?php wp_twig_image($inner['icon-image']['id'], false); ?>
                  <?php endif; ?>
                </div>
                <h4 class="type-of-list--title"><?php echo $inner['title']; ?></h4>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="col-12 col-md-4 list-column">
            <?php foreach ($attributes['third-service-list'] as $inner) : ?>
              <div class="type-of-list__item-wrapper clearfix">
                <div class="type-of-list--icon">
                  <?php if (isset($inner['icon-image']['url'])) : ?>
                    <?php wp_twig_image($inner['icon-image']['id'], false); ?>
                  <?php endif; ?>
                </div>
                <h4 class="type-of-list--title"><?php echo $inner['title']; ?></h4>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="service-poster col-12 col-xl-4">
        <p><?php echo $attributes['right-side-content']; ?></p>
        <?php wp_twig_image($attributes['right-side-image']['id'], 450, 320); ?>
      </div>

    </div>
  </section>
</div>