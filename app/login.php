<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理者ログイン</title>
</head>
<body>
    <h1>管理者ログイン</h1>

    <form action="login_check.php" method="POST">
        <label for="login_id">ID</label>
        <input type="text" id="login_id" name="login_id" required>

        <label for="password">パスワード</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">ログイン</button>
    </form>
</body>
</html>
