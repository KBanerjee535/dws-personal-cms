<div class="content-writing-ethopia">
  <section class="container">
    <?php if($attributes['choose-template']=='content-writing-2') { ?>
      <h2 class="section-title"><?php echo $attributes['title']; ?></h2>
    <?php } ?>
    <div class="row">
      <div class="col-12 col-lg-6 content-area__left">
        <?php if($attributes['choose-template']=='content-writing-1') { ?>
          <h2 class="section-title"><?php echo $attributes['title']; ?></h2>
        <?php } ?>
        
        <div class="quote-tagline">
          <?php echo $attributes['quotes']; ?>
        </div>
        <?php wp_twig_image($attributes['image']['id'], 506, 260); ?>
      </div>
      <div class="col-12 col-lg-6 content-area__right">
        <div class="details"><?php echo $attributes['details']; ?></div>
      </div>
    </div>
  </section>
</div>