<section class="whatblog">
  <div class="whatblog__triangle">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/triangle-water-mark.png" alt="logo watermark" width="349" height="349" class="lazy img-fluid" />
  </div>
  <div class="container">
    <div class="whatblog__content">
      <h2 class="title"><?php echo $attributes['title']; ?></h2>
      <h4><?php echo $attributes['subtitle']; ?></h4>
      <div class="desc"><?php echo $attributes['details']; ?></div>
      <?php if($attributes['button']): ?>
      <div class="whatblog__content--button">
        <a class="btn btn-blue-primary" href="<?php echo $attributes['button-link']; ?>" class="btn-blue">
          <?php echo $attributes['button']; ?>
        </a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>