<section class="article">

  <div class="container">
    <div class="article__header">
      <h2 class="title"> <?php echo $attributes['article-header-title']; ?></h2>
      <p> <?php echo $attributes['article-header-details']; ?></p>
    </div>
  </div>

  <div class="container">
    <?php foreach ($attributes['article-list'] as $inner) : ?>
      <div class="article__list article__list--rightimage__leftcontent">
        <div class="row">
          <div class="col-lg-5">
            <div class="article__list--image">
              <?php if (isset($inner['article-list-image']['url'])) : ?>
                <?php wp_twig_image($inner['article-list-image']['id'], 100, 100); ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="article__list--content">
              <div class="article__list--content-inner">
                <div class="article__list--content-inner__count blue"><?php echo $inner['article-list-number']; ?></div>
                <h4><?php echo $inner['article-list-title']; ?></h4>
                <p><?php echo $inner['article-list-details']; ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="container">
    <div class="article__button">
      <a class="btn btn-blue-primary" href="<?php echo $attributes['button-link']; ?>">
        <?php echo $attributes['button']; ?>
      </a>
    </div>
  </div>

</section>