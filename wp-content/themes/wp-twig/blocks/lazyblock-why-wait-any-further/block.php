<section class="cta-contact contact-section">
        <div class="cta-contact__shape d-none d-xl-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/cta-contact-shape-image.svg" width="732" height="969" class="img-fluid lazy" alt="cta contact shape">
        </div>
        <div class="cta-contact__slide--text d-none d-xl-block after-image">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/content-solution-image.svg" width="245" height="600" class="img-fluid lazy" alt="content watermark">
        </div>
        <div class="container">
            <div class="contact-section__contact-box">
                <div class="contact-section__contactbox--contact-banner">
                    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/contact-banner.svg" width="1270" height="375" class="img-fluid lazy" alt="contact banner">
                </div>
                <div class="contact-section__contactbox--contact-banner-overlay">
                    <h2><?php echo esc_html( $attributes['heading'] ); ?></h2>
                    <p><?php echo esc_html( $attributes['content'] ); ?></p>
                    <div class="contact-section__contactbox--contact-button clearfix">
                        <a 
                        href="https://api.whatsapp.com/send?phone=<?php echo esc_html( $attributes['whatsapp-no'] ? $attributes['whatsapp-no'] : $attributes['phone-no'] ); ?>&text=adsad" target="_blank">
                        <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/call-icon.svg" width="45" height="45" class="img-fluid lazy" alt="call icon"><?php echo esc_html( $attributes['phone-no'] ); ?></a>
                        <a href="mailto: <?php echo esc_html( $attributes['email-address'] ); ?>"><img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/mail-icon.svg" width="45" height="45" class="img-fluid lazy" alt="mail icon"><?php echo esc_html( $attributes['email-address'] ); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>