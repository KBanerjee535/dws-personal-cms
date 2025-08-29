<div class="section-image__wraper">
  <div class="container">
    <ul class="section-image">
      <?php if (isset($attributes['section-image']['url'])) : ?>
        <?php wp_twig_image($attributes['section-image']['id'], 463, 335); ?>
      <?php endif; ?>
    </ul>
  </div>
</div>