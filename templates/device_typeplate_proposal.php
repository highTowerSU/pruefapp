<div class="alert alert-success py-2 mb-0">
  <strong><i class="fa-solid fa-wand-magic-sparkles me-1" aria-hidden="true"></i>Letzter Typenschildvorschlag</strong>
  <ul class="mb-2 mt-1">
    <?php foreach (['manufacturer' => 'Hersteller', 'device_model' => 'Modell', 'name' => 'Bezeichnung', 'serial_number' => 'Seriennummer', 'inventory_number' => 'Inventarnummer'] as $key => $label): ?>
      <?php $value = trim((string) ($draft['proposal'][$key] ?? '')); ?>
      <?php if ($value !== ''): ?>
        <li><strong><?= htmlspecialchars($label) ?></strong> <?= htmlspecialchars($value) ?></li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ul>
  <button type="button" class="btn btn-sm btn-primary"
          data-restore-typeplate-proposal="<?= htmlspecialchars(json_encode($draft, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE), ENT_QUOTES) ?>">
    <i class="fa-solid fa-arrow-down me-1" aria-hidden="true"></i>Vorschlag übernehmen
  </button>
</div>
