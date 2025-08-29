<?php
//Hiring a content writing agency
?>
<div class="hiring-a-content-writing-agency hiring-agency-sector-v">
  <div class="container">
    <div class="row">
      <div class="hcwa-header">
        <h2 class="hcwa-header--title"><?php echo $attributes['heading']; ?></h2>
        <div class="hcwa-header--subtitle"><?php echo $attributes['content']; ?></div>
      </div>
      <div class="hcwa-list__wraper">
        <div class="list-blocks">
          <?php foreach ($attributes['features'] as $k => $inner) : ?>
            <div class="hcwa-list-item">
              <h3 class="hcwa-list-item--title"><?php echo $inner['title']; ?></h3>
              <div class="hcwa-list-item--desc">
                <p><?php echo $inner['sub-content']; ?></p>
              </div>
            </div>
            <?php if ($k === 0) : ?>
              <div class="hcwa-list-item">
                <div class="hcwa--poster">
                  <?php wp_twig_image($attributes['image']['id'], 'lazy') ?>
                </div>
              </div>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>