<?php
//Features of a top content
?>
<div class="google-strike__location">
  <div class="container">
    <div class="section-top row">
      <div class="col-12 col-md-12">
        <h2 class="section-heading"><?php echo $attributes['heading']; ?></h2>
        <div class="section-description"><?php echo $attributes['content']; ?></div>
      </div>

    <div class="list-blocks row template2">
    <?php foreach( $attributes['feature-list'] as $k=>$inner ):?>
      
      <?php if($k === 0): ?>
        <div class="col-12 col-md-8">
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
              <p><?php echo $inner['sub-content']; ?></p>
            </div>

            </div>
        </div>
        <?php else: ?>
          <div class="col-12 col-md-4">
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
                <p><?php echo $inner['sub-content']; ?></p>
              </div>
              
            </div>
          </div>

        <?php endif; ?>
      <?php endforeach; ?>
        <div class="buttons-block__wraper">
            <a href="<?php echo $attributes['button-url']; ?>" class="btn btn-contact-us">
              <?php echo $attributes['button-text']; ?>
            </a>
        </div>
      </div>
    </div>
</div>
</div>