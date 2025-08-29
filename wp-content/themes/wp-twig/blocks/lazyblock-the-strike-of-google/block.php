<div class="the-strike-of-google">
  <section class="container">

    <div class="the-strike-of-google__header">
      <h2 class="the-strike-of-google--title"><?php echo $attributes['header-title']; ?></h2>
      <p class="the-strike-of-google--subtitle"><?php echo $attributes['header-subtitle']; ?></p>
    </div>

    <div class="google-strike-list">
      <?php foreach ($attributes['google-strike-list'] as $inner) : ?>
        <div class=" col-md-6  col-xl-3">
          <div class="google-strike-list__item">
            <span class="google-strike-list__icon">
              <?php if (isset($inner['google-strike-list__icon']['url'])) : ?>
                <?php wp_twig_image($inner['google-strike-list__icon']['id'], 40, 40) ?>
              <?php endif; ?>
            </span>
            <h4 class="google-strike-list__title"><?php echo $inner['google-strike-list__title']; ?></h4>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="the-strike-of-google__wraper">
      <div class="the-strike-of-google__poster">
        <?php if (isset($attributes['the-strike-of-google__poster']['url'])) : ?>
          <?php wp_twig_image($attributes['the-strike-of-google__poster']['id'], 620, 312) ?>
        <?php endif; ?>
      </div>

      <div class="the-strike-of-google__details">
        <p><?php echo $attributes['the-strike-of-google__details']; ?></p>
      </div>
    </div>

  </section>
</div>