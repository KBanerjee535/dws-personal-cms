<div class="col-md-6 col-lg-4 card_cols <?php echo $attributes['className']; ?>">
  <div class="card_wrapper">

    <div class="card-header">
      <h4 class="card_heading"><?php echo $attributes['card-heading']; ?></h4>
      <span class="card_subheading"><?php echo $attributes['list-heading']; ?></span>
    </div>

    <ul class="plan_list--wrapper">
      <?php
      foreach ($attributes['package-features'] as $row) :
      ?>
        <li class="plan_list <?php echo $row['disable-enable'] ? 'enable' : 'disable'; ?>">
          <span><?php echo $row['feature-text']; ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="price_wrapper">
      <span class="price">
        <?php echo $attributes['price']; ?>
      </span>
      <span class="calendar">
        <?php echo $attributes['calendar']; ?>
      </span>
    </div>
    <div class="select_wrapper">
      <a href="<?php echo $attributes['button-link']; ?>" class="btn-home-v1 select_btn">
        <?php echo $attributes['button-text']; ?>
      </a>
    </div>

    <div class="features-image">
      <?php if (isset($attributes['features-image']['url'])) : ?>
        <?php wp_twig_image($attributes['features-image']['id'], 100, 100); ?>
      <?php endif; ?>
    </div>
  </div>
</div>