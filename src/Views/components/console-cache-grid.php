<?php
declare(strict_types=1);
?>
<div class="FlexCenter">
<div class="FlexCenterGRID" data-cache-image-selector="<?= $cacheData['image_selector'] ?>">
<?php foreach ($cacheData['games'] as $game): ?>
<div style="<?= $cacheData['tile_style'] ?>" class="<?= $cacheData['tile_class'] ?>" id="<?= $game['id'] ?>">
<a href="<?= $game['href'] ?>">
<img <?= $game['image_attributes'] ?>>
</a>
</div>
<?php endforeach; ?>
</div>
</div>
