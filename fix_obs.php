<?php
\ = [
  'app/Observers/ProductVariantObserver.php',
  'app/Observers/VariantBarcodeObserver.php',
  'app/Observers/CategoryObserver.php',
  'app/Observers/SettingObserver.php',
  'app/Observers/FeatureFlagObserver.php',
  'app/Observers/CustomerObserver.php',
];
foreach (\ as \) {
  if (!file_exists(\)) continue;
  \ = file(\);
  \ = -1;
  for (\ = 0; \ < count(\); \++) {
    if (preg_match('/^\s*use\s+/', \[\])) { \ = \; break; }
  }
  if (\ < 0) continue;
  \ = "<?php\n\nnamespace App\\Observers;\n\n" . implode('', array_slice(\, \));
  file_put_contents(\, \);
}
echo "done";
