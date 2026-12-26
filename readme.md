# 制作アプリのタイトル
本とMacとCoffee_福岡

## 制作アプリの説明（40文字程度）
前回Firebaseで作成した分のphp版
ユーザーから見えるのはカフェ一覧
管理者は私で管理画面から情報をDBに追加していく

## 工夫した点、こだわった点
絞り込みなど
目的にあったカフェを見つけやすくした

## 次回トライしたこと（または機能）
管理画面の入力補助
AI使いたい

## 備考（感想、シェアしたいこと等なんでも）

## 実装の詳細
### 1. 全体の見通し
- XAMPP の `htdocs` 配下で PHP を実行
- フォームから `POST` で送信
- `$_POST` で受け取り、必須入力を確認
- PDO で MySQL に接続
- `prepare()` と `bindValue()` で SQL を実行
- `INSERT` でカフェを登録
- `SELECT` と `fetchAll()` でカフェ一覧を表示
- PHP と HTML を組み合わせて表示
- 出力時は `htmlspecialchars()` で XSS 対策


### 2. ファイル構成

アプリ本体は `app/`、接続・認証のローカル設定は `private/` に置く。公開時は `app/` の中身を `www/BookMacCoffeeFukuoka_v2/` に、さくら用の設定を `www` の外の `private/BookMacCoffeeFukuoka_v2/` に配置する。

#### さくらのサーバー上の配置

```text
さくらのサーバー
├── www/                         ← ブラウザからアクセスできる場所
│   └── アプリのフォルダ/
│       ├── index.php
│       ├── login.php
│       └── admin_input.php など
│
└── private/                     ← wwwの外：ブラウザから直接アクセスできない場所
    └── アプリ用フォルダ/
        ├── auth.local.php       ← ログイン照合用の情報
        └── db.local.php         ← データベース接続情報
```

ローカルの一覧画面：`http://localhost/BookMacCoffeeFukuoka_v2/app/index.php`

- index.php：利用者がカフェを探して見る画面
- admin_input.php：管理者がカフェ情報を入力する画面
- admin_create.php：管理者が送った情報を登録する処理
- login.php：管理者のログインフォーム
- login_check.php：ログイン情報の受信・確認処理
- logout.php：ログイン状態を解除する処理

### 3. DBの作成方法

1つのアプリケーションに対して、1つのデータベースを作成する。

1. [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/) にアクセスする
2. 「`Databases`」タブをクリックする
3. 「`Database name`」に `bookmaccoffee_db` を入力する
4. 照合順序で `utf8mb4_bin` を選択し、「作成」をクリックする

画面左側に `bookmaccoffee_db` が表示されれば、データベースの作成は完了。

### 4. 実装計画
```text
admin_input.php
  ↓ POST
admin_create.php
  ↓ INSERT
MySQL の shops テーブル
  ↓ SELECT
index.php
```
#### 4-1 実装準備
1. 動作環境を確認する
   - XAMPP で Apache と MySQL を起動
   - http://localhost/BookMacCoffeeFukuoka/admin_input.php を開けるか確認
   - http://localhost/phpmyadmin を開けるか確認
2. DB設計を決める
最初に、カフェ情報として保存する項目を決める。
3. localhost/phpmyadmin/ を開いて確認する

#### 4-2 phpMyadmin
MySQL をブラウザ上で操作するための管理ツール。
MySQLそのものではなく、MySQLに対して以下を行うための画面。
- データベース・テーブルの作成
- カラム設定
- データの確認・追加・編集・削除
- SQL文の実行

### 5. テーブルの作成

`bookmaccoffee_db` を選択し、次の内容でテーブルを作成する。

- テーブル名：`shops`
- カラム数：`9`

<img src="img/テーブル.png" alt="テーブルの設定画面" width="600">

