<?php 
//client logo and testimonial
?>
<div class="client-logo--testimonials">
  <div class="row">
    <div class="col-12 col-lg-5 client-logo-sets">
      <ul>
        <?php foreach($attributes['client-logos'] as $logo): ?>
          <li>
            <?php if (isset($logo['logo-image']['url'])) : ?>
              <?php wp_twig_image($logo['logo-image']['id'], false); ?>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="col-12 col-lg-7 client-testimonail-sets">
      <h2 class="heading"><?php echo $attributes['section-heading']; ?></h2>
      <?php foreach($attributes['client-testimonials'] as $testimonial): ?>
      <div class="testimonial-box">
        <div class="desc"><?php echo $testimonial['testimonial-description']; ?></div>
        <div class="bottom-section">
          <div class="author">
            <?php if (isset($testimonial['author-avatar']['url'])) : ?>
              <?php wp_twig_image($testimonial['author-avatar']['id']); ?>
            <?php endif; ?>
            <div class="author-details">
              <h3 class="name"><?php echo $testimonial['author-name']; ?></h3>
              <p class="designation"><?php echo esc_html($testimonial['author-designation']); ?></p>
            </div>
          </div>
          <?php if($testimonial['button-url'] && $testimonial['button-text'] ) :?>
            <div class="case-study-btn">
              <a href="<?php echo esc_url($testimonial['button-url']); ?>" class="btn-green"><?php echo esc_html($testimonial['button-text']); ?></a>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>