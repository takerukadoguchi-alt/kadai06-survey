# ①課題名
朝ごはんアンケート

## ②課題内容（どんな作品か）
- ふだんの朝ごはんについて答えてもらい、結果をグラフと表で見られるアンケートアプリです。
- データベースは使わず、PHP で CSV ファイルに書き込み・読み込みをしています。
- `index.php`（データ入力）：名前・Email と、4つの質問（食べる頻度／よく食べるもの／一緒にとるもの／満足度★1〜5）、備考を入力します。
- `write.php`（データ登録）：入力内容をチェックして、`data/data.csv` に1行ずつ追記します。
- `read.php`（データ表示）：満足度の平均と、質問ごとの横棒グラフ、回答一覧の表を表示します。

## ③アプリのデプロイURL
https://azuredingo7.sakura.ne.jp/kadai06-survey/

## ④アプリのログイン用IDまたはPassword（ある場合）
- なし

## ⑤工夫した点・こだわった点
- **amazon風の星評価**：満足度を★のクリックで入力でき、集計ページでは平均点と星ごとの人数を表示します。
- **グラフ**：ライブラリを使わず、PHP で割合を計算して CSS の横棒の長さにしています。
- **CSVの列がずれない**：文字を「,」でつなぐ方法だと、備考に「,」や改行が入ったときに列がずれるため、`fputcsv` / `fgetcsv` を使いました。
- **個人情報を守る**：`data/.htaccess` で CSV を URL から直接開けないようにし、`.gitignore` で GitHub にも上げていません。集計ページの Email は `t***@example.com` のように一部をかくしています。
- **XSS対策**：画面に出す文字はすべて `htmlspecialchars` を通しています。
- **選択肢を1か所にまとめた**：`funcs.php` の配列を書きかえると、入力画面とグラフの両方が変わります。

## ⑥難しかった点・次回トライしたいこと（又は機能）
- （自分の言葉で記入）

## ⑦フリー項目（感想、シェアしたいこと等なんでも）
- [感想]
  - （自分の言葉で記入）
- [参考記事]
  - 1. [PHPマニュアル：fputcsv](https://www.php.net/manual/ja/function.fputcsv.php)
  - 2. [PHPマニュアル：htmlspecialchars](https://www.php.net/manual/ja/function.htmlspecialchars.php)

## 自分のPCで動かす方法
1. XAMPP の `htdocs` の中にこのフォルダを置き、Apache を起動する
2. `data` フォルダに書き込み権限をつける（Mac の場合：`chmod 777 data`）
3. ブラウザで、置いた場所の `index.php` を `http://localhost/` から開く