| カラム名 | 種類 | 長さ | NULL | 説明・設定 |
| --- | --- | ---: | --- | --- |
| `id` | `INT` | 11 | 不可 | 店舗を識別する番号。インデックスを `PRIMARY` にし、`A_I`（自動採番）にチェックする。 |
| `name` | `VARCHAR` | 255 | 不可 | 店名を保存する。 |
| `area` | `VARCHAR` | 100 | 不可 | 地域名を保存する。 |
| `has_wifi` | `TINYINT` | 1 | 可 | Wi-Fiの有無。ありは `1`、なしは `0`、未確認は `NULL`。 |
| `has_power` | `TINYINT` | 1 | 可 | 電源の有無。ありは `1`、なしは `0`、未確認は `NULL`。 |
| `google_maps_url` | `VARCHAR` | 2048 | 可 | Google MapsのURLを保存する。 |
| `comment` | `TEXT` |  | 可 | カフェについてのコメントを保存する。 |
| `created_at` | `DATETIME` |  | 不可 | 登録日時を保存する。SQLの `NOW()` で登録時に値を入れる。 |
| `updated_at` | `DATETIME` |  | 不可 | 更新日時を保存する。SQLの `NOW()` で登録時に値を入れる。 |

作成後のテーブル構造：

<img src="img/構造.png" alt="作成したshopsテーブルの構造" width="600">

#### データ型の説明

- `INT`：整数を保存する型。`id` のような番号に使う。
- `VARCHAR`：文字数の上限を決めて、短い文字列を保存する型。店名や地域名、URLに使う。
- `TINYINT`：小さい整数を保存する型。`1` と `0` を使って、あり・なしを表す。
- `TEXT`：長めの文字列を保存する型。コメントに使う。
- `DATETIME`：年月日と時刻を保存する型。登録日時・更新日時に使う。

#### SQLでカフェを登録・確認する練習

1. phpMyAdminで `shops` テーブルを選び、「SQL」タブを開く。
2. 次のSQLを入力し、「実行」を押す。

```sql
INSERT INTO shops (name, area, has_wifi, has_power, created_at, updated_at)
VALUES ('テストカフェ', '天神', 1, NULL, NOW(), NOW());
```

`1` はWi-Fiあり、`NULL` は電源が未確認という意味。`NOW()` はSQLを実行した日時を入れる。`id` は自動採番されるため指定しない。地図URLとコメントは省略すると `NULL` になる。

3. 続いてSQLタブで `SELECT` を実行し、登録したカフェを確認する。

```sql
SELECT * FROM shops;
```

`SELECT` はデータを取得し、`*` はすべてのカラムを指定する。

実行前：

<img src="img/SQL実行前.png" alt="SELECT文の入力画面" width="600">

実行後：

<img src="img/SQL実行後.png" alt="テストカフェの取得結果" width="600">

### 6. 送信側の処理

`admin_input.php` のフォームに、送信先と送信する項目を設定する。

- `<form>` の `action` に送信先の `admin_create.php` を指定する。
- `method` に `POST` を指定する。
- 送信する入力欄に `name` を付ける。PHP側では `$_POST` からこの名前で値を取り出す。
- 店名と地域名に `required` を付け、ブラウザで必須入力を確認する。
- Google Maps URLとコメントは任意入力にする。
- ラベルと入力欄を結び付ける `for` と `id` は残す。
- 営業時間の保存は後回しにする。現在の `shops` テーブルには保存先がない。

```html
<form id="shop_form" action="admin_create.php" method="POST">
```

### 7. 受信側の処理

`admin_create.php` で、送られたデータを受け取り、次の順番で登録する。

1. **必須入力のチェック**：必須項目の店名と地域が送信され、空でないことを確認する。任意項目は空でも受け付ける。
2. **データの受け取り**：保存する項目（店名・地域・Wi-Fi・電源・地図URL・コメント）を `$_POST` から取り出し、変数に入れる。Wi-Fiと電源はDBに保存できる値に変換する。営業時間は保存先の設計後に追加する。
3. **DB接続**：PDOを使って `bookmaccoffee_db` に接続する。
4. **SQLの作成・実行**：`INSERT` 文を準備し、受け取った値をバインドして登録する。
5. **画面の移動**：登録後、フォームなどの画面に移動する。

