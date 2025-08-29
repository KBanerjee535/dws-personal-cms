<div class="list-wraper">
  <div class="container">
    <ul class="list">
      <?php foreach ($attributes['list'] as $inner) : ?>
        <li class="list-item">
          <h4 class="list-item--title"> <?php echo $inner['list-title']; ?></h4>
          <p class="list-item--details"> <?php echo $inner['list-details']; ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>