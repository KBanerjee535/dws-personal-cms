<div class="content-development-procedure">
  <div class="container">
    <div class="content-development-procedure__list row">
      <?php foreach ($attributes['content-development-procedure-list-item'] as $inner) : ?>
        <div class="col-md-6">
          <div class="content-development-procedure__list-item ">
            <h4 class="content-development-procedure__list--title">
              <?php echo $inner['content-development-procedure-list-title']; ?>
            </h4>
            <div class="content-development-procedure__list--details">
              <?php echo $inner['content-development-procedure-list-details']; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>