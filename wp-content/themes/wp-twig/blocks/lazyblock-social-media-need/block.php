<?php
// Social Post Need Section
?>
<div class="social-need">
  <div class="before-image">
  <svg width="152" height="173" viewBox="0 0 152 173" fill="none" xmlns="http://www.w3.org/2000/svg">
<g filter="url(#filter0_d)">
<path d="M101 51C101 79.1665 78.3904 102 50.5 102C22.6096 102 0 79.1665 0 51C0 22.8335 22.6096 0 50.5 0C78.3904 0 101 22.8335 101 51Z" fill="url(#paint0_radial)"/>
</g>
<defs>
<filter id="filter0_d" x="0" y="0" width="151.753" height="172.475" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"/>
<feOffset dx="25.3767" dy="45.098"/>
<feGaussianBlur stdDeviation="12.6883"/>
<feColorMatrix type="matrix" values="0 0 0 0 0.698039 0 0 0 0 0.74902 0 0 0 0 0.827451 0 0 0 0.6 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
</filter>
<radialGradient id="paint0_radial" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(72.6168 11.5401) rotate(103.739) scale(93.1243 92.3148)">
<stop stop-color="#62D0FF"/>
<stop offset="1" stop-color="#3071AD"/>
</radialGradient>
</defs>
</svg>

  </div>
  <div class="container">
    <div class="content-header text-center">
      <h2 class="section-title"><?php echo esc_html($attributes['section-heading']); ?></h2>
      <p class="section-desc"><?php echo esc_html($attributes['section-description']); ?></p>
    </div>
    <div class="row">
      <div class="col-12 col-md-6 content-area">
        <?php echo $attributes['left-side-content']; ?>
      </div>
      <div class="col-12 col-md-6">
      <?php if ( isset( $attributes['right-side-image']['url'] ) ) : ?>
        <?php wp_twig_image($attributes['right-side-image']['id'], 'lazy') ?>
      <?php endif; ?>
      </div>
    </div>
    <div class="content-bottom text-center">
      <p class="bottom-text"><?php echo esc_html($attributes['full-width-content']); ?></p>
      <div class="btn-group">
        <a href="<?php echo esc_url($attributes['button1-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['button1-text']); ?></a>
        <a href="<?php echo esc_url($attributes['button2-url']); ?>" class="btn-green"><?php echo esc_html($attributes['button2-text']); ?></a>
      </div>
    </div>
  </div>
  <div class="after-image">
  <svg width="430" height="1086" viewBox="0 0 430 1086" fill="none" xmlns="http://www.w3.org/2000/svg">
