<section class="why-choose-dws-service__wraper">
  <div class="container">
    <div class="row">
      <div class="col-md-5">
        <div class="why-choose-dws-service__poster">
          <?php if (isset($attributes['service-poster']['url'])) : ?>
            <?php wp_twig_image($attributes['service-poster']['id'], 452, 405); ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-md-7 col-xl-7">
        <ul class="why-choose-dws-service__list">
          <?php foreach ($attributes['dws-services-list'] as $inner) : ?>
            <li class="why-choose-dws-service__list-item">
              <span class="why-choose-dws-service__list-icon">
                <?php if (isset($inner['service-icon']['url'])) : ?>
                  <?php wp_twig_image($inner['service-icon']['id'], 40, 40) ?>
                <?php endif; ?>
              </span>
              <h4 class="why-choose-dws-service__list-title">
                <?php echo $inner['service-name']; ?>
              </h4>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

    </div>
  </div>
</section>