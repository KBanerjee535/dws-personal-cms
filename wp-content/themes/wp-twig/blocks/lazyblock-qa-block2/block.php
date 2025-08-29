<div class="qa-block2">
  <div class="container">
    <div class="row">
      <?php foreach ($attributes['qa-block2'] as $inner) : ?>
        <div class="qa-block2__item">
          <div class="qa-block2__header">
            <h3 class="qa-block2--title"> <?php echo $inner['title']; ?></h3>
            <p class="qa-block2--details"> <?php echo $inner['details']; ?></p>
          </div>
          <div class="qa-block2__list">
            <h4 class="qa-block2__list--title"> <?php echo $inner['qa-block-list-title']; ?></h4>
            <p class="qa-block2__list--details"> <?php echo $inner['qa-block-list-details']; ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>