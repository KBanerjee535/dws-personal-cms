<div class="feature-benefit">
  <div class="container feature-benefit__wraper">

    <ul class="feature-benefit__list">
      <?php foreach ($attributes['feature-list'] as $inner) : ?>
        <li class="feature-benefit__list-item">
          <h2><?php echo $inner['feature-tilte']; ?></h2>
          <p><?php echo $inner['feature-details']; ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <h2><?php echo $attributes['title']; ?></h2>
    <p><?php echo $attributes['content']; ?></p>
    <?php wp_twig_image($attributes['image']['id'], 300, 260); ?>
  </div>
</div>