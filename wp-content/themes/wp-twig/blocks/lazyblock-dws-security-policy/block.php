<div class="dws-security-policy">
  <div class="container">
    <div class="dws-security-policy__wraper">
      <div class="dws-logo">
        <?php if (isset($attributes['dws-logo']['url'])) : ?>
          <?php wp_twig_image($attributes['dws-logo']['id'], 'lazy', false) ?>
        <?php endif; ?>
      </div>
      <h4 class="heading--title"> <?php echo $attributes['title']; ?></h4>
    </div>
    <div class="dws-poster">
      <?php if (isset($attributes['poster']['url'])) : ?>
        <?php wp_twig_image($attributes['poster']['id'], 'lazy', false) ?>
      <?php endif; ?>
    </div>
  </div>
</div>