最初に `var_dump($_POST)` と `exit()` を使って、フォームのデータが届くことを確認する。確認後は、この2行を外して入力チェックから実装する。

#### 7-1 必須入力のチェック

`isset()` で値が送られたか、`=== ''` で空文字かを確認する。店名か地域に不備があれば、`exit()` でメッセージを表示して処理を止める。

```php
if (
    !isset($_POST['shop_name']) || $_POST['shop_name'] === '' ||
    !isset($_POST['shop_area']) || $_POST['shop_area'] === ''
) {
    exit('ParamError');
}
```

#### 7-2 データの受け取り

フォームの `name` に対応する値を `$_POST` から取り出し、変数に入れる。

```php
$shop_name = $_POST['shop_name'];
$shop_area = $_POST['shop_area'];
$shop_wifi = $_POST['shop_wifi'];
$shop_power = $_POST['shop_power'];
$shop_maps = $_POST['shop_maps'];
$shop_comment = $_POST['shop_comment'];
```

Wi-Fiと電源は、受け取った文字列 `'true'`・`'false'`・空文字を、DB用の `1`・`0`・`null` に変換する。

#### 7-3 DB接続

DB名・接続先・ユーザー名・パスワードを設定し、PDOで `bookmaccoffee_db` に接続する。

```php
$dbn = 'mysql:dbname=bookmaccoffee_db;charset=utf8mb4;port=3306;host=localhost';
$user = 'root';
$pwd = '';

try {
    $pdo = new PDO($dbn, $user, $pwd);
} catch (PDOException $e) {
    echo json_encode(["db error" => $e->getMessage()]);
    exit();
}
```

`new PDO()` で接続を作り、`$pdo` に入れる。接続に失敗した場合は `catch` でエラーを表示し、処理を止める。

#### 7-4 SQLの作成・実行

`INSERT` 文を作り、`prepare()` で実行の準備をする。`id` は自動採番し、日時には `NOW()` を使う。

```php
$sql = 'INSERT INTO shops (name, area, has_wifi, has_power, google_maps_url, comment, created_at, updated_at)
        VALUES (:name, :area, :has_wifi, :has_power, :google_maps_url, :comment, NOW(), NOW())';
$stmt = $pdo->prepare($sql);
```

`bindValue()` で、SQLの目印とPHPの変数の値を結び付ける。例えば店名は次のように設定する。

```php
$stmt->bindValue(':name', $shop_name, PDO::PARAM_STR);
```

`:name` はSQLの目印、`$shop_name` はフォームから受け取った値、`PDO::PARAM_STR` は文字列として扱う設定。ほかの項目も同様に設定する。Wi-Fiと電源には、数値または `null` に応じた型を指定する。

バインドは、入力値をSQLの命令と分けて扱うための方法。SQLインジェクションと呼ばれる不正な操作を防ぐため、ユーザーの入力値をSQLに直接つなげずに渡す。

### 8. 表示側の処理

`index.php` でDBに接続し、カフェ情報を取得して表示する。

- `admin_create.php`：DBに接続してカフェを登録する。
- `index.php`：DBに接続してカフェ情報を取得する。

今の構成では、それぞれのPHPファイルにDB接続のコードを書く。`index.php` では、ファイル先頭の `<?php` の下に接続コードと取得処理を書き、`?>` の後にHTMLを書く。

### 9. ログイン機能の実装

管理者だけが店舗情報を登録できるように、ID・パスワードによるログイン機能を実装した。

