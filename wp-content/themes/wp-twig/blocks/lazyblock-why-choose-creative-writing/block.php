<div class="why-choose-creative-writing">
  <div class="container-fluid">

    <div class="why-choose-creative-writing__header">
      <h2 class="why-choose-creative-writing--title"> <?php echo $attributes['title']; ?> </h2>
      <span class="why-choose-creative-writing--subtitle"> <?php echo $attributes['sub-title']; ?> </span>
    </div>

    <ul class="why-choose-creative-writing__list">
      <?php foreach ($attributes['why-choose-list'] as $inner) : ?>
        <li class="why-choose-creative-writing__list-item">
          <div class="why-choose-creative-writing__list-item-wraper">
            <span class="icon">
              <?php if (isset($inner['icon']['url'])) : ?>
                <?php wp_twig_image($inner['icon']['id'], 66, 66); ?>
              <?php endif; ?>
            </span>
            <p><?php echo $inner['details']; ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="why-choose-creative-writing__footer">
      <a href="<?php echo $attributes['btn-link']; ?>" class="btn-blue">
        <?php echo $attributes['btn-order-now']; ?>
      </a>
    </div>


  </div>
</div>