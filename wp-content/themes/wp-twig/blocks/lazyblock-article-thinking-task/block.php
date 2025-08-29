<?php
// Article Thinking Task: Service
?>
<div class="container">
  <div class="row">
    <div class="col-md-5 col-xl-5">
      <div class="left-column">
        <h2 class="section-heading"><?php echo $attributes['left-section-heading']; ?></h2>
        <div class="section-desc">
          <?php echo $attributes['left-section-description']; ?>
        </div>
      </div>
    </div>
    <div class="col-md-7 col-xl-7">
      <div class="right-column">
        <h3 class="section-heading"><?php echo esc_html($attributes['right-section-heading']); ?></h3>
        <p class="section-desc">
          <?php echo esc_html($attributes['right-scetion-description']); ?>
        </p>
        <div class="row">
          <?php foreach($attributes['set-of-tasks'] as $inner):?>
            <div class="col-md-6">
              <div class="task-box">
                <div class="task-icon"><?php echo $inner['icon']; ?></div>
                <div class="task-title"><?php echo $inner['task-title']; ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="circle">
<svg width="134" height="172" viewBox="0 0 134 172" fill="none" xmlns="http://www.w3.org/2000/svg">
<g filter="url(#filter0_d)">
<path d="M101 50.5C101 78.3904 78.3904 101 50.5 101C22.6096 101 0 78.3904 0 50.5C0 22.6096 22.6096 0 50.5 0C78.3904 0 101 22.6096 101 50.5Z" fill="url(#paint0_radial)"/>
</g>
<defs>
<filter id="filter0_d" x="0" y="0" width="151.753" height="171.475" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"/>
<feOffset dx="25.3767" dy="45.098"/>
<feGaussianBlur stdDeviation="12.6883"/>
<feColorMatrix type="matrix" values="0 0 0 0 0.698039 0 0 0 0 0.74902 0 0 0 0 0.827451 0 0 0 0.6 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
</filter>
<radialGradient id="paint0_radial" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(72.6168 11.427) rotate(103.87) scale(92.2631)">
<stop stop-color="#62D0FF"/>
<stop offset="1" stop-color="#3071AD"/>
</radialGradient>
</defs>
</svg>

</div>