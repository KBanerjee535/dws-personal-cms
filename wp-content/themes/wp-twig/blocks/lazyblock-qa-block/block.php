<div class="qa-block">
  <div class="container">
    <div class="row">
      <?php foreach ($attributes['qa-blocks'] as $inner) : ?>
        <div class="qa-block__item">
          <h3 class="qa-block--title"> <?php echo $inner['title']; ?></h3>
          <p class="qa-block--details"> <?php echo $inner['details']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>