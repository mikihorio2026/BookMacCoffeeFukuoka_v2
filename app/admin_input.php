<?php
// セッションを開始して、ログイン状態を確認する
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // ログインしていなければ、ログイン画面へ移動する
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理画面｜本とMacとコーヒー</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>
    <header>
        <h1>カフェ管理画面</h1>
    </header>

    <main>
        <section>
            <h2>登録済みのカフェ</h2>
            <div id="admin_shop_list"></div>
        </section>

        <section>
            <h2>カフェ情報の登録・編集</h2>


            <form id="shop_form" action="admin_create.php" method="POST">
                <label for="shop_name">店名</label>
                <input type="text" id="shop_name" name="shop_name" required>

                <label for="shop_area">地域名</label>
                <input type="text" id="shop_area" list="area_options" name="shop_area" required>
                <datalist id="area_options"></datalist>

                <span class="field_label" id="wifi_label">Wi-Fi</span>
                <div class="radio_group" role="radiogroup" aria-labelledby="wifi_label">
                    <label><input type="radio" name="shop_wifi" value="" checked>未確認</label>
                    <label><input type="radio" name="shop_wifi" value="true">あり</label>
                    <label><input type="radio" name="shop_wifi" value="false">なし</label>
                </div>

                <span class="field_label" id="power_label">電源</span>
                <div class="radio_group" role="radiogroup" aria-labelledby="power_label">
                    <label><input type="radio" name="shop_power" value="" checked>未確認</label>
                    <label><input type="radio" name="shop_power" value="true">あり</label>
                    <label><input type="radio" name="shop_power" value="false">なし</label>
                </div>

                <fieldset>
                    <legend>営業時間</legend>

                    <div>
                        <label for="monday_status">月曜日</label>
                        <select id="monday_status">
                            <option value="unknown">未確認</option>
                            <option value="open">営業</option>
                            <option value="closed">定休日</option>
                        </select>

                        <label for="monday_open">開店</label>
                        <input type="time" id="monday_open" name="monday_open">

                        <label for="monday_close">閉店</label>
                        <input type="time" id="monday_close">
                    </div>

                    <div>
                        <label for="tuesday_status">火曜日</label>
                        <select id="tuesday_status">
                            <option value="unknown">未確認</option>
                            <option value="open">営業</option>
                            <option value="closed">定休日</option>
                        </select>
                        <label for="tuesday_open">開店</label>
                        <input type="time" id="tuesday_open" name="tuesday_open">
                        <label for="tuesday_close">閉店</label>
                        <input type="time" id="tuesday_close">
                    </div>

                    <div>
                        <label for="wednesday_status">水曜日</label>
                        <select id="wednesday_status">
                            <option value="unknown">未確認</option>
                            <option value="open">営業</option>
                            <option value="closed">定休日</option>
                        </select>
                        <label for="wednesday_open">開店</label>
                        <input type="time" id="wednesday_open">
                        <label for="wednesday_close">閉店</label>
                        <input type="time" id="wednesday_close" name="wednesday_close">
                    </div>

                    <div>
                        <label for="thursday_status">木曜日</label>
                        <select id="thursday_status">
                            <option value="unknown">未確認</option>
                            <option value="open">営業</option>
                            <option value="closed">定休日</option>
                        </select>
                        <label for="thursday_open">開店</label>
                        <input type="time" id="thursday_open" name="thursday_open">
                        <label for="thursday_close">閉店</label>
                        <input type="time" id="thursday_close">
                    </div>

                    <div>
                        <label for="friday_status">金曜日</label>
                        <select id="friday_status">
                            <option value="unknown">未確認</option>
                            <option value="open">営業</option>
                            <option value="closed">定休日</option>
                        </select>
                        <label for="friday_open">開店</label>
                        <input type="time" id="friday_open" name="friday_open">
                        <label for="friday_close">閉店</label>
                        <input type="time" id="friday_close">
                    </div>

                    <div>
                        <label for="saturday_status">土曜日</label>
                        <select id="saturday_status">
                            <option value="unknown">未確認</option>
                            <option value="open">営業</option>
                            <option value="closed">定休日</option>
                        </select>
                        <label for="saturday_open">開店</label>
                        <input type="time" id="saturday_open" name="saturday_open">
                        <label for="saturday_close">閉店</label>
                        <input type="time" id="saturday_close">
                    </div>

                    <div>
                        <label for="sunday_status">日曜日</label>
                        <select id="sunday_status">
                            <option value="unknown">未確認</option>
                            <option value="open">営業</option>
                            <option value="closed">定休日</option>
                        </select>
                        <label for="sunday_open">開店</label>
                        <input type="time" id="sunday_open">
                        <label for="sunday_close">閉店</label>
                        <input type="time" id="sunday_close">
                    </div>
                </fieldset>


                <label for="shop_maps">Google Maps URL</label>
                <input type="url" id="shop_maps" name="shop_maps">

                <label for="shop_comment">コメント</label>
                <textarea id="shop_comment" name="shop_comment"></textarea>

                <button type="submit">保存する</button>
            </form>
        </section>
        <section>
            <form action="logout.php" method="POST">
                <button type="submit">ログアウト</button>
            </form>
        </section>
    </main>
</body>

</html>