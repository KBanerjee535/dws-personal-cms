<div class="page-info">
  <div class="container">
    <h2 class="title"> <?php echo $attributes['title']; ?></h2>
    <?php foreach ($attributes['details'] as $inner) : ?>
      <p class="details"> <?php echo $inner['page-details']; ?></p>
    <?php endforeach; ?>
  </div>
</div>