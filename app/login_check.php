<?php

// IDまたはパスワードが送られていない、または空の場合は処理を止める
if (
    !isset($_POST['login_id']) || $_POST['login_id'] === '' ||
    !isset($_POST['password']) || $_POST['password'] === ''
) {
    exit('IDとパスワードを入力してください。');
}

// ------------------フォームから送られた値を変数に代入する
$login_id = $_POST['login_id'];
$password = $_POST['password'];

// ------------------ 管理者情報を読み込む
// まずローカルの設定ファイルを探す
$auth_path = __DIR__ . '/../private/auth.local.php';

// ローカルになければ、サーバー上の設定ファイルを探す
if (!file_exists($auth_path)) {
    $auth_path = __DIR__ . '/../../private/BookMacCoffeeFukuoka_v2/auth.local.php';
}

// 見つけた設定ファイルを読み込む
require $auth_path;


// ------------------ 入力値と管理者情報を照合する
if (
    // 入力されたIDと登録した管理者IDが"同じ"か確認
    $login_id === $admin_id &&
    //入力されたパスワード $password が、登録済みのハッシュ $admin_password_hash と一致するか確認
    password_verify($password, $admin_password_hash)
) {
    // セッションを開始
    session_start();
    // セッションの識別番号を新しくする(古いセッションを削除)
    session_regenerate_id(true);
    //「ログイン済み」という情報をセッションに記録する。
    $_SESSION['logged_in'] = true;
    // ブラウザに管理画面へ移動するよう伝える。
    header('Location: admin_input.php');
    // 処理を終了する
    exit();
} else {
    echo 'IDまたはパスワードが違います。';
}