```text
login.php
  ↓ 
  ↓ POST（入力値を送信）
  ↓ 
login_check.php ---- auth.local.php
  ↓ 
  ↓ ログイン（入力値と登録値を照合）
  ↓ 
admin_input.php
  ↓ 
  ↓ POST（入力値を送信）
  ↓ 
admin_create.php
  ↓ 
  ↓ INSERT（DBに追加）
  ↓ 
MySQL の shops テーブル
  ↓ 
  ↓ SELECT（DBから取り出す）
  ↓ 
index.php
```

1. `login.php` にログインフォームを用意する。
2. `login_check.php` で入力されたID・パスワードを確認し、正しければセッションにログイン状態を記録する。
3. `admin_input.php` でログイン状態を確認し、管理画面を表示する。
4. `admin_create.php` でもログイン状態を確認してから、店舗情報を登録する。
5. 管理画面の最下部にログアウトボタンを置き、`logout.php` でログイン状態を解除する。

パスワードはそのまま保存せず、`password_hash()` と `password_verify()` を使って扱う。ローカルで動作を確認してから公開環境に反映する。

<table><tr><td>

#### 送信側：`login.php`

**やることリスト**

- [x] `<form>` の `action` に送信先の `login_check.php` を指定する。
- [x] `method="POST"` でPOST送信を指定する。
- [x] IDとパスワードの入力欄に `name` を付ける。
- [x] 必須項目に `required` を付ける。

> **Point**  
> `name` は、送信された値を受信側で見分けて取り出すための名前。`name="login_id"` の値は `$_POST['login_id']` で取り出せる。

</td></tr></table>

<table><tr><td>

#### 受信側：`login_check.php`

**やることリスト**

- [x] 仮のID・パスワードを送信し、`var_dump($_POST)` で値が届くことを確認する。
- [x] 確認用の `var_dump()` と `exit()` を外す。
- [x] `!isset()` と `=== ''` で、必須項目が送信され、空でないことを確認する。
- [x] `$_POST['login_id']` と `$_POST['password']` から値を取り出し、変数に入れる。
- [x] `===` で管理者IDを照合し、`password_verify()` でパスワードを確認する処理を書く。
- [x] 正しければ `session_start()` でセッションを開始し、`$_SESSION` にログイン状態を記録する。`header()` で管理画面へ移動する処理を書く。
- [x] 間違っていればログインを許可せず、エラーを表示する処理を書く。

> **Point**  
> フォームで送られた値は `$_POST` に入る。`var_dump()` は確認用で、パスワードが画面に出るため本番では使わない。
>
> `$login_id === $admin_id` は、入力されたIDと登録したIDが同じかを照合する。`password_verify($password, $admin_password_hash)` は、入力されたパスワードが保存済みのハッシュと一致するかを確認する。

</td></tr></table>

#### 9-1 入力値と登録値の照合

ログインフォームの入力値を、`private/auth.local.php` に設定した管理者情報と照合する。

```php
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
```

- `$login_id === $admin_id`：入力されたIDと登録した管理者IDが同じか確認する。`===` は値と型を比較する。
- `password_verify($password, $admin_password_hash)`：入力されたパスワード `$password` が、登録済みのハッシュ `$admin_password_hash` と一致するか確認する。一致すれば `true`、一致しなければ `false` を返す。
- `&&`：IDとパスワードの両方が正しい場合に、`if` の中の処理を実行する。

#### 9-2 ログイン状態の記録と画面の移動

> **Point：セッションとは**  
> ページを移動しても「ログイン済み」という状態を覚えておく仕組み。情報は基本的にサーバー側で管理し、ブラウザが持つセッションIDで、どのセッションかを識別する。`session_start()` はセッションの開始、または既存のセッションを再開するため、セッションを使う各PHPファイルで必要となる。
>
> このアプリでは、`login_check.php` でログイン状態を記録し、`admin_input.php` と `admin_create.php` で確認する。`logout.php` ではログイン状態を消す。

