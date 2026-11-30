<?php
use Robo\Domain\PageTextCatalog;

$locale = ($locale ?? '') === 'en' ? 'en' : 'cs';
$year = (string) ($year ?? '');
$defaults = [];
foreach (PageTextCatalog::entries() as $entry) {
    if ($entry['page_key'] === 'public') {
        $defaults[$entry['text_key']] = $entry['text_'.$locale];
    }
}
$labels = array_replace($defaults, $labels ?? []);
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$publicDisplay = $publicDisplay ?? ['mode' => 'list', 'seconds' => 4];
?>
<!doctype html>
<html lang="<?= $locale ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $escape(str_replace('{year}', $year, $labels['title'])) ?></title>
  <link rel="icon" type="image/svg+xml" href="/robo/assets/favicon.svg?v=0.5.3">
  <link rel="stylesheet" href="/robo/assets/app-v063.css?v=0.6.3">
</head>
<body class="display-page" data-endpoint="/robo/api/standings" data-refresh-ms="10000"
  <?php if (!empty($publicDisplayEnabled)): ?>data-public-pagination<?php endif; ?>
  data-display-mode="<?= $escape($publicDisplay['mode']) ?>" data-display-seconds="<?= (int) $publicDisplay['seconds'] ?>">
  <header class="public-header">
    <span class="current-clock"><strong data-current-date>--.--.----</strong><strong data-current-time>--:--:--</strong></span>
    <a class="brand" href="/robo/public">ROBO <?= $escape($year) ?> <?= strtoupper($locale) ?></a>
    <a class="button button-small button-neutral" href="/robo/login"><?= $escape($labels['login']) ?></a>
    <div class="public-page-status" data-public-status hidden>
      <strong data-public-page data-template="<?= $escape($labels['page_number']) ?>"></strong>
      <span data-public-countdown data-template="<?= $escape($labels['page_countdown']) ?>"></span>
    </div>
  </header>
  <main>
    <div class="data-table-wrap">
      <table class="data-table">
        <thead><tr>
          <?php foreach (['rank', 'team', 'school', 'contestants', 'best_time'] as $key): ?>
          <th scope="col"><?= $escape($labels[$key]) ?></th>
          <?php endforeach; ?>
        </tr></thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
          <tr>
            <td class="display-rank"><?= (int) ($row['rank'] ?? 0) ?: '—' ?></td>
            <td><?= (int) $row['number'] ?></td>
            <td><?= $escape((string) ($row['school'] ?? '')) ?></td>
            <td><?= $escape((string) ($row['members'] ?? '')) ?></td>
            <td><?= !empty($row['total_time']) ? (int) $row['total_time'].' ms' : '—' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
  <script src="/robo/assets/app-v063.js?v=0.6.3" defer></script>
</body>
</html>
