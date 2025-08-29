<div class="service-benefit">
  <div class="container service-benefit__wraper">

    <h2 class="service-benefit--title"><?php echo $attributes['service-benefit-title']; ?></h2>

    <ul class="service-benefit__list">
      <?php foreach ($attributes['service-benefit-list'] as $inner) : ?>
        <li class="service-benefit__list-item">
          <?php echo $inner['service-benefit-points']; ?>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="service-benefit__footer">
      <a href="<?php echo $attributes['order-button-link']; ?>" class="btn-ghost">
        <?php echo $attributes['order-button']; ?>
      </a>
      <a href="<?php echo $attributes['skill-button-link']; ?>" class="btn-green">
        <?php echo $attributes['skill-button']; ?>
      </a>
    </div>
  </div>
</div>