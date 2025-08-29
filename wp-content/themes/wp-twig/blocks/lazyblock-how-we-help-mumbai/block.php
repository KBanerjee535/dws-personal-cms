<?php 
//How will we help you - Mumbai
?>
<div class="how-we-help__mumbai">
  <div class="circle__3d">
    <img data-src="<?php echo site_url(); ?>/wp-content/uploads/2020/12/bounce-ball.svg" class="lazy" alt="bounce ball" width="127" height="127" />
  </div>
  <div class="before-image">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/curated-content.svg" class="lazy" alt="curated content" width="122" height="1067" />
  </div>
  <div class="container">
    <h2 class="heading"><?php echo esc_html($attributes['heading']); ?></h2>
    <p class="desc"><?php echo esc_html($attributes['description']); ?></p>
    <div class="list-items row">
      <?php foreach($attributes['help-lists'] as $item): ?>
      <div class="col-12 col-md-6">
        <div class="item-box">
          <div class="item-desc">
            <h3 class="item-title"><?php echo esc_html($item['list-title']); ?></h3>
            <p class="item-detail"><?php echo esc_html($item['list-deacription']); ?></p>
          </div>
          <div class="item-icon">
            <?php if ( isset( $item['list-image']['url'] ) ) : ?>
              <?php wp_twig_image($item['list-image']['id'], 'lazy', false); ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="dots">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/dots-image.svg" class="lazy" alt="dots" width="214" height="473" />
  </div>
</div>