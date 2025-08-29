<?php 
//Plugin Lists for Mumbai
?>
<div class="plugin-lists__mumbai">
  <div class="container">
    <div class="list-group__row row">
      <div class="col-12 col-xl-7">
        <ul>
          <?php foreach($attributes['plugin-lists'] as $item) : ?>
          <li class="list-item">
            <h3 class="list-title"><?php echo $item['list-title']; ?></h3>
            <p class="list-desc"><?php echo $item['list-description']; ?></p>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="col-12 col-xl-5 text-center">
        <?php if (isset($attributes['rightside-image']['url'])) : ?>
          <?php wp_twig_image($attributes['rightside-image']['id'], 'lazy', false); ?>
        <?php endif; ?>
      </div>
    </div>
    <div class="full-width__section text-center">
      <p class="description"><?php echo $attributes['full-width-description']; ?></p>
      <div class="button-row">
        <a href="<?php echo esc_url($attributes['button-url']); ?>" class="btn-blue"><?php echo $attributes['button-text'] ?></a>
      </div>
    </div>
  </div>
</div>