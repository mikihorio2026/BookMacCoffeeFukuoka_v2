<?php

// セッションを開始して、現在のログイン状態を読み込む
session_start();

// セッションに保存した情報を空にする
$_SESSION = [];

// セッションを終了する
session_destroy();

// ログイン画面に移動する
header('Location: login.php');
exit();