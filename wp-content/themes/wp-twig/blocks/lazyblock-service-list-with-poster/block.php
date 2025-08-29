<div class="service-list-with-poster">
  <section class="container">
    <div class="service-list-with-poster__wraper">
      <?php 
        $poster_width = isset($attributes['service-poster-width']) && $attributes['service-poster-width'] != 0 ? $attributes['service-poster-width'] : '840';
        $poster_height = isset($attributes['service-poster-height']) && $attributes['service-poster-width'] != 0 ? $attributes['service-poster-height'] : '473';
      ?>
      <div class="service-poster">
        <?php wp_twig_image($attributes['service-poster']['id'], $poster_width, $poster_height); ?>
      </div>
      <div class="service-list__wraper">
        <strond class="service-list--title"><?php echo $attributes['service-list-title']; ?></strond>
        <ul class="service-list">
          <?php foreach ($attributes['service-list'] as $inner) : ?>
            <li class="service-list-item"><?php echo $inner['service-list-item']; ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>
</div>