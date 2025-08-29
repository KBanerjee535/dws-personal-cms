<div class="service-list-with-poster">
  <section class="container">
    <div class="service-list-with-poster__wraper row">
      <div class="service-poster col-12 col-lg-7 col-xl-6">
      <h2 class="service-list--title"><?php echo $attributes['title']; ?></h2>
      <p><?php echo $attributes['details']; ?></p>
        <ul class="service-list">
          <?php foreach ($attributes['service-list'] as $inner) : ?>
            <li class="service-list-item"><?php echo $inner['service-list-item']; ?></li>
          <?php endforeach; ?>
        </ul>
        <p><?php echo $attributes['content']; ?></p>
      </div>
      <div class="service-list__wraper col-12 col-lg-5 col-xl-6">
      <?php wp_twig_image($attributes['image']['id'], false); ?>
    </div>
    <div class="full-width__desc col-12">
      <p><?php echo $attributes['full-width-content']; ?></p>
    </div>
      </div>
  </section>
</div>