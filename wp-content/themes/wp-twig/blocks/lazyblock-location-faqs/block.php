<?php 
//Location Chennai FAQs
?>

<div class="location-faqs">
  <div class="container">
    <div class="top-header">
      <h2 class="heading"><?php echo $attributes['heading']; ?></h2>
      <p class="description"><?php echo $attributes['description']; ?></p>
    </div>
    <?php if($attributes['choose-template'] == 'two-column-faq') { ?>
    <div class="faqs-list row">
      <?php foreach($attributes['faqs-lists'] as $inner): ?>
      <div class="list-item col-12 col-md-6">
        <div class="item-wrapper">
          <h3 class="list-title"><?php echo $inner['faq-title']; ?></h3>
          <div class="list-desc"><?php echo $inner['faq-description']; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($attributes['button-url'])) : ?>
      <div class="button-row">
        <a href="<?php echo esc_url($attributes['button-url']); ?>" class="btn-blue">
          <?php echo esc_html($attributes['button-title']); ?>
        </a>  
      </div>
    <?php endif; ?>
  <?php } elseif($attributes['choose-template'] == 'single-column-with-left-image') { ?>
  <div class="faqs-list row image-left">
      <div class="col-12 col-md-6 col-xl-7 right-desc">
      <?php foreach($attributes['faqs-lists'] as $inner): ?>
        <div class="list-item ">
        <div class="item-wrapper">
          <h3 class="list-title"><?php echo $inner['faq-title']; ?></h3>
          <div class="list-desc"><?php echo $inner['faq-description']; ?></div>
        </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="section-image col-12 col-md-6 col-xl-5">
      <?php wp_twig_image($attributes['section-row-image']['id'], false, 'lazy'); ?>
      </div> 
    </div>
  <?php } elseif($attributes['choose-template'] == 'single-column-with-right-image') { ?>
    <div class="faqs-list row image-right">
      <div class="col-12 col-md-6 col-xl-7 left-desc">
      <?php foreach($attributes['faqs-lists'] as $inner): ?>
        <div class="list-item ">
        <div class="item-wrapper">
          <h3 class="list-title"><?php echo $inner['faq-title']; ?></h3>
          <div class="list-desc"><?php echo $inner['faq-description']; ?></div>
        </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="section-image col-12 col-md-6 col-xl-5">
      <?php wp_twig_image($attributes['section-row-image']['id'], false, 'lazy'); ?>
      </div> 
    </div>
  <?php } ?>
  </div>
</div>