<ellipse cx="292.524" cy="3.53104" rx="3.52358" ry="3.53104" fill="url(#paint0_linear)"/>
<ellipse cx="344.203" cy="3.53104" rx="3.52358" ry="3.53104" fill="url(#paint1_linear)"/>
<ellipse cx="395.882" cy="3.53104" rx="3.52358" ry="3.53104" fill="url(#paint2_linear)"/>
<ellipse cx="292.524" cy="55.3193" rx="3.52358" ry="3.53104" fill="url(#paint3_linear)"/>
<ellipse cx="344.203" cy="55.3193" rx="3.52358" ry="3.53104" fill="url(#paint4_linear)"/>
<ellipse cx="395.882" cy="55.3193" rx="3.52358" ry="3.53104" fill="url(#paint5_linear)"/>
<ellipse cx="292.524" cy="107.108" rx="3.52358" ry="3.53104" fill="url(#paint6_linear)"/>
<ellipse cx="344.203" cy="107.108" rx="3.52358" ry="3.53104" fill="url(#paint7_linear)"/>
<ellipse cx="395.882" cy="107.108" rx="3.52358" ry="3.53104" fill="url(#paint8_linear)"/>
<ellipse cx="292.524" cy="158.897" rx="3.52358" ry="3.53104" fill="url(#paint9_linear)"/>
<ellipse cx="344.203" cy="158.897" rx="3.52358" ry="3.53104" fill="url(#paint10_linear)"/>
<ellipse cx="395.882" cy="158.897" rx="3.52358" ry="3.53104" fill="url(#paint11_linear)"/>
<ellipse cx="292.524" cy="210.686" rx="3.52358" ry="3.53104" fill="url(#paint12_linear)"/>
<ellipse cx="344.203" cy="210.686" rx="3.52358" ry="3.53104" fill="url(#paint13_linear)"/>
<ellipse cx="395.882" cy="210.686" rx="3.52358" ry="3.53104" fill="url(#paint14_linear)"/>
<ellipse cx="292.524" cy="262.474" rx="3.52358" ry="3.53104" fill="url(#paint15_linear)"/>
<ellipse cx="344.203" cy="262.474" rx="3.52358" ry="3.53104" fill="url(#paint16_linear)"/>
<ellipse cx="395.882" cy="262.474" rx="3.52358" ry="3.53104" fill="url(#paint17_linear)"/>
<ellipse cx="292.524" cy="314.263" rx="3.52358" ry="3.53104" fill="url(#paint18_linear)"/>
<ellipse cx="344.203" cy="314.263" rx="3.52358" ry="3.53104" fill="url(#paint19_linear)"/>
<ellipse cx="395.882" cy="314.263" rx="3.52358" ry="3.53104" fill="url(#paint20_linear)"/>
<ellipse cx="292.524" cy="366.051" rx="3.52358" ry="3.53104" fill="url(#paint21_linear)"/>
<ellipse cx="344.203" cy="366.051" rx="3.52358" ry="3.53104" fill="url(#paint22_linear)"/>
<ellipse cx="395.882" cy="366.051" rx="3.52358" ry="3.53104" fill="url(#paint23_linear)"/>
<ellipse cx="292.524" cy="417.84" rx="3.52358" ry="3.53104" fill="url(#paint24_linear)"/>
<ellipse cx="344.203" cy="417.84" rx="3.52358" ry="3.53104" fill="url(#paint25_linear)"/>
<ellipse cx="395.882" cy="417.84" rx="3.52358" ry="3.53104" fill="url(#paint26_linear)"/>
<ellipse cx="292.524" cy="469.628" rx="3.52358" ry="3.53104" fill="url(#paint27_linear)"/>
<ellipse cx="344.203" cy="469.628" rx="3.52358" ry="3.53104" fill="url(#paint28_linear)"/>
<ellipse cx="395.882" cy="469.628" rx="3.52358" ry="3.53104" fill="url(#paint29_linear)"/>
<path d="M374.186 458.571H263.345C259.81 458.571 256.956 455.646 257.001 452.072L257.584 405.499C257.629 401.924 260.556 399 264.09 399H374.932C378.466 399 381.321 401.924 381.276 405.499L380.693 452.072C380.648 455.646 377.72 458.571 374.186 458.571Z" fill="#9EC8FF"/>
<path d="M368.735 453.697H268.917C265.856 453.697 263.383 451.164 263.422 448.069L263.905 409.504C263.944 406.408 266.48 403.875 269.541 403.875H369.359C372.42 403.875 374.893 406.408 374.854 409.504L374.371 448.069C374.332 451.164 371.796 453.697 368.735 453.697Z" fill="white"/>
<path d="M306.394 455.863C305.73 480.413 294.211 487.995 294.211 487.995C294.211 487.995 299.385 473.914 295.545 467.054C291.704 460.195 285.314 457.306 285.314 457.306L306.394 455.863Z" fill="#9EC8FF"/>
<path d="M364.213 417.593H299.867C298.812 417.593 297.96 416.72 297.973 415.652L297.974 415.562C297.988 414.495 298.862 413.621 299.917 413.621H364.262C365.318 413.621 366.17 414.494 366.157 415.562L366.155 415.652C366.143 416.72 365.268 417.593 364.213 417.593Z" fill="#9EC8FF"/>
<path d="M364.109 425.897H299.763C298.708 425.897 297.856 425.024 297.869 423.957L297.87 423.866C297.884 422.799 298.758 421.926 299.813 421.926H364.159C365.214 421.926 366.066 422.799 366.053 423.866L366.052 423.957C366.039 425.024 365.165 425.897 364.109 425.897Z" fill="#9EC8FF"/>
<path d="M363.992 435.284H299.646C298.591 435.284 297.738 434.411 297.751 433.343L297.753 433.253C297.766 432.186 298.641 431.312 299.695 431.312H364.041C365.097 431.312 365.949 432.185 365.935 433.253L365.934 433.343C365.921 434.41 365.047 435.284 363.992 435.284Z" fill="#9EC8FF"/>
<path d="M292.154 424.272C292.065 431.35 287.358 437.088 281.641 437.088C275.924 437.088 271.36 431.35 271.449 424.272C271.537 417.194 276.244 411.455 281.962 411.455C287.68 411.455 292.242 417.194 292.154 424.272Z" fill="#9EC8FF"/>
<path d="M273.025 968.955C423.813 968.955 546.05 846.515 546.05 695.477C546.05 544.44 423.813 422 273.025 422C122.237 422 0 544.44 0 695.477C0 846.515 122.237 968.955 273.025 968.955Z" fill="#D5EBFE" fill-opacity="0.2"/>
<g>
<path d="M285.292 726.513C285.292 726.513 277.659 733.631 268.119 729.029C258.579 724.428 223.746 699.771 224.806 693.754C225.866 687.737 242.144 686.297 242.144 686.297C242.144 686.297 292.569 726.229 285.292 726.513Z" fill="#255096"/>
<path d="M276.113 725.584C282.645 724.538 261.152 707.416 254.125 700.337C247.098 693.259 242.564 689.955 242.564 689.955C242.564 689.955 230.55 691.42 230.55 693.755C230.55 696.09 265.003 723.649 265.003 723.649C265.003 723.649 273.166 726.056 276.113 725.584Z" fill="#FFC34E"/>
<path d="M318.29 756.384C318.29 756.384 305.746 735.148 299.739 729.485C293.731 723.822 273.45 712.844 270.373 712.777C265.11 712.662 288.432 728.423 288.432 728.423C288.432 728.423 285.252 748.951 288.079 756.384C290.906 763.817 320.587 773.727 320.587 773.727L318.29 756.384Z" fill="#FDB3B1"/>
<path d="M341.611 778.675C341.611 778.675 321.117 747.882 316.524 750.006C311.931 752.13 299.563 778.675 299.563 778.675C299.563 778.675 335.605 816.192 335.605 809.113C335.605 802.035 341.611 778.675 341.611 778.675Z" fill="#D64543"/>
<path d="M398.286 613.765C398.286 613.765 419.488 688.799 433.621 719.945C447.755 751.091 454.822 809.136 451.995 911.07C449.169 1013 468.956 1010.17 439.275 1022.91C409.593 1035.65 303.589 1014.42 289.455 981.857C275.321 949.294 298.919 816.726 333.977 768.08C368.589 720.053 384.153 702.955 384.153 691.63C384.153 680.304 370.473 632.169 370.473 632.169L398.286 613.765Z" fill="#FDB3B1"/>
<path d="M289.454 981.857C275.32 949.295 298.918 816.726 333.976 768.08C350.095 745.715 362.081 730.059 370.289 718.568C387.07 708.535 405.601 699.188 423.381 693.755C426.937 703.795 430.457 712.971 433.621 719.946C447.755 751.092 454.822 809.137 451.995 911.07C449.169 1013 468.955 1010.17 439.275 1022.91C409.593 1035.66 303.589 1014.42 289.454 981.857Z" fill="#E75755"/>
<path d="M435.977 680.304C435.625 674.478 360.125 704.372 359.653 710.035C359.182 715.697 354.728 736.822 348.475 748.204C342.222 759.586 453.584 823.159 449.489 792.206C445.393 761.254 436.919 695.878 435.977 680.304Z" fill="#E75755"/>
<path d="M384.087 692.894C384.128 692.464 384.151 692.043 384.151 691.63C384.151 680.305 370.472 632.169 370.472 632.169L398.286 613.765C398.286 613.765 403.208 631.185 409.889 652.72C401.251 678.569 393.166 687.381 384.087 692.894Z" fill="#E38540"/>
<path d="M320.291 650.501C326.169 677.182 344.567 696.158 365.832 690.939C381.428 687.112 405.402 665.264 397.715 633.388C391.31 606.828 369.74 588.907 348.36 593.633C326.98 598.359 314.412 623.82 320.291 650.501Z" fill="#FDB3B1"/>
<path d="M296.153 824.203C276.853 790.82 274.697 759.638 261.024 749.9C241.79 736.201 225.99 705.566 232.956 704.359C239.923 703.152 268.119 729.029 268.119 729.029C268.119 729.029 260.781 718.969 262.533 718.13C264.286 717.29 278.49 727.618 280.693 739.818C282.897 752.018 310.182 808.093 333.073 826.053C355.962 844.012 315.451 857.587 296.153 824.203Z" fill="#FDB3B1"/>
<path d="M421.173 740.088C455.372 748.615 439.728 852.057 410.899 913.405C382.069 974.754 327.889 921.753 307.63 906.725C299.938 901.019 294.871 895.236 291.539 890.255C298.042 853.647 309.193 814.376 322.956 786.739C355.231 824.686 370.578 727.471 421.173 740.088Z" fill="#D64543"/>
<path d="M410.899 732.662C453.902 736.98 430.354 844.506 398.91 887.922C367.464 931.338 322.707 889.338 308.573 864.326C294.439 839.315 265.818 796.786 265.818 769.117C265.818 763.926 276.418 762.865 289.139 763.808C301.118 764.697 355.231 839.315 355.231 839.315C355.231 839.315 373.299 728.887 410.899 732.662Z" fill="#E75755"/>
<path d="M307.16 594.864C280.866 605.952 296.617 641.028 310.481 642.342C324.345 643.656 340.377 618.051 348.608 617.183C356.839 616.315 346.946 631.504 354.276 634.976C361.606 638.448 368.444 644.215 370.578 653.329C372.712 662.443 378.569 682.28 369.004 683.148C359.44 684.016 349.042 673.6 342.543 673.166C336.044 672.732 330.399 674.615 330.399 674.615C330.399 674.615 346.904 697.469 359.021 698.771C371.138 700.073 384.36 682.329 393.78 667.332C403.199 652.335 399.197 642.341 399.197 642.341C399.197 642.341 408.832 653.203 414.897 652.335C420.964 651.466 405.799 642.787 405.365 617.183C404.932 591.578 393.667 578.124 379.803 578.124C365.939 578.124 367.672 571.057 346.496 571.615C327.415 572.118 313.33 592.262 307.16 594.864Z" fill="#0F2D5C"/>
<path d="M374.792 635.995C369.999 635.549 365.617 640.547 365.004 647.158C364.391 653.769 367.779 659.489 372.572 659.935C377.365 660.381 381.747 655.384 382.36 648.773C382.974 642.162 379.585 636.441 374.792 635.995Z" fill="#FDB3B1"/>
</g>
<path d="M268.5 835C289.211 835 306 817.987 306 797C306 776.013 289.211 759 268.5 759C247.789 759 231 776.013 231 797C231 817.987 247.789 835 268.5 835Z" fill="#3E6BAB"/>
<path d="M267.662 771.969C272.525 771.289 276.716 783.523 276.381 787.431C276.045 791.339 285.436 786.921 289.963 790.32C294.491 793.718 293.149 811.39 289.963 812.579C286.777 813.769 273.927 813.939 269.789 811.73C265.65 809.521 262.856 809.934 262.856 809.934L260.723 791.448C260.723 791.448 263.302 790.66 266.153 788.111C269.003 785.562 267.662 771.969 267.662 771.969ZM246.031 815.297C247.204 816.317 260.452 819.545 261.122 812.749C261.793 805.952 258.439 791.509 258.439 791.509C258.439 791.509 249.222 791.038 246.031 792.691C244.8 793.329 244.857 814.278 246.031 815.297Z" fill="white"/>
<defs>
<filter id="filter0_d" x="156.782" y="520.583" width="341.081" height="565.079" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"/>
<feOffset dx="-13" dy="4"/>
<feGaussianBlur stdDeviation="27.5"/>
<feColorMatrix type="matrix" values="0 0 0 0 0.142639 0 0 0 0 0.181133 0 0 0 0 0.216667 0 0 0 0.2 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
</filter>
<linearGradient id="paint0_linear" x1="287.239" y1="-1.71648" x2="295.903" y2="2.95144" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint1_linear" x1="338.917" y1="-1.71648" x2="347.582" y2="2.95144" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint2_linear" x1="390.597" y1="-1.71648" x2="399.261" y2="2.95144" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint3_linear" x1="287.238" y1="50.0717" x2="295.903" y2="54.7397" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint4_linear" x1="338.917" y1="50.0717" x2="347.582" y2="54.7397" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint5_linear" x1="390.597" y1="50.0717" x2="399.261" y2="54.7397" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint6_linear" x1="287.238" y1="101.861" x2="295.903" y2="106.529" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint7_linear" x1="338.917" y1="101.861" x2="347.582" y2="106.529" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint8_linear" x1="390.597" y1="101.861" x2="399.261" y2="106.529" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint9_linear" x1="287.238" y1="153.649" x2="295.903" y2="158.317" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint10_linear" x1="338.917" y1="153.649" x2="347.582" y2="158.317" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint11_linear" x1="390.597" y1="153.649" x2="399.261" y2="158.317" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint12_linear" x1="287.238" y1="205.438" x2="295.903" y2="210.106" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint13_linear" x1="338.917" y1="205.438" x2="347.582" y2="210.106" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint14_linear" x1="390.597" y1="205.438" x2="399.261" y2="210.106" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint15_linear" x1="287.238" y1="257.226" x2="295.903" y2="261.894" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint16_linear" x1="338.917" y1="257.226" x2="347.582" y2="261.894" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint17_linear" x1="390.597" y1="257.226" x2="399.261" y2="261.894" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint18_linear" x1="287.238" y1="309.015" x2="295.903" y2="313.683" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint19_linear" x1="338.917" y1="309.015" x2="347.582" y2="313.683" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint20_linear" x1="390.597" y1="309.015" x2="399.261" y2="313.683" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint21_linear" x1="287.238" y1="360.804" x2="295.903" y2="365.471" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint22_linear" x1="338.917" y1="360.804" x2="347.582" y2="365.471" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint23_linear" x1="390.597" y1="360.804" x2="399.261" y2="365.471" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint24_linear" x1="287.238" y1="412.593" x2="295.903" y2="417.261" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint25_linear" x1="338.917" y1="412.593" x2="347.582" y2="417.261" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint26_linear" x1="390.597" y1="412.593" x2="399.261" y2="417.261" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint27_linear" x1="287.238" y1="464.381" x2="295.903" y2="469.049" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint28_linear" x1="338.917" y1="464.381" x2="347.582" y2="469.049" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
<linearGradient id="paint29_linear" x1="390.597" y1="464.381" x2="399.261" y2="469.049" gradientUnits="userSpaceOnUse">
<stop stop-color="#9CB6FF"/>
<stop offset="1" stop-color="#86ACFA"/>
</linearGradient>
</defs>
</svg>

  </div>
</div>