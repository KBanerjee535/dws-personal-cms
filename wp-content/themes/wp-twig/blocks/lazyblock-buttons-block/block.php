<div class="buttons-block">
  <section class="container">
    <div class="buttons-block__wraper">
      <?php foreach ($attributes['buttons'] as $inner) : ?>
        <a href="<?php echo $inner['button-link']; ?>" class="btn <?php echo $inner['button-class']; ?>">
          <?php echo $inner['button-name']; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
</div>