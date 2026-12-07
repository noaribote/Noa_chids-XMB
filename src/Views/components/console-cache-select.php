<?php
declare(strict_types=1);
?>
<select id="options" data-cache-default="<?= $cacheData['filter_default'] ?>">
<?php foreach ($cacheData['options'] as $option): ?>
          <option<?= $option['attributes'] !== '' ? ' ' . $option['attributes'] : '' ?>><?= $option['label'] ?></option>
<?php endforeach; ?>
        </select>
