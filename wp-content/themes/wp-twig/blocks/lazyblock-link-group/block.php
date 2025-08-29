<?php
// Link Group Section
?>

<section class="container">
    <div class="w-auto text-center">
      <?php foreach ($attributes['link-item'] as $inner) :?>
        <?php
          $link = '#';
          if (isset($inner['link'])) {
            $link = $inner['link'];
          }
        ?>
        <a href="<?php echo $link; ?>" class="btn btn-primary">
            <?php echo $inner['text']; ?>
        </a>
      <?php endforeach; ?>
    </div>
</section>