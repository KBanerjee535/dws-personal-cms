
<div class="faq-block">
  <div class="container">
    <div class="top-header">
      <h2 class="heading"><?php echo $attributes['faq-block-heading']; ?></h2>
    </div>
    <div class="faq-block-list">
      <?php foreach( $attributes['faq-block-list'] as $inner ): ?>
        <div class="list-item ">
          <div class="item-wrapper">
            <h3 class="list-title"><?php echo $inner['faq-list-title']; ?></h3>
            <div class="list-desc"><?php echo $inner['faq-list-description']; ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>