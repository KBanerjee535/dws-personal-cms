<div class="meet-our-team">
  <div class="container">

    <div class="meet-our-team__header">
      <h2 class="meet-our-team--title"><?php echo $attributes['meet-our-team-title']; ?></h2>
    </div>

    <!-- Directors -->
    <div class="directors-row about-directors-row">
      <h3 class="directors-row--title section-title"><?php echo $attributes['directors-row-title']; ?></h3>
      <ul class="directors__list">
        <?php foreach ($attributes['directors-row'] as $inner) : ?>
          <li class="directors__list-item">
            <?php if (isset($inner['directors-item']['url'])) : ?>
              <div style="background-image: url(<?php echo $inner['directors-item']['url'] ?>);">
                <?php wp_twig_image($inner['directors-item']['id'], false); ?>
              </div>
            <?php endif; ?>

            <div class="overlay">
              <?php if (isset($inner['name'])) : ?>
                <h4 class="name"><?php echo $inner['name']; ?></h4>
              <?php endif; ?>
              <?php if (isset($inner['position'])) : ?>
                <span class="position"><?php echo $inner['position']; ?></span>
              <?php endif; ?>
              <?php if (isset($inner['bio'])) : ?>
                <div class="bio"><?php echo $inner['bio']; ?></div>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Management -->
    <div class="management-row about-management-row">
      <div class="officeco-ordinator__wraper aboutco-ordinator__wraper">
        <h3 class="officeco-ordinator--title section-title"><?php echo $attributes['office-co-ordinator-title']; ?></h3>
        <ul class="officeco-ordinator">
          <?php foreach ($attributes['office-co-ordinator-row'] as $inner) : ?>
            <li class="officeco-ordinator--item">
              <?php if (isset($inner['office-co-ordinator-item']['url'])) : ?>
                <div style="background-image: url(<?php echo $inner['office-co-ordinator-item']['url'] ?>);">
                  <?php wp_twig_image($inner['office-co-ordinator-item']['id'], false); ?>
                </div>
              <?php endif; ?>

               <div class="overlay2">
                <?php if (isset($inner['name'])) : ?>
                  <h4 class="name"><?php echo $inner['name']; ?></h4>
                <?php endif; ?>
                <?php if (isset($inner['position'])) : ?>
                  <span class="position"><?php echo $inner['position']; ?></span>
                <?php endif; ?>
                <?php if (isset($inner['bio'])) : ?>
                  <div class="bio"><?php echo $inner['bio']; ?></div>
                <?php endif; ?>
            </div>
            

            </li>
          <?php endforeach; ?>
          <li class="hr__wraper abouthr__wraper">
            <div>
              <h3 class="hr--title section-title"><?php echo $attributes['senior-analyst-row-title']; ?></h3>
              <ul class="hr">
                <?php foreach ($attributes['senior-analyst'] as $inner) : ?>
                  <li class="hr--item">
                  <?php if (isset($inner['senior-analyst-item']['url'])) : ?>
                      <div style="background-image: url(<?php echo $inner['senior-analyst-item']['url'] ?>);">
                      <?php wp_twig_image($inner['senior-analyst-item']['id'], false); ?>
                      </div>
                    <?php endif; ?>

                    <div class="overlay2">
                      <?php if (isset($inner['name'])) : ?>
                        <h4 class="name"><?php echo $inner['name']; ?></h4>
                      <?php endif; ?>
                      <?php if (isset($inner['position'])) : ?>
                        <span class="position"><?php echo $inner['position']; ?></span>
                      <?php endif; ?>
                      <?php if (isset($inner['bio'])) : ?>
                        <div class="bio"><?php echo $inner['bio']; ?></div>
                      <?php endif; ?>
                    
                  </div>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </li>
        </ul>
      </div>
      
    </div>



    <!-- Team Leads -->
    <div class="team-leads-row">
      <h3 class="team-leads--title section-title"><?php echo $attributes['team-leads-row-title']; ?></h3>
      <ul class="team-leads__list">
        <?php foreach ($attributes['team-leads-row'] as $inner) : ?>
          <li class="team-leads__list-item">
            <?php if (isset($inner['team-leads-item']['url'])) : ?>
              <div style="background-image: url(<?php echo $inner['team-leads-item']['url'] ?>);">
                <?php wp_twig_image($inner['team-leads-item']['id'], false); ?>
              </div>
            <?php endif; ?>

            <div class="overlay overlay2">
              <?php if (isset($inner['name'])) : ?>
                <h4 class="name"><?php echo $inner['name']; ?></h4>
              <?php endif; ?>
              <?php if (isset($inner['position'])) : ?>
                <span class="position"><?php echo $inner['position']; ?></span>
              <?php endif; ?>
              <?php if (isset($inner['bio'])) : ?>
                <div class="bio"><?php echo $inner['bio']; ?></div>
              <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Senior Content Writer -->
    <div class="senior-content-writer-row about-content-writer--row">
      <h3 class="senior-content-writer-row--title section-title"><?php echo $attributes['senior-content-writer-row-title']; ?></h3>
      <ul class="senior-content-writer__list">
        <?php foreach ($attributes['senior-content-writer-row'] as $inner) : ?>
          <li class="senior-content-writer__list-item">
            <?php if (isset($inner['senior-content-writer-item']['url'])) : ?>
              <div style="background-image: url(<?php echo $inner['senior-content-writer-item']['url'] ?>);">
                <?php wp_twig_image($inner['senior-content-writer-item']['id'], false); ?>
              </div>
            <?php endif; ?>

            <div class="overlay overlay2">
              <?php if (isset($inner['name'])) : ?>
                <h4 class="name"><?php echo $inner['name']; ?></h4>
              <?php endif; ?>
              <?php if (isset($inner['position'])) : ?>
                <span class="position"><?php echo $inner['position']; ?></span>
              <?php endif; ?>
              <?php if (isset($inner['bio'])) : ?>
                <div class="bio"><?php echo $inner['bio']; ?></div>
              <?php endif; ?>
          </li>

         
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Associate Content Writer -->
    <div class="associate-content-writer-row about-associate-writer-row">
      <h3 class="associate-content-writer--title section-title"><?php echo $attributes['associate-content-writer-row-title']; ?></h3>
      <ul class="associate-content-writer__list">
        <?php foreach ($attributes['associate-content-writer-row'] as $inner) : ?>
          <li class="associate-content-writer__list-item">
            <?php if (isset($inner['associate-content-writer-item']['url'])) : ?>
              <div style="background-image: url(<?php echo $inner['associate-content-writer-item']['url'] ?>);">
                <?php wp_twig_image($inner['associate-content-writer-item']['id'], false); ?>
              </div>
            <?php endif; ?>
            <div class="overlay overlay2">
              <?php if (isset($inner['name'])) : ?>
                <h4 class="name"><?php echo $inner['name']; ?></h4>
              <?php endif; ?>
              <?php if (isset($inner['position'])) : ?>
                <span class="position"><?php echo $inner['position']; ?></span>
              <?php endif; ?>
              <?php if (isset($inner['bio'])) : ?>
                <div class="bio"><?php echo $inner['bio']; ?></div>
              <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- General Emp -->
    <div class="general-row general-item-row">
      <h3 class="general__list--title section-title"><?php echo $attributes['general-emp-row-title']; ?></h3>
      <ul class="general__list">
        <?php foreach ($attributes['general-emp-row'] as $inner) : ?>
          <li class="general__list-item">
            <?php if (isset($inner['general-emp-item']['url'])) : ?>
              <div style="background-image: url(<?php echo $inner['general-emp-item']['url'] ?>);">
                <?php wp_twig_image($inner['general-emp-item']['id'], false); ?>
              </div>
            <?php endif; ?>

            <div class="overlay overlay2">
              <h4 class="name">
                <?php if (isset($inner['name'])) : ?>
                  <?php echo $inner['name']; ?>
                <?php endif; ?>
              </h4>
              <span class="position">
                <?php if (isset($inner['position'])) : ?>
                  <?php echo $inner['position']; ?>
                <?php endif; ?>
              </span>
              <div class="bio">
                <?php if (isset($inner['bio'])) : ?>
                  <?php echo $inner['bio']; ?>
                <?php endif; ?>
              </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>