<?php
/**
 * Content section v1
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>

<section class="content-section-v1 row">
<?php foreach( $attributes['column'] as $column ): ?>
  <div class="col-md-3">
    <?php echo $column['icon']; ?>
  </div>
<?php endforeach; ?>
</section>
