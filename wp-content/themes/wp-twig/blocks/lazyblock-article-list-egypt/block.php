<?php
// Article List Egypt Section
?>
<section class="article">

  <div class="container">
    <?php foreach ($attributes['article-list'] as $inner) : ?>
      <div class="article__list_egypt article__list_egypt--rightimage__leftcontent">
        <div class="row">
          <div class="col-lg-5">
            <div class="article__list_egypt--image">
              <?php if (isset($inner['article-list-image']['url'])) : ?>
                <?php wp_twig_image($inner['article-list-image']['id'], 100, 100); ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="article__list_egypt--content">
              <div class="article__list_egypt--content-inner">
                <h2><?php echo $inner['article-list-title']; ?></h2>
                <p><?php echo $inner['article-list-details']; ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</section>