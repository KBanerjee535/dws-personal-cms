
<div class="team-expertise">
  <div class="container">
    <div class="row">
      <div class="team-expertise__poster col-md-6">
        <?php if ( isset( $attributes['poster']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['poster']['id']); ?>
        <?php endif; ?>
      </div>
      <div class="team-expertise__content col-md-6 col-xl-5">
          <h3 class="team-expertise--title"><?php echo $attributes['team-expertise-title']; ?></h3>
          <ul class="team-expertise__list">
            <?php foreach ( $attributes['team-expertise-list'] as $inner ): ?>
              <li class="team-expertise__list-item">
                <span class="team-expertise__list-icon">
                  <?php if ( isset( $inner['list-icon']['url'] ) ) : ?>
                    <?php wp_twig_image($inner['list-icon']['id']); ?>
                  <?php endif; ?>
                </span>
                <strong class="team-expertise__list-title"><?php echo $inner['list-title']; ?></strong>
                <div class="team-expertise__list-dtls"><?php echo $inner['list-details']; ?></div>
              </li>
            <?php endforeach; ?>
          </ul>
      </div>
    </div>
    <div class="team-expertise-watermark">
      <?php if ( isset( $attributes['watermark']['url'] ) ) : ?>
        <?php wp_twig_image($attributes['watermark']['id']); ?>
      <?php endif; ?>
    </div>
  </div>
</div>

