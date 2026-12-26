<?php
// DBに接続
// サーバーごとの接続情報はGitに含めないファイルから読み込む。
// ローカルではプロジェクト内、公開サーバーではwwwの外から設定を読む。
$config_path = __DIR__ . '/../private/db.local.php';
if (!is_file($config_path)) {
    $config_path = __DIR__ . '/../../private/BookMacCoffeeFukuoka_v2/db.local.php';
}
require $config_path;

try {
    $pdo = new PDO($dbn, $user, $pwd);
} catch (PDOException $e) {
    exit('DB接続エラー');
}

// カフェ情報を取得
$sql = 'SELECT * FROM shops';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$shops = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>本とMacとコーヒー</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,300,0,0">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1>本とMacとコーヒーと私</h1>
    </header>

    <main>
        <section>
            <h2>カフェを探す</h2>

            <div class="filter_field">
                <label for="area">地域</label>
                <select id="area">
                    <option value="">すべて</option>
                </select>
            </div>

            <div class="filter_field">
                <label for="wifi">Wi-Fi</label>
                <select id="wifi">
                    <option value="">指定なし</option>
                    <option value="true">あり</option>
                    <option value="false">なし</option>
                </select>
            </div>

            <div class="filter_field">
                <label for="power">電源</label>
                <select id="power">
                    <option value="">指定なし</option>
                    <option value="true">あり</option>
                    <option value="false">なし</option>
                </select>
            </div>

            <button type="button" id="clear_filters">条件をクリア</button>
        </section>

        <section>
            <div id="shop_list">
                <?php foreach ($shops as $shop): ?>
                    <article>
                        <h3><?= htmlspecialchars($shop['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p>地域：<?= htmlspecialchars($shop['area'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p>Wi-Fi：<?= $shop['has_wifi'] === null ? '未確認' : ((int)$shop['has_wifi'] === 1 ? 'あり' : 'なし') ?></p>
                        <p>電源：<?= $shop['has_power'] === null ? '未確認' : ((int)$shop['has_power'] === 1 ? 'あり' : 'なし') ?></p>
                        
                        <!-- DBに保存したGoogle MapsのURLを使って、カードの枠とリンクを作成 -->
                        <?php if (!empty($shop['google_maps_url']) && filter_var($shop['google_maps_url'], FILTER_VALIDATE_URL) && strtolower(parse_url($shop['google_maps_url'], PHP_URL_SCHEME) ?? '') === 'https'): ?>
                            <a class="maps_card" href="<?= htmlspecialchars($shop['google_maps_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                                <span class="maps_card_text">
                                    <strong><?= htmlspecialchars($shop['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <span><?= htmlspecialchars($shop['area'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span>Google Mapsで見る ↗</span>
                                </span>
                                <span class="maps_card_image"><span class="material-symbols-rounded" aria-hidden="true">location_on</span></span>
                            </a>
                        
                            <?php endif; ?>
                        <?php if ($shop['comment'] !== null && $shop['comment'] !== ''): ?>
                            <p>コメント：<?= htmlspecialchars($shop['comment'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <script src="js/maps.js"></script>
</body>

</html>