- `session_start()`：セッションを開始し、ログイン状態を記録する準備をする。
- `session_regenerate_id(true)`：ログイン成功時にセッションの識別番号を新しくし、古いセッションを削除する。
- `$_SESSION['logged_in'] = true`：ログイン済みの状態を記録する。
- `header('Location: admin_input.php')`：ブラウザに管理画面への移動を指示する。
- `exit()`：移動を指示した後にPHPの処理を終了する。

#### 9-3 管理画面と登録処理の保護（$_SESSION）

ログイン成功後に管理画面へ移動するが、URLから直接アクセスする場合もある。そのため、両方のファイルの先頭でセッションを確認する。

- `admin_input.php`：ログイン済みなら管理画面を表示し、未ログインならログイン画面へ戻す。
- `admin_create.php`：ログイン済みなら登録処理を続け、未ログインなら登録せずログイン画面へ戻す。

```php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
```

`session_start()` でセッションを読み込み、`logged_in` が存在しない、または `true` でなければ処理を止める。テスト環境で、未ログイン時にログイン画面へ戻ることを確認した。

#### 9-4 ローカル・GitHub・サーバーのファイル管理

ローカルでは、画面や処理を `app/`、認証情報やDB接続情報を `private/` に置く。GitHubには機密情報を含む設定ファイルを上げないよう、`.gitignore` で対象ファイルを除外する。フォルダ名だけでは自動的に除外されない。

サーバーでは、アプリのファイルを `www` の中に置き、認証情報やDB接続情報はブラウザから直接アクセスできない `www` の外に置く。アプリが動作するため、サーバー側にも設定ファイルは必要となる。



#### 9-5 Basic認証とログイン機能

- **Basic認証**：さくらのサーバーでテスト用フォルダ全体にID・パスワードの鍵をかけ、テスト中のアクセスを制限した。
- **PHPのログイン機能**：管理者のIDとパスワードを照合し、セッションでログイン状態を管理する。管理画面と登録処理はログイン済みの場合のみ利用できる。
- **動作確認**：ログイン、登録・一覧表示、ログアウト、未ログイン時のアクセス制限、パスワード間違いを確認した。

テスト用URL：`https://leony.sakura.ne.jp/BookMacCoffeeFukuoka_v2_test/`（Basic認証が必要）

#### 9-6 サーバーでの動作確認の流れ

1. ローカルでログイン機能のコードを完成させる。
2. サーバーにテスト用フォルダを作り、Basic認証でアクセスを制限する。
3. アプリと設定ファイルを、それぞれの配置先にアップロードする。
4. ログイン・ログアウトや管理画面へのアクセスを確認する。
5. 確認後、公開中のアプリに反映する。

> **Basic認証**はテスト用フォルダにかける仮の鍵であり、アプリ内で実装するログイン機能とは別の仕組み。PHPの処理を環境ごとにすべて書き直す必要はなく、接続情報や設定ファイルの配置先を環境に合わせる。

### おまけ：Google Mapsカード
登録したGoogle MapsのURLを、写真や店舗情報を含むカードとして表示する。<br>
（※難しい＆間に合わなさそうでしたが、どうしても欲しい機能だったので、AIに実装してもらいました）

- `index.php`：DBのURLを使って、カードの枠とリンクを作る。
- `js/maps.js`：`ogp.php` に取得を依頼し、返ってきたタイトル・説明・画像をカードに入れる。
- `ogp.php`：Google MapsのページからOGP情報を取得する。日本語の文字化けを防ぐため、HTMLの読み取り時にUTF-8を指定する。
- `css/style.css`：カードの枠、文字、画像の大きさや配置を設定する。

```text
index.phpでカードを作成
  ↓
maps.jsからogp.phpに取得を依頼
  ↓
取得した情報をカードに表示
```

OGP情報を取得できない場合も、画像の代わりにアイコンを表示し、Google Mapsへのリンクを残す。
