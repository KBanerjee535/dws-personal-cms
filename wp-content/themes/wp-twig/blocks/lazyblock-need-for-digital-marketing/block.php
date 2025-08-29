<div class="marketing-list-with-poster">
  <section class="container">
  <h2 class="marketing-list--title"><?php echo $attributes['heading']; ?></h2>
    <div class="marketing-list-with-poster__wraper row">
      <div class="service-poster col-12 col-md-6">
      <?php echo $attributes['left-side-content']; ?>
      </div>
      <div class="marketing-list__wraper col-12 col-md-6">
      <h3><?php echo $attributes['title']; ?></h3>
        <ul class="marketing-list">
          <?php foreach ($attributes['benefit-list'] as $inner) : ?>
            <li class="marketing-list-item"><?php echo $inner['list-item']; ?></li>
          <?php endforeach; ?>
        </ul>
        <p><?php echo $attributes['content']; ?></p>
      </div>
    </div>
  </section>
</div>