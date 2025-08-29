
<section class="list-styling-block">
  <div class="container">
    <div class="row">
      <div class="col-xl-6 col-lg-6 col-md-6">
        <div class="list-styling-left-content">
        <ul class="list-styling-ul clearfix">
            <?php foreach( $attributes['list-styling-unorderd'] as $inner ): ?>
              <li><?php echo $inner['list-styling-description']; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
