<div class="service-facts-and-scores">
  <section class="container">
    <h2 class="service-facts-and-scores--title"><?php echo $attributes['title']; ?></h2>

    <div class="service-scoreboard">
      <?php foreach ($attributes['score-board'] as $inner) : ?>
        <div class="service-scoreboard-item">
          <div class="score-percentage">
            <strong></strong>
            <span class="d-none score"><?php echo $inner['score']; ?></span>
          </div>

          <div class="score-content">
            <p><?php echo $inner['score-content']; ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="service-facts-and-scores__footer">
      <?php if (!empty($attributes['know-more-button-link'])) : ?>
        <a href="<?php echo $attributes['know-more-button-link']; ?>" class="btn btn-knowmore">
          <?php echo $attributes['know-more-button']; ?>
        </a>
      <?php endif; ?>

      <?php if (!empty($attributes['check-out-service-button-link'])) : ?>
        <a href="<?php echo $attributes['check-out-service-button-link']; ?>" class="btn btn-check-out-service">
          <?php echo $attributes['check-out-service-button']; ?>
        </a>
      <?php endif; ?>

    </div>

  </section>
</div>