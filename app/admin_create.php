<?php
// --------------------セッションを開始して、ログイン状態を確認する
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // ログインしていなければ、ログイン画面へ移動する
    header('Location: login.php');
    exit();
}


// admin_input.php から送信されたカフェ情報を受け取り、
// MySQL に登録する処理を次に実装する。

//-------------------- 1. 必須入力のチェック：必須項目の店名と地域が送信され、空でないことを確認する。
// 必須項目への入力の有無を確認する
if (
    // 店名がない（!isset）または空（===''）
    !isset($_POST['shop_name']) || $_POST['shop_name'] === '' ||

    // 地域がない、または空
    !isset($_POST['shop_area']) || $_POST['shop_area'] === ''
) {
    exit('ParamError');
}


//-------------------- 2. データの受け取り：$_POST から値を取り出し、変数に入れる。
$shop_name = $_POST['shop_name'];
$shop_area = $_POST['shop_area'];
$shop_wifi = $_POST['shop_wifi'];
$shop_power = $_POST['shop_power'];
$shop_maps = $_POST['shop_maps'];
$shop_comment = $_POST['shop_comment'];




//-------------------- 3. DB接続：PDOを使って bookmaccoffee_db に接続する。
// DB接続に必要な情報
// ローカルではプロジェクト内、公開サーバーではwwwの外から設定を読む。
$config_path = __DIR__ . '/../private/db.local.php';
if (!is_file($config_path)) {
    $config_path = __DIR__ . '/../../private/BookMacCoffeeFukuoka_v2/db.local.php';
}
require $config_path;

// DB接続
// new PDO(...) は、「データベースへの接続を作って」という指示
// $dbn, $user, $pwdは、接続先、ユーザー、パスワード（接続に必要な情報）
try {
    $pdo = new PDO($dbn, $user, $pwd);

    //接続に失敗した時の処理
} catch (PDOException $e) {
    echo json_encode(["db error" => "{$e->getMessage()}"]);
    exit();
}


// Wi-Fiと電源の有無を変換
// name="shop_wifi" の選択された input の value が 'true' の場合、PHPの変数 $shop_wifi に 1 を代入する
if ($shop_wifi === 'true') {
    $shop_wifi = 1;
} elseif ($shop_wifi === 'false') {
    $shop_wifi = 0;
} else {
    $shop_wifi = null;
}

if ($shop_power === 'true') {
    $shop_power = 1;
} elseif ($shop_power === 'false') {
    $shop_power = 0;
} else {
    $shop_power = null;
}




//-------------------- 4 SQLの作成・実行：INSERT 文を準備し、受け取った値をバインドして登録する。
$sql = 'INSERT INTO shops (name, area, has_wifi, has_power, google_maps_url, comment, created_at, updated_at)
        VALUES (:name, :area, :has_wifi, :has_power, :google_maps_url, :comment, NOW(), NOW())';
$stmt = $pdo->prepare($sql);


// バインド変数を設定 SQLの目印と、PHPの変数に入っている値を結び付ける
$stmt->bindValue(':name', $shop_name, PDO::PARAM_STR);
$stmt->bindValue(':area', $shop_area, PDO::PARAM_STR);
$stmt->bindValue(':has_wifi', $shop_wifi, $shop_wifi === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
$stmt->bindValue(':has_power', $shop_power, $shop_power === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
$stmt->bindValue(':google_maps_url', $shop_maps, PDO::PARAM_STR);
$stmt->bindValue(':comment', $shop_comment, PDO::PARAM_STR);


// SQL実行（実行に失敗すると sql error ... が出力される）
// $stmt->execute() でSQLを実行して、その結果を $status に入れる。実行中にエラーが起きたら catch に移って、エラーを表示して処理を止める
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}


//-------------------- 5 画面の移動：登録後、フォームなどの画面に移動する。
// 登録フォームに戻る
header('Location: admin_input.php');
exit();
