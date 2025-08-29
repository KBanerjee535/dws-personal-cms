<?php

/**
 * Project Confirmation
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>

<section class="project-confirmation-wrapper">
  <div class="container">

  <!-- mobile & tablet version -->
  <div class="small-version">
  <svg width="343" height="1172" viewBox="0 0 343 1172" fill="none" xmlns="http://www.w3.org/2000/svg">
    <text x="80" y="33" class="project-confirmation-title"><?php echo esc_html($attributes['heading']); ?></text>

    <rect x="37.3011" y="0.301099" width="273.398" height="50.5846" rx="3.31209" stroke="#1E266D" stroke-width="0.602198"/>
    <path d="M212.792 56V153.3C212.792 159.568 207.711 164.649 201.443 164.649H130.564" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M212.374 63.3996C214.417 63.3996 216.074 61.7431 216.074 59.6998C216.074 57.6565 214.417 56 212.374 56C210.331 56 208.674 57.6565 208.674 59.6998C208.674 61.7431 210.331 63.3996 212.374 63.3996Z" fill="white" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M130.44 169.201V160.322L126 164.762L130.44 169.201Z" fill="#1787E0"/>
    <path d="M131.693 187.846H223.772" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M128.9 190.8C130.502 190.8 131.8 189.502 131.8 187.9C131.8 186.298 130.502 185 128.9 185C127.298 185 126 186.298 126 187.9C126 189.502 127.298 190.8 128.9 190.8Z" fill="white" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M223.172 193V182L228.672 187.5L223.172 193Z" fill="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 129.292C0 126.369 2.36916 124 5.29167 124H118.708C121.631 124 124 126.369 124 129.292V232.708C124 235.631 121.631 238 118.708 238H5.29167C2.36916 238 0 235.631 0 232.708V129.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][0]['details'] != '') : ?>
    <a href="#chart-content1a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="106" y="127" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 140H124V232.708C124 235.631 121.631 238 118.708 238H5.29167C2.36916 238 0 235.631 0 232.708V140Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.86298 134.513C9.31216 134.513 10.4869 133.336 10.4869 131.885C10.4869 130.433 9.31216 129.257 7.86298 129.257C6.4138 129.257 5.23901 130.433 5.23901 131.885C5.23901 133.336 6.4138 134.513 7.86298 134.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M15.2104 134.513C16.6596 134.513 17.8344 133.336 17.8344 131.885C17.8344 130.433 16.6596 129.257 15.2104 129.257C13.7612 129.257 12.5864 130.433 12.5864 131.885C12.5864 133.336 13.7612 134.513 15.2104 134.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M22.5573 134.513C24.0065 134.513 25.1813 133.336 25.1813 131.885C25.1813 130.433 24.0065 129.257 22.5573 129.257C21.1081 129.257 19.9333 130.433 19.9333 131.885C19.9333 133.336 21.1081 134.513 22.5573 134.513Z" fill="#DEE7EE"/>
    <foreignObject x="0" y="170" width="125" height="22" class="list-item1">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][0]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M260 389.292C260 386.369 262.369 384 265.292 384H337.708C340.631 384 343 386.369 343 389.292V534.708C343 537.631 340.631 540 337.708 540H265.292C262.369 540 260 537.631 260 534.708V389.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][3]['details'] != '') : ?>
    <a href="#chart-content4a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="325" y="387" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M260 400H343V534.708C343 537.631 340.631 540 337.708 540H265.292C262.369 540 260 537.631 260 534.708V400Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M267.863 394.513C269.312 394.513 270.487 393.336 270.487 391.885C270.487 390.433 269.312 389.256 267.863 389.256C266.414 389.256 265.239 390.433 265.239 391.885C265.239 393.336 266.414 394.513 267.863 394.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M275.21 394.513C276.66 394.513 277.834 393.336 277.834 391.885C277.834 390.433 276.66 389.256 275.21 389.256C273.761 389.256 272.586 390.433 272.586 391.885C272.586 393.336 273.761 394.513 275.21 394.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M282.557 394.513C284.006 394.513 285.181 393.336 285.181 391.885C285.181 390.433 284.006 389.256 282.557 389.256C281.108 389.256 279.933 390.433 279.933 391.885C279.933 393.336 281.108 394.513 282.557 394.513Z" fill="#DEE7EE"/>
    <foreignObject x="265" y="430" width="73" height="103" class="list-item4">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][3]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M238 137.292C238 134.369 240.369 132 243.292 132H337.708C340.631 132 343 134.369 343 137.292V240.708C343 243.631 340.631 246 337.708 246H243.292C240.369 246 238 243.631 238 240.708V137.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][1]['details'] != '') : ?>
    <a href="#chart-content2a" class="chart-pointer">
      <image href="<?php echo get_site_url();?>/wp-content/themes/wp-twig/static/images/orange-pointer.svg" height="10" width="10" x="325" y="135"></image>
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M238 148H343V240.708C343 243.631 340.631 246 337.708 246H243.292C240.369 246 238 243.631 238 240.708V148Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M245.863 142.513C247.312 142.513 248.487 141.336 248.487 139.885C248.487 138.433 247.312 137.257 245.863 137.257C244.414 137.257 243.239 138.433 243.239 139.885C243.239 141.336 244.414 142.513 245.863 142.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M253.21 142.513C254.66 142.513 255.834 141.336 255.834 139.885C255.834 138.433 254.66 137.257 253.21 137.257C251.761 137.257 250.586 138.433 250.586 139.885C250.586 141.336 251.761 142.513 253.21 142.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M260.557 142.513C262.006 142.513 263.181 141.336 263.181 139.885C263.181 138.433 262.006 137.257 260.557 137.257C259.108 137.257 257.933 138.433 257.933 139.885C257.933 141.336 259.108 142.513 260.557 142.513Z" fill="#DEE7EE"/>
    <foreignObject x="245" y="190" width="85" height="22" class="list-item2">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][1]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M37 267.292C37 264.369 39.3692 262 42.2917 262H172.708C175.631 262 178 264.369 178 267.292V370.708C178 373.631 175.631 376 172.708 376H42.2917C39.3692 376 37 373.631 37 370.708V267.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][2]['details'] != '') : ?>
    <a href="#chart-content3a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="160" y="265" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M37 278H178V409.708C178 412.631 175.631 415 172.708 415H42.2917C39.3692 415 37 412.631 37 409.708V278Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M44.863 272.513C46.3122 272.513 47.4869 271.336 47.4869 269.885C47.4869 268.433 46.3122 267.256 44.863 267.256C43.4138 267.256 42.239 268.433 42.239 269.885C42.239 271.336 43.4138 272.513 44.863 272.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M52.2104 272.513C53.6596 272.513 54.8344 271.336 54.8344 269.885C54.8344 268.433 53.6596 267.256 52.2104 267.256C50.7612 267.256 49.5864 268.433 49.5864 269.885C49.5864 271.336 50.7612 272.513 52.2104 272.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M59.5573 272.513C61.0065 272.513 62.1813 271.336 62.1813 269.885C62.1813 268.433 61.0065 267.256 59.5573 267.256C58.1081 267.256 56.9333 268.433 56.9333 269.885C56.9333 271.336 58.1081 272.513 59.5573 272.513Z" fill="#DEE7EE"/>
    <foreignObject x="52" y="290" width="113" height="113" class="list-item3">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][2]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M161 646.292C161 643.369 163.369 641 166.292 641H296.708C299.631 641 302 643.369 302 646.292V749.708C302 752.631 299.631 755 296.708 755H166.292C163.369 755 161 752.631 161 749.708V646.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][7]['details'] != '') : ?>
    <a href="#chart-content8a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="281" y="644" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M161 657H302V788.708C302 791.631 299.631 794 296.708 794H166.292C163.369 794 161 791.631 161 788.708V657Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M168.863 651.513C170.312 651.513 171.487 650.336 171.487 648.885C171.487 647.433 170.312 646.256 168.863 646.256C167.414 646.256 166.239 647.433 166.239 648.885C166.239 650.336 167.414 651.513 168.863 651.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M176.21 651.513C177.66 651.513 178.834 650.336 178.834 648.885C178.834 647.433 177.66 646.256 176.21 646.256C174.761 646.256 173.586 647.433 173.586 648.885C173.586 650.336 174.761 651.513 176.21 651.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M183.557 651.513C185.006 651.513 186.181 650.336 186.181 648.885C186.181 647.433 185.006 646.256 183.557 646.256C182.108 646.256 180.933 647.433 180.933 648.885C180.933 650.336 182.108 651.513 183.557 651.513Z" fill="#DEE7EE"/>
    <foreignObject x="175" y="680" width="106" height="108" class="list-item8">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][7]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M214.251 954V940L221.251 947L214.251 954Z" fill="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M188.902 950.804C190.504 950.804 191.804 949.504 191.804 947.902C191.804 946.299 190.504 945 188.902 945C187.299 945 186 946.299 186 947.902C186 949.504 187.299 950.804 188.902 950.804Z" fill="white" stroke="#1787E0"/>
    <path d="M192 947.776H218.251" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M130 714V700L123 707L130 714Z" fill="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M155.349 709.804C153.746 709.804 152.447 708.504 152.447 706.902C152.447 705.299 153.746 704 155.349 704C156.952 704 158.251 705.299 158.251 706.902C158.251 708.504 156.952 709.804 155.349 709.804Z" fill="white" stroke="#1787E0"/>
    <path d="M152.251 706.776H126" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M58 1079.29C58 1076.37 60.3692 1074 63.2917 1074H283.708C286.631 1074 289 1076.37 289 1079.29V1102.71C289 1105.63 286.631 1108 283.708 1108H63.2917C60.3692 1108 58 1105.63 58 1102.71V1079.29Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][9]['details'] != '') : ?>
    <a href="#chart-content10a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="270" y="1077" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M58 1090H289V1166.71C289 1169.63 286.631 1172 283.708 1172H63.2917C60.3692 1172 58 1169.63 58 1166.71V1090Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M65.863 1084.51C67.3122 1084.51 68.4869 1083.34 68.4869 1081.88C68.4869 1080.43 67.3122 1079.26 65.863 1079.26C64.4138 1079.26 63.239 1080.43 63.239 1081.88C63.239 1083.34 64.4138 1084.51 65.863 1084.51Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M73.2104 1084.51C74.6596 1084.51 75.8344 1083.34 75.8344 1081.88C75.8344 1080.43 74.6596 1079.26 73.2104 1079.26C71.7612 1079.26 70.5864 1080.43 70.5864 1081.88C70.5864 1083.34 71.7612 1084.51 73.2104 1084.51Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M80.5573 1084.51C82.0065 1084.51 83.1813 1083.34 83.1813 1081.88C83.1813 1080.43 82.0065 1079.26 80.5573 1079.26C79.1081 1079.26 77.9333 1080.43 77.9333 1081.88C77.9333 1083.34 79.1081 1084.51 80.5573 1084.51Z" fill="#DEE7EE"/>
    <foreignObject x="66" y="1110" width="216" height="55" class="list-item10">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][9]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M63 448.292C63 445.369 65.3692 443 68.2917 443H176.708C179.631 443 182 445.369 182 448.292V551.708C182 554.631 179.631 557 176.708 557H68.2917C65.3692 557 63 554.631 63 551.708V448.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][4]['details'] != '') : ?>
    <a href="#chart-content5a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="165" y="446" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M63 459H182V590.708C182 593.631 179.631 596 176.708 596H68.2917C65.3692 596 63 593.631 63 590.708V459Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M70.863 453.513C72.3122 453.513 73.4869 452.336 73.4869 450.885C73.4869 449.433 72.3122 448.256 70.863 448.256C69.4138 448.256 68.239 449.433 68.239 450.885C68.239 452.336 69.4138 453.513 70.863 453.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M78.2104 453.513C79.6596 453.513 80.8344 452.336 80.8344 450.885C80.8344 449.433 79.6596 448.256 78.2104 448.256C76.7612 448.256 75.5864 449.433 75.5864 450.885C75.5864 452.336 76.7612 453.513 78.2104 453.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M85.5573 453.513C87.0065 453.513 88.1813 452.336 88.1813 450.885C88.1813 449.433 87.0065 448.256 85.5573 448.256C84.1081 448.256 82.9333 449.433 82.9333 450.885C82.9333 452.336 84.1081 453.513 85.5573 453.513Z" fill="#DEE7EE"/>
    <foreignObject x="70" y="480" width="106" height="108" class="list-item5">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][4]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 635.292C0 632.369 2.36916 630 5.29167 630H113.708C116.631 630 119 632.369 119 635.292V738.708C119 741.631 116.631 744 113.708 744H5.29166C2.36916 744 0 741.631 0 738.708V635.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][6]['details'] != '') : ?>
    <a href="#chart-content7a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="100" y="633" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 646H119V777.708C119 780.631 116.631 783 113.708 783H5.29166C2.36916 783 0 780.631 0 777.708V646Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.86298 640.513C9.31216 640.513 10.4869 639.336 10.4869 637.885C10.4869 636.433 9.31216 635.256 7.86298 635.256C6.4138 635.256 5.23901 636.433 5.23901 637.885C5.23901 639.336 6.4138 640.513 7.86298 640.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M15.2104 640.513C16.6596 640.513 17.8344 639.336 17.8344 637.885C17.8344 636.433 16.6596 635.256 15.2104 635.256C13.7612 635.256 12.5864 636.433 12.5864 637.885C12.5864 639.336 13.7612 640.513 15.2104 640.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M22.5573 640.513C24.0065 640.513 25.1813 639.336 25.1813 637.885C25.1813 636.433 24.0065 635.256 22.5573 635.256C21.1081 635.256 19.9333 636.433 19.9333 637.885C19.9333 639.336 21.1081 640.513 22.5573 640.513Z" fill="#DEE7EE"/>
    <foreignObject x="6" y="700" width="106" height="108" class="list-item7">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][6]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M63 883.292C63 880.369 65.3692 878 68.2917 878H176.708C179.631 878 182 880.369 182 883.292V986.708C182 989.631 179.631 992 176.708 992H68.2917C65.3692 992 63 989.631 63 986.708V883.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][5]['details'] != '') : ?>
    <a href="#chart-content6a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="165" y="881" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M63 894H182V1025.71C182 1028.63 179.631 1031 176.708 1031H68.2917C65.3692 1031 63 1028.63 63 1025.71V894Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M70.863 888.513C72.3122 888.513 73.4869 887.336 73.4869 885.885C73.4869 884.433 72.3122 883.256 70.863 883.256C69.4138 883.256 68.239 884.433 68.239 885.885C68.239 887.336 69.4138 888.513 70.863 888.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M78.2104 888.513C79.6596 888.513 80.8344 887.336 80.8344 885.885C80.8344 884.433 79.6596 883.256 78.2104 883.256C76.7612 883.256 75.5864 884.433 75.5864 885.885C75.5864 887.336 76.7612 888.513 78.2104 888.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M85.5573 888.513C87.0065 888.513 88.1813 887.336 88.1813 885.885C88.1813 884.433 87.0065 883.256 85.5573 883.256C84.1081 883.256 82.9333 884.433 82.9333 885.885C82.9333 887.336 84.1081 888.513 85.5573 888.513Z" fill="#DEE7EE"/>
    <foreignObject x="70" y="930" width="106" height="108" class="list-item6">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][5]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M224 812.292C224 809.369 226.369 807 229.292 807H337.708C340.631 807 343 809.369 343 812.292V915.708C343 918.631 340.631 921 337.708 921H229.292C226.369 921 224 918.631 224 915.708V812.292Z" fill="#1787E0"/>
    <?php if ($attributes['project-list'][8]['details'] != '') : ?>
    <a href="#chart-content9a" class="chart-pointer">
      <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="10" width="10" x="325" y="810" />
    </a>
    <?php endif; ?>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M224 823H343V954.708C343 957.631 340.631 960 337.708 960H229.292C226.369 960 224 957.631 224 954.708V823Z" fill="#EEF2F6"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M231.863 817.513C233.312 817.513 234.487 816.336 234.487 814.885C234.487 813.433 233.312 812.256 231.863 812.256C230.414 812.256 229.239 813.433 229.239 814.885C229.239 816.336 230.414 817.513 231.863 817.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M239.21 817.513C240.66 817.513 241.834 816.336 241.834 814.885C241.834 813.433 240.66 812.256 239.21 812.256C237.761 812.256 236.586 813.433 236.586 814.885C236.586 816.336 237.761 817.513 239.21 817.513Z" fill="#DEE7EE"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M246.557 817.513C248.006 817.513 249.181 816.336 249.181 814.885C249.181 813.433 248.006 812.256 246.557 812.256C245.108 812.256 243.933 813.433 243.933 814.885C243.933 816.336 245.108 817.513 246.557 817.513Z" fill="#DEE7EE"/>
    <foreignObject x="230" y="860" width="106" height="108" class="list-item9">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][8]['title']; ?></div>
    </foreignObject>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M42 481V467L49 474L42 481Z" fill="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M192 312L192 323L186.5 317.5L192 312Z" fill="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M244 455V441L251 448L244 455Z" fill="#1787E0"/>
    <foreignObject x="50" y="60" width="126" height="35" class="project-confirmation-desc">
      <div xmlns="http://www.w3.org/1999/xhtml"><?php echo esc_html($attributes['content']); ?></div>
    </foreignObject>
    <path d="M188 334.837L204.38 334.837C214.305 334.837 222.351 342.883 222.351 352.808V543.21C222.351 553.135 214.305 561.181 204.38 561.181H188" stroke="#1787E0"/>
    <path d="M221.749 448.776H248" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M186.902 337.804C188.504 337.804 189.804 336.504 189.804 334.902C189.804 333.299 188.504 332 186.902 332C185.299 332 184 333.299 184 334.902C184 336.504 185.299 337.804 186.902 337.804Z" fill="white" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M186.902 563.867C188.504 563.867 189.804 562.568 189.804 560.965C189.804 559.363 188.504 558.063 186.902 558.063C185.299 558.063 184 559.363 184 560.965C184 562.568 185.299 563.867 186.902 563.867Z" fill="white" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0858 257.8C17.4842 257.8 16.1858 256.502 16.1858 254.9C16.1858 253.298 17.4842 252 19.0858 252C20.6875 252 21.9858 253.298 21.9858 254.9C21.9858 256.502 20.6875 257.8 19.0858 257.8Z" fill="white" stroke="#1787E0"/>
    <path d="M18.9856 258V458.029C18.9856 467.954 27.0315 476 36.9566 476H42" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M34.1963 796.902C34.1963 798.504 35.4955 799.804 37.0982 799.804C38.7008 799.804 40 798.504 40 796.902C40 795.299 38.7008 794 37.0982 794C35.4955 794 34.1963 795.299 34.1963 796.902Z" fill="white" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M53 1016V1002L60 1009L53 1016Z" fill="#1787E0"/>
    <path d="M37 799.5V991.029C37 1000.95 45.0459 1009 54.971 1009H60.0144" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M247 1063L261 1063L254 1070L247 1063Z" fill="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M251 967.902C251 969.504 252.299 970.804 253.902 970.804C255.505 970.804 256.804 969.504 256.804 967.902C256.804 966.299 255.505 965 253.902 965C252.299 965 251 966.299 251 967.902Z" fill="white" stroke="#1787E0"/>
    <path d="M254 971V1064" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M310 747L310 761L303 754L310 747Z" fill="#1787E0"/>
    <path d="M330.014 549.5V737.029C330.014 746.954 321.969 755 312.043 755H307" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M329.902 549.804C331.504 549.804 332.804 548.504 332.804 546.902C332.804 545.299 331.504 544 329.902 544C328.299 544 327 545.299 327 546.902C327 548.504 328.299 549.804 329.902 549.804Z" fill="white" stroke="#1787E0"/>
    <path d="M245.014 250V300.029C245.014 309.954 236.969 318 227.043 318H191" stroke="#1787E0"/>
    <path fill-rule="evenodd" clip-rule="evenodd" d="M244.902 255.804C246.504 255.804 247.804 254.504 247.804 252.902C247.804 251.299 246.504 250 244.902 250C243.299 250 242 251.299 242 252.902C242 254.504 243.299 255.804 244.902 255.804Z" fill="white" stroke="#1787E0"/>

<g>
    <?php if ($attributes['project-list'][0]['details'] != '') : ?>
      <foreignObject x="115" y="100" width="200" height="315" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content1a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][0]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][1]['details'] != '') : ?>
      <foreignObject x="45" y="100" width="200" height="315" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content2a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][1]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][2]['details'] != '') : ?>
      <foreignObject x="35" y="100" width="310" height="215" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content3a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][2]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][3]['details'] != '') : ?>
      <foreignObject x="62" y="220" width="203" height="315" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content4a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][3]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][4]['details'] != '') : ?>
      <foreignObject x="45" y="276" width="310" height="215" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content5a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][4]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][5]['details'] != '') : ?>
      <foreignObject x="45" y="710" width="310" height="215" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content6a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][5]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][6]['details'] != '') : ?>
      <foreignObject x="120" y="620" width="203" height="315" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content7a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][6]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][7]['details'] != '') : ?>
      <foreignObject x="-12" y="620" width="203" height="315" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content8a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][7]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][8]['details'] != '') : ?>
      <foreignObject x="20" y="750" width="203" height="315" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content9a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][8]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

    <?php if ($attributes['project-list'][9]['details'] != '') : ?>
      <foreignObject x="0" y="900" width="313" height="215" class="object-wapper">
      <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content10a">
        <button class="close"><span></span></button>
        <div><?php echo $attributes['project-list'][9]['details']; ?></div>
      </div>
      </foreignObject>
    <?php endif; ?>

</g>

  </svg>

</div>


  <!-- desktop version - 1024px -->
    <div class="large-desktop">
<svg width="1465" height="1266" viewBox="0 0 1465 1266" fill="none" xmlns="http://www.w3.org/2000/svg">
<text x="560" y="56" class="project-confirmation-title"><?php echo esc_html($attributes['heading']); ?></text>
<rect x="517.5" y="0.5" width="454" height="84" rx="5.5" stroke="#1E266D"/>
<text x="620" y="126" class="project-confirmation-desc"><?php echo esc_html($attributes['content']); ?></text>
<path d="M839.797 300.391H927.855C937.78 300.391 945.826 308.437 945.826 318.362V632.855C945.826 642.78 937.78 650.826 927.855 650.826H543.5" stroke="#1787E0" stroke-width="1.7971"/>
<path d="M944.895 476.797H1053.66" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M841.493 304.986C843.974 304.986 845.986 302.974 845.986 300.493C845.986 298.011 843.974 296 841.493 296C839.011 296 837 298.011 837 300.493C837 302.974 839.011 304.986 841.493 304.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M539.493 654.986C541.974 654.986 543.986 652.974 543.986 650.493C543.986 648.011 541.974 646 539.493 646C537.011 646 535 648.011 535 650.493C535 652.974 537.011 654.986 539.493 654.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1049 481.783V471L1054.39 476.391L1049 481.783Z" fill="#1787E0"/>
<path d="M585 106V219.964C585 229.889 576.954 237.935 567.029 237.935H224.174" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M584.493 114.986C586.974 114.986 588.986 112.974 588.986 110.493C588.986 108.011 586.974 106 584.493 106C582.012 106 580 108.011 580 110.493C580 112.974 582.012 114.986 584.493 114.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M225.303 242.696V231.913L219.912 237.304L225.303 242.696Z" fill="#1787E0"/>
<path d="M109 503V626.029C109 635.954 117.046 644 126.971 644H293" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M109.507 501.986C107.026 501.986 105.014 499.974 105.014 497.493C105.014 495.011 107.026 493 109.507 493C111.989 493 114 495.011 114 497.493C114 499.974 111.989 501.986 109.507 501.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M291.682 648.696V637.913L297.074 643.304L291.682 648.696Z" fill="#1787E0"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M570 1071.99C570 1067.02 574.023 1063 578.986 1063H937.015C941.977 1063 946 1067.02 946 1071.99V1242.01C946 1246.98 941.977 1251 937.014 1251H578.985C574.023 1251 570 1246.98 570 1242.01V1071.99Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][9]['details'] != '') : ?>
<a href="#chart-content10" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="914" y="1069" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M570 1090H946V1257.01C946 1261.98 941.977 1266 937.014 1266H578.985C574.023 1266 570 1261.98 570 1257.01V1090Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M583.351 1080.85C585.812 1080.85 587.807 1078.85 587.807 1076.39C587.807 1073.92 585.812 1071.93 583.351 1071.93C580.891 1071.93 578.896 1073.92 578.896 1076.39C578.896 1078.85 580.891 1080.85 583.351 1080.85Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M595.828 1080.85C598.288 1080.85 600.283 1078.85 600.283 1076.39C600.283 1073.92 598.288 1071.93 595.828 1071.93C593.367 1071.93 591.372 1073.92 591.372 1076.39C591.372 1078.85 593.367 1080.85 595.828 1080.85Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M608.303 1080.85C610.764 1080.85 612.759 1078.85 612.759 1076.39C612.759 1073.92 610.764 1071.93 608.303 1071.93C605.842 1071.93 603.847 1073.92 603.847 1076.39C603.847 1078.85 605.842 1080.85 608.303 1080.85Z" fill="#DEE7EE"/>
<foreignObject x="605" y="1143" width="304" height="94" class="list-item10">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][9]['title']; ?></div>
</foreignObject>
<path fill-rule="evenodd" clip-rule="evenodd" d="M949.985 735.985C949.985 731.023 954.008 727 958.971 727H1156.65C1161.61 727 1165.64 731.023 1165.64 735.986V987.58C1165.64 992.542 1161.61 996.565 1156.65 996.565H958.971C954.008 996.565 949.985 992.542 949.985 987.58V735.985Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][7]['details'] != '') : ?>
<a href="#chart-content8" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="1135" y="734" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M949.985 753.778H1165.64V987.579C1165.64 992.542 1161.61 996.565 1156.65 996.565H958.971C954.008 996.565 949.985 992.542 949.985 987.579V753.778Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M963.352 744.852C965.812 744.852 967.807 742.854 967.807 740.389C967.807 737.924 965.812 735.926 963.352 735.926C960.891 735.926 958.896 737.924 958.896 740.389C958.896 742.854 960.891 744.852 963.352 744.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M975.828 744.852C978.289 744.852 980.283 742.854 980.283 740.389C980.283 737.924 978.289 735.926 975.828 735.926C973.367 735.926 971.372 737.924 971.372 740.389C971.372 742.854 973.367 744.852 975.828 744.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M988.303 744.852C990.764 744.852 992.759 742.854 992.759 740.389C992.759 737.924 990.764 735.926 988.303 735.926C985.842 735.926 983.847 737.924 983.847 740.389C983.847 742.854 985.842 744.852 988.303 744.852Z" fill="#DEE7EE"/>
<foreignObject x="976" y="826" width="170" height="141" class="list-item8">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][7]['title']; ?></div>
</foreignObject>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1058 385.985C1058 381.023 1062.02 377 1066.99 377H1265.01C1269.98 377 1274 381.023 1274 385.986V578.014C1274 582.977 1269.98 587 1265.01 587H1066.99C1062.02 587 1058 582.977 1058 578.014V385.985Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][3]['details'] != '') : ?>
<a href="#chart-content4" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="1240" y="383" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1058 404H1274V578.014C1274 582.977 1269.98 587 1265.01 587H1066.99C1062.02 587 1058 582.977 1058 578.014V404Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1071.35 394.852C1073.81 394.852 1075.81 392.854 1075.81 390.389C1075.81 387.924 1073.81 385.926 1071.35 385.926C1068.89 385.926 1066.9 387.924 1066.9 390.389C1066.9 392.854 1068.89 394.852 1071.35 394.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1083.83 394.852C1086.29 394.852 1088.28 392.854 1088.28 390.389C1088.28 387.924 1086.29 385.926 1083.83 385.926C1081.37 385.926 1079.37 387.924 1079.37 390.389C1079.37 392.854 1081.37 394.852 1083.83 394.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1096.3 394.852C1098.76 394.852 1100.76 392.854 1100.76 390.389C1100.76 387.924 1098.76 385.926 1096.3 385.926C1093.84 385.926 1091.85 387.924 1091.85 390.389C1091.85 392.854 1093.84 394.852 1096.3 394.852Z" fill="#DEE7EE"/>
<foreignObject x="1084" y="450" width="165" height="162" class="list-item4">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][3]['title']; ?></div>
</foreignObject>
<path fill-rule="evenodd" clip-rule="evenodd" d="M308.985 479.985C308.985 475.023 313.008 471 317.971 471H515.652C520.615 471 524.638 475.023 524.638 479.985V731.58C524.638 736.542 520.615 740.565 515.652 740.565H317.971C313.008 740.565 308.985 736.542 308.985 731.58V479.985Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][4]['details'] != '') : ?>
<a href="#chart-content5" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="495" y="478" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M308.696 497.566H524.348V731.367C524.348 736.33 520.325 740.353 515.362 740.353H317.681C312.719 740.353 308.696 736.33 308.696 731.367V497.566Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M322.352 488.852C324.813 488.852 326.807 486.854 326.807 484.389C326.807 481.924 324.813 479.926 322.352 479.926C319.891 479.926 317.896 481.924 317.896 484.389C317.896 486.854 319.891 488.852 322.352 488.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M334.828 488.852C337.289 488.852 339.284 486.854 339.284 484.389C339.284 481.924 337.289 479.926 334.828 479.926C332.367 479.926 330.372 481.924 330.372 484.389C330.372 486.854 332.367 488.852 334.828 488.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M347.303 488.852C349.764 488.852 351.759 486.854 351.759 484.389C351.759 481.924 349.764 479.926 347.303 479.926C344.843 479.926 342.848 481.924 342.848 484.389C342.848 486.854 344.843 488.852 347.303 488.852Z" fill="#DEE7EE"/>
<foreignObject x="335" y="550" width="165" height="162" class="list-item5">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][4]['title']; ?></div>
</foreignObject>
<path fill-rule="evenodd" clip-rule="evenodd" d="M619 199.985C619 195.023 623.023 191 627.986 191H825.667C830.629 191 834.652 195.023 834.652 199.986V451.58C834.652 456.542 830.629 460.565 825.667 460.565H627.986C623.023 460.565 619 456.542 619 451.58V199.985Z" fill="#1787E0"/>

<path fill-rule="evenodd" clip-rule="evenodd" d="M618 218H835V470.014C835 474.977 830.977 479 826.015 479H626.986C622.023 479 618 474.977 618 470.014V218Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M632.352 208.852C634.813 208.852 636.807 206.854 636.807 204.389C636.807 201.924 634.813 199.926 632.352 199.926C629.891 199.926 627.896 201.924 627.896 204.389C627.896 206.854 629.891 208.852 632.352 208.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M644.828 208.852C647.289 208.852 649.284 206.854 649.284 204.389C649.284 201.924 647.289 199.926 644.828 199.926C642.367 199.926 640.372 201.924 640.372 204.389C640.372 206.854 642.367 208.852 644.828 208.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M657.303 208.852C659.764 208.852 661.759 206.854 661.759 204.389C661.759 201.924 659.764 199.926 657.303 199.926C654.843 199.926 652.848 201.924 652.848 204.389C652.848 206.854 654.843 208.852 657.303 208.852Z" fill="#DEE7EE"/>
<foreignObject x="645" y="280" width="165" height="162" class="list-item3">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][2]['title']; ?></div>
</foreignObject>
<path fill-rule="evenodd" clip-rule="evenodd" d="M0.985107 223.985C0.985107 219.023 5.00806 215 9.97062 215H207.652C212.614 215 216.637 219.023 216.637 223.986V475.58C216.637 480.542 212.614 484.565 207.652 484.565H9.97061C5.00805 484.565 0.985107 480.542 0.985107 475.58V223.985Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][0]['details'] != '') : ?>
<a href="#chart-content1" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="186" y="220" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1.00024 242H216.652V475.802C216.652 480.765 212.629 484.788 207.667 484.788H9.98574C5.02318 484.788 1.00024 480.765 1.00024 475.802V242Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M14.3519 232.852C16.8126 232.852 18.8075 230.854 18.8075 228.389C18.8075 225.924 16.8126 223.926 14.3519 223.926C11.8911 223.926 9.89624 225.924 9.89624 228.389C9.89624 230.854 11.8911 232.852 14.3519 232.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M26.8281 232.852C29.2888 232.852 31.2837 230.854 31.2837 228.389C31.2837 225.924 29.2888 223.926 26.8281 223.926C24.3673 223.926 22.3724 225.924 22.3724 228.389C22.3724 230.854 24.3673 232.852 26.8281 232.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M39.3033 232.852C41.7641 232.852 43.7589 230.854 43.7589 228.389C43.7589 225.924 41.7641 223.926 39.3033 223.926C36.8425 223.926 34.8477 225.924 34.8477 228.389C34.8477 230.854 36.8425 232.852 39.3033 232.852Z" fill="#DEE7EE"/>

<foreignObject x="30" y="320" width="145" height="72" class="list-item1">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][0]['title']; ?></div>
</foreignObject>

<path fill-rule="evenodd" clip-rule="evenodd" d="M629 849.986C629 845.023 633.023 841 637.986 841H836.014C840.977 841 845 845.023 845 849.986V989.014C845 993.977 840.977 998 836.014 998H637.986C633.023 998 629 993.977 629 989.014V849.986Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][6]['details'] != '') : ?>
<a href="#chart-content7" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="814" y="847" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M629 867H845V989.014C845 993.977 840.977 998 836.014 998H637.986C633.023 998 629 993.977 629 989.014V867Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M642.352 858.852C644.812 858.852 646.807 856.854 646.807 854.389C646.807 851.924 644.812 849.926 642.352 849.926C639.891 849.926 637.896 851.924 637.896 854.389C637.896 856.854 639.891 858.852 642.352 858.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M654.828 858.852C657.289 858.852 659.283 856.854 659.283 854.389C659.283 851.924 657.289 849.926 654.828 849.926C652.367 849.926 650.372 851.924 650.372 854.389C650.372 856.854 652.367 858.852 654.828 858.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M667.303 858.852C669.764 858.852 671.759 856.854 671.759 854.389C671.759 851.924 669.764 849.926 667.303 849.926C664.842 849.926 662.847 851.924 662.847 854.389C662.847 856.854 664.842 858.852 667.303 858.852Z" fill="#DEE7EE"/>
<foreignObject x="674" y="906" width="125" height="47" class="list-item7">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][6]['title']; ?></div>
</foreignObject>

<path fill-rule="evenodd" clip-rule="evenodd" d="M309 279.986C309 275.023 313.023 271 317.986 271H516.014C520.977 271 525 275.023 525 279.986V419.014C525 423.977 520.977 428 516.014 428H317.986C313.023 428 309 423.977 309 419.014V279.986Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][1]['details'] != '') : ?>
<a href="#chart-content2" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="494" y="277" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M309 297H525V419.014C525 423.977 520.977 428 516.014 428H317.986C313.023 428 309 423.977 309 419.014V297Z" fill="#EEF2F6"/>

<path fill-rule="evenodd" clip-rule="evenodd" d="M322.352 288.852C324.812 288.852 326.807 286.854 326.807 284.389C326.807 281.924 324.812 279.926 322.352 279.926C319.891 279.926 317.896 281.924 317.896 284.389C317.896 286.854 319.891 288.852 322.352 288.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M334.828 288.852C337.289 288.852 339.283 286.854 339.283 284.389C339.283 281.924 337.289 279.926 334.828 279.926C332.367 279.926 330.372 281.924 330.372 284.389C330.372 286.854 332.367 288.852 334.828 288.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M347.303 288.852C349.764 288.852 351.759 286.854 351.759 284.389C351.759 281.924 349.764 279.926 347.303 279.926C344.842 279.926 342.847 281.924 342.847 284.389C342.847 286.854 344.842 288.852 347.303 288.852Z" fill="#DEE7EE"/>
<foreignObject x="340" y="350" width="145" height="72" class="list-item2">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][1]['title']; ?></div>
</foreignObject>

<path fill-rule="evenodd" clip-rule="evenodd" d="M160 1041.99C160 1037.02 164.023 1033 168.986 1033H367.015C371.977 1033 376 1037.02 376 1041.99V1162.01C376 1166.98 371.977 1171 367.015 1171H168.986C164.023 1171 160 1166.98 160 1162.01V1041.99Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][8]['details'] != '') : ?>
<a href="#chart-content9" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="343" y="1039" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M160 1058H376V1180.01C376 1184.98 371.977 1189 367.015 1189H168.986C164.023 1189 160 1184.98 160 1180.01V1058Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M173.352 1050.85C175.813 1050.85 177.807 1048.85 177.807 1046.39C177.807 1043.92 175.813 1041.93 173.352 1041.93C170.891 1041.93 168.896 1043.92 168.896 1046.39C168.896 1048.85 170.891 1050.85 173.352 1050.85Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M185.828 1050.85C188.289 1050.85 190.284 1048.85 190.284 1046.39C190.284 1043.92 188.289 1041.93 185.828 1041.93C183.367 1041.93 181.372 1043.92 181.372 1046.39C181.372 1048.85 183.367 1050.85 185.828 1050.85Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M198.303 1050.85C200.764 1050.85 202.759 1048.85 202.759 1046.39C202.759 1043.92 200.764 1041.93 198.303 1041.93C195.843 1041.93 193.848 1043.92 193.848 1046.39C193.848 1048.85 195.843 1050.85 198.303 1050.85Z" fill="#DEE7EE"/>
<foreignObject x="205" y="1073" width="125" height="94" class="list-item9">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][8]['title']; ?></div>
</foreignObject>
<path fill-rule="evenodd" clip-rule="evenodd" d="M306 834.986C306 830.023 310.023 826 314.986 826H513.015C517.977 826 522 830.023 522 834.986V974.014C522 978.977 517.977 983 513.015 983H314.986C310.023 983 306 978.977 306 974.014V834.986Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][5]['details'] != '') : ?>
<a href="#chart-content6" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="494" y="832" />
</a>
<?php endif; ?>
<path fill-rule="evenodd" clip-rule="evenodd" d="M306 852H522V1007.01C522 1011.98 517.977 1016 513.015 1016H314.986C310.023 1016 306 1011.98 306 1007.01V852Z" fill="#EEF2F6"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M319.352 843.852C321.813 843.852 323.807 841.854 323.807 839.389C323.807 836.924 321.813 834.926 319.352 834.926C316.891 834.926 314.896 836.924 314.896 839.389C314.896 841.854 316.891 843.852 319.352 843.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M331.828 843.852C334.289 843.852 336.284 841.854 336.284 839.389C336.284 836.924 334.289 834.926 331.828 834.926C329.367 834.926 327.372 836.924 327.372 839.389C327.372 841.854 329.367 843.852 331.828 843.852Z" fill="#DEE7EE"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M344.303 843.852C346.764 843.852 348.759 841.854 348.759 839.389C348.759 836.924 346.764 834.926 344.303 834.926C341.843 834.926 339.848 836.924 339.848 839.389C339.848 841.854 341.843 843.852 344.303 843.852Z" fill="#DEE7EE"/>
<foreignObject x="350" y="890" width="125" height="97" class="list-item6">
  <div xmlns="http://www.w3.org/1999/xhtml"><?php echo $attributes['project-list'][5]['title']; ?></div>
</foreignObject>
<path d="M536.682 338H609.498" stroke="#1787E0" stroke-width="1.7971" stroke-linecap="square"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M532.189 342.377C534.671 342.377 536.682 340.366 536.682 337.884C536.682 335.403 534.671 333.392 532.189 333.392C529.708 333.392 527.697 335.403 527.697 337.884C527.697 340.366 529.708 342.377 532.189 342.377Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M606.29 342.377V333.392L611.682 337.884L606.29 342.377Z" fill="#1787E0"/>
<path d="M227.986 338H300.801" stroke="#1787E0" stroke-width="1.7971" stroke-linecap="square"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M223.493 342.377C225.974 342.377 227.986 340.366 227.986 337.884C227.986 335.403 225.974 333.392 223.493 333.392C221.012 333.392 219 335.403 219 337.884C219 340.366 221.012 342.377 223.493 342.377Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M297.594 342.377V333.392L302.985 337.884L297.594 342.377Z" fill="#1787E0"/>
<path d="M930 921.608H857.184" stroke="#1787E0" stroke-width="1.7971" stroke-linecap="square"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M934.492 925.986C932.011 925.986 929.999 923.974 929.999 921.493C929.999 919.011 932.011 917 934.492 917C936.973 917 938.985 919.011 938.985 921.493C938.985 923.974 936.973 925.986 934.492 925.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M860.391 925.986V917L855 921.493L860.391 925.986Z" fill="#1787E0"/>
<path d="M610 921.608H537.184" stroke="#1787E0" stroke-width="1.7971" stroke-linecap="square"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M614.492 925.986C612.011 925.986 609.999 923.974 609.999 921.493C609.999 919.011 612.011 917 614.492 917C616.973 917 618.985 919.011 618.985 921.493C618.985 923.974 616.973 925.986 614.492 925.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M540.391 925.986V917L535 921.493L540.391 925.986Z" fill="#1787E0"/>
<path d="M401 1141.5H555.609" stroke="#1787E0" stroke-width="1.7971" stroke-linecap="square"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M396.493 1145.99C398.974 1145.99 400.986 1143.97 400.986 1141.49C400.986 1139.01 398.974 1137 396.493 1137C394.011 1137 392 1139.01 392 1141.49C392 1143.97 394.011 1145.99 396.493 1145.99Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M556 1145.99V1137L561.391 1141.49L556 1145.99Z" fill="#1787E0"/>
<?php if ($attributes['project-list'][2]['details'] != '') : ?>
<a href="#chart-content3" class="chart-pointer">
 <image href="<?php echo get_template_directory_uri(); ?>/static/images/orange-pointer.svg" height="15" width="15" x="805" y="198" />
</a>
<?php endif; ?>
<path d="M1288.5 475.5H1441.52C1453.38 475.5 1463 485.116 1463 496.977V898.08C1463 909.942 1453.38 919.557 1441.52 919.557H1176.37" stroke="#1787E0" stroke-width="2.14765"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1284.49 479.986C1286.97 479.986 1288.99 477.974 1288.99 475.493C1288.99 473.011 1286.97 471 1284.49 471C1282.01 471 1280 473.011 1280 475.493C1280 477.974 1282.01 479.986 1284.49 479.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1179.51 926V913.114L1173.07 919.557L1179.51 926Z" fill="#1787E0"/>
<path d="M285.015 924.409H25.6971C12.0574 924.409 1.00012 935.466 1.00012 949.106L1.00012 1047.89C1.00012 1061.53 12.0573 1072.59 25.6971 1072.59H145.477" stroke="#1787E0" stroke-width="1.8"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M285.493 928.986C283.011 928.986 281 926.974 281 924.493C281 922.011 283.011 920 285.493 920C287.974 920 289.985 922.011 289.985 924.493C289.985 926.974 287.974 928.986 285.493 928.986Z" fill="white" stroke="#1787E0" stroke-width="1.7971"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M141.773 1080V1065.18L149.182 1072.59L141.773 1080Z" fill="#1787E0"/>

<?php if ($attributes['project-list'][0]['details'] != '') : ?>
  <foreignObject x="235" y="250" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content1">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][0]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][1]['details'] != '') : ?>
  <foreignObject x="545" y="250" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content2">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][1]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][2]['details'] != '') : ?>
  <foreignObject x="845" y="220" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content3">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][2]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][3]['details'] != '') : ?>
  <foreignObject x="1045" y="220" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content4">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][3]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][4]['details'] != '') : ?>
  <foreignObject x="545" y="520" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content5">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][4]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][5]['details'] != '') : ?>
  <foreignObject x="545" y="820" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content6">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][5]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][6]['details'] != '') : ?>
  <foreignObject x="860" y="820" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content7">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][6]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][7]['details'] != '') : ?>
  <foreignObject x="960" y="520" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content8">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][7]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][8]['details'] != '') : ?>
  <foreignObject x="390" y="1030" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content9">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][8]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

<?php if ($attributes['project-list'][9]['details'] != '') : ?>
  <foreignObject x="960" y="1030" width="383" height="215" class="object-wapper">
  <div xmlns="http://www.w3.org/1999/xhtml" class="popup-modal" id="chart-content10">
    <button class="close"><span></span></button>
    <div><?php echo $attributes['project-list'][9]['details']; ?></div>
  </div>
  </foreignObject>
<?php endif; ?>

</svg>
</div>
</div>
</section>