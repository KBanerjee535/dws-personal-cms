<div class="how-we-started">
  <div class="container">
    <div class="row">
      <div class="how-we-started__header">
        <h2 class="how-we-started--title"> <?php echo $attributes['how-we-started-title'] ?> </h2>
        <p class="how-we-started--details"> <?php echo $attributes['how-we-started-details'] ?> </p>
      </div>

      <ul class="how-we-started__list">
        <?php foreach ($attributes['how-we-started-list'] as $inner) : ?>
          <li class="how-we-started__list-item">
            <div class="how-we-started__list-wraper">
              <span class="icon">
                <?php if (isset($inner['icon']['url'])) : ?>
                  <?php wp_twig_image($inner['icon']['id'], 40, 40); ?>
                <?php endif; ?>
              </span>
              <h4 class="title"> <?php echo esc_html($inner['title']); ?> </h4>
              <p class="desc"> <?php echo esc_html($inner['desc']); ?> </p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>