<?php
//What makes us exceptional!
?>
<div class="service-list-with-poster">
  <section class="container">
  <strond class="service-list--title"><?php echo $attributes['heading']; ?></strond>
    <div class="service-list-with-poster__wraper">
      <div class="left-side-content-area">
        <div class="service-poster">
          <?php wp_twig_image($attributes['left-side-image']['id'], 590, 330); ?>
        </div>
        <div class="content-area">
          <?php echo $attributes['left-side-content']; ?>
        </div>
      </div>
      <div class="service-list__wraper">    
        <ul class="service-list">
          <?php foreach ($attributes['service-list'] as $inner) : ?>
            <li class="service-list-item"><?php echo $inner['service-list-item']; ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>
</div>