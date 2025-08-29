<?php if($attributes['choose-template'] == 'list-with-left-poster') { ?>
<div class="agencies-work template1">
<?php } elseif($attributes['choose-template'] == 'list-with-right-poster') { ?>
  <div class="agencies-work template2">
<?php } ?>
  <section class="container">
    <div class="agencies-work__poster">
      <?php if (isset($attributes['work-list-poster']['url'])) : ?>
        <?php wp_twig_image($attributes['work-list-poster']['id'], 395, 293); ?>
      <?php endif; ?>
    </div>
    <ul class="work-list__wraper">
      <?php foreach ($attributes['work-list'] as $inner) : ?>
        <li class="work-list-item">
          <div class="work-list-item__wraper">
            <h4 class="work-list--title"><?php echo $inner['list-title']; ?></h4>
            <p class="work-list--detail"><?php echo $inner['list-content']; ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

  </section>
</div>