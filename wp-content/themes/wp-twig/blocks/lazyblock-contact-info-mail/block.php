<div class="contact-info-mail">
  <div class="container">
    <h2 class="contact-info-mail--title"><?php echo $attributes['title']; ?></h2>
    <p class="contact-info-mail--details"><?php echo esc_html($attributes['details']); ?></p>
    <a class="contact-info--email" href="mailto:<?php echo $attributes['contact-email-link']; ?>">
      <?php echo esc_html($attributes['contact-email']); ?>
    </a>
  </div>
</div>