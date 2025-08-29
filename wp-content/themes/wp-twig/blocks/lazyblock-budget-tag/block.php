<div class="budget-wrapper">
  <div class="row align-items-center">
    <div class="col-12 col-md-7 col-xxl-6">
      <div class="budget-content">
        <div class="row align-items-center">
          <div class="col-12 col-md-6">
            <div class="left-part">
              <?php echo $attributes['block-title']; ?>
              <span><?php echo $attributes['block-subtext']; ?></span>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="right-part">
              <div class="price">
                <span class="num"><?php echo $attributes['price']; ?></span>
                <span class="percentage"><span class="big">%</span> <br/>OFF</span>
              </div>
              <p><?php echo $attributes['price-tag-text'] ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-5 col-xxl-6 block-image">
      <?php if (isset($attributes['block-image']['url'])) : ?>
        <?php wp_twig_image($attributes['block-image']['id'], 348, 260, 'lazy', false) ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<div class="before-image">
  <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/package-discount.svg" alt="discount watermark" width="240" height="494" class="lazy" />
</div>