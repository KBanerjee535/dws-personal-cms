<?php
// Article writting Service
?>

<section class="container">
  <div class="row">
    <div class="col-md-12 text-center">
        <h2 class="section-title"><?php echo $attributes['heading']; ?></h2>
    </div>
    <div class="col-md-9 service-listarea">
      <div class="col-12">
      <ul class="row">
      <?php foreach ($attributes['features'] as $inner) :?>
          <li class="col-md-6 service-list">
          <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="35" cy="35" r="33" stroke="#ff3a99" stroke-width="4"/>
            <path d="M46.2727 27L30.2727 43L23 35.7273" stroke="#ff3a99" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            
          </svg>

            <?php echo $inner['text']; ?>
          </li>
      <?php endforeach; ?>
      </ul>
      </div>
    </div>
    <div class="col-md-3 sectional-img">
      <?php wp_twig_image($attributes['image']['id']); ?>
    </div>
  </div>
</section>
<div class="dots">
<svg width="266" height="214" viewBox="0 0 266 214" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle cx="3.52358" cy="210.24" r="3.52358" transform="rotate(-90 3.52358 210.24)" fill="url(#paint2_linear)"/>
<circle cx="3.52358" cy="158.561" r="3.52358" transform="rotate(-90 3.52358 158.561)" fill="url(#paint3_linear)"/>
<circle cx="3.52358" cy="106.882" r="3.52358" transform="rotate(-90 3.52358 106.882)" fill="url(#paint2_linear)"/>
<circle cx="3.52358" cy="55.2025" r="3.52358" transform="rotate(-90 3.52358 55.2025)" fill="url(#paint3_linear)"/>
<circle cx="3.52358" cy="3.52329" r="3.52358" transform="rotate(-90 3.52358 3.52329)" fill="url(#paint4_linear)"/>
<circle cx="55.2028" cy="210.24" r="3.52358" transform="rotate(-90 55.2028 210.24)" fill="url(#paint5_linear)"/>
<circle cx="55.2028" cy="158.561" r="3.52358" transform="rotate(-90 55.2028 158.561)" fill="url(#paint6_linear)"/>
<circle cx="55.2028" cy="106.882" r="3.52358" transform="rotate(-90 55.2028 106.882)" fill="url(#paint7_linear)"/>
<circle cx="55.2028" cy="55.2025" r="3.52358" transform="rotate(-90 55.2028 55.2025)" fill="url(#paint8_linear)"/>
<circle cx="55.2028" cy="3.52329" r="3.52358" transform="rotate(-90 55.2028 3.52329)" fill="url(#paint9_linear)"/>
<circle cx="106.882" cy="210.24" r="3.52358" transform="rotate(-90 106.882 210.24)" fill="url(#paint10_linear)"/>
<circle cx="106.882" cy="158.561" r="3.52358" transform="rotate(-90 106.882 158.561)" fill="url(#paint11_linear)"/>
<circle cx="106.882" cy="106.882" r="3.52358" transform="rotate(-90 106.882 106.882)" fill="url(#paint12_linear)"/>
<circle cx="106.882" cy="55.2025" r="3.52358" transform="rotate(-90 106.882 55.2025)" fill="url(#paint13_linear)"/>
<circle cx="106.882" cy="3.52329" r="3.52358" transform="rotate(-90 106.882 3.52329)" fill="url(#paint14_linear)"/>
<circle cx="158.561" cy="210.24" r="3.52358" transform="rotate(-90 158.561 210.24)" fill="url(#paint15_linear)"/>
<circle cx="158.561" cy="158.561" r="3.52358" transform="rotate(-90 158.561 158.561)" fill="url(#paint16_linear)"/>
<circle cx="158.561" cy="106.882" r="3.52358" transform="rotate(-90 158.561 106.882)" fill="url(#paint17_linear)"/>
<circle cx="158.561" cy="55.2025" r="3.52358" transform="rotate(-90 158.561 55.2025)" fill="url(#paint18_linear)"/>
<circle cx="158.561" cy="3.52329" r="3.52358" transform="rotate(-90 158.561 3.52329)" fill="url(#paint19_linear)"/>
<circle cx="210.24" cy="210.24" r="3.52358" transform="rotate(-90 210.24 210.24)" fill="url(#paint20_linear)"/>
<circle cx="210.24" cy="158.561" r="3.52358" transform="rotate(-90 210.24 158.561)" fill="url(#paint21_linear)"/>
<circle cx="210.24" cy="106.882" r="3.52358" transform="rotate(-90 210.24 106.882)" fill="url(#paint22_linear)"/>
<circle cx="210.24" cy="55.2025" r="3.52358" transform="rotate(-90 210.24 55.2025)" fill="url(#paint23_linear)"/>
<circle cx="210.24" cy="3.52329" r="3.52358" transform="rotate(-90 210.24 3.52329)" fill="url(#paint24_linear)"/>
<circle cx="261.92" cy="210.24" r="3.52358" transform="rotate(-90 261.92 210.24)" fill="url(#paint25_linear)"/>
<circle cx="261.92" cy="158.561" r="3.52358" transform="rotate(-90 261.92 158.561)" fill="url(#paint26_linear)"/>
<circle cx="261.92" cy="106.882" r="3.52358" transform="rotate(-90 261.92 106.882)" fill="url(#paint27_linear)"/>
<circle cx="261.92" cy="55.2025" r="3.52358" transform="rotate(-90 261.92 55.2025)" fill="url(#paint28_linear)"/>
<circle cx="261.92" cy="3.52329" r="3.52358" transform="rotate(-90 261.92 3.52329)" fill="url(#paint29_linear)"/>
<defs>
<linearGradient id="paint0_linear" x1="-1.76179" y1="205.003" x2="6.8947" y2="209.677" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint1_linear" x1="-1.76179" y1="153.324" x2="6.8947" y2="157.998" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint2_linear" x1="-1.76179" y1="101.645" x2="6.8947" y2="106.319" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint3_linear" x1="-1.76179" y1="49.9661" x2="6.8947" y2="54.6394" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint4_linear" x1="-1.76179" y1="-1.71314" x2="6.8947" y2="2.96021" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint5_linear" x1="49.9174" y1="205.004" x2="58.5739" y2="209.677" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint6_linear" x1="49.9174" y1="153.324" x2="58.5739" y2="157.998" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint7_linear" x1="49.9174" y1="101.645" x2="58.5739" y2="106.319" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint8_linear" x1="49.9174" y1="49.9661" x2="58.5739" y2="54.6394" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint9_linear" x1="49.9174" y1="-1.71314" x2="58.5739" y2="2.96021" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint10_linear" x1="101.597" y1="205.004" x2="110.253" y2="209.677" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint11_linear" x1="101.597" y1="153.324" x2="110.253" y2="157.998" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint12_linear" x1="101.597" y1="101.645" x2="110.253" y2="106.319" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint13_linear" x1="101.597" y1="49.9661" x2="110.253" y2="54.6394" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint14_linear" x1="101.597" y1="-1.71314" x2="110.253" y2="2.96021" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint15_linear" x1="153.276" y1="205.004" x2="161.932" y2="209.677" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint16_linear" x1="153.276" y1="153.324" x2="161.932" y2="157.998" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint17_linear" x1="153.276" y1="101.645" x2="161.932" y2="106.319" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint18_linear" x1="153.276" y1="49.9661" x2="161.932" y2="54.6394" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint19_linear" x1="153.276" y1="-1.71314" x2="161.932" y2="2.96021" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint20_linear" x1="204.955" y1="205.004" x2="213.612" y2="209.677" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint21_linear" x1="204.955" y1="153.324" x2="213.611" y2="157.998" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint22_linear" x1="204.955" y1="101.645" x2="213.611" y2="106.319" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint23_linear" x1="204.955" y1="49.9661" x2="213.611" y2="54.6394" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint24_linear" x1="204.955" y1="-1.71314" x2="213.611" y2="2.96021" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint25_linear" x1="256.634" y1="205.004" x2="265.291" y2="209.677" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint26_linear" x1="256.634" y1="153.324" x2="265.291" y2="157.998" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint27_linear" x1="256.634" y1="101.645" x2="265.291" y2="106.319" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint28_linear" x1="256.634" y1="49.9661" x2="265.291" y2="54.6394" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint29_linear" x1="256.634" y1="-1.71314" x2="265.291" y2="2.96021" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
</defs>
</svg>


</div>