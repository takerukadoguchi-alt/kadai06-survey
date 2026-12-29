<?php
include("funcs.php");

// フォーム以外から直接開かれたときは、入力画面に戻す
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 送られてきた1項目を文字として受け取る（無いとき・配列のときは空文字）
function post($key, $max)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? mb_substr(trim($value), 0, $max, "UTF-8") : "";
}

//文字作成
$name  = post("name", 50);
$email = post("email", 100);
$freq  = post("freq", 50);
$main  = post("main", 50);
$star  = (int)post("star", 1);
$memo  = post("memo", 500);
$with  = $_POST["with"] ?? [];
// チェックボックスは配列で届く。用意した選択肢にあるものだけ残す
$with  = is_array($with) ? array_values(array_intersect(WITH_LIST, $with)) : [];

//入力チェック（ブラウザ側のチェックはすり抜けられるので、PHPでも確認する）
$errors = [];
if ($name === "") {
    $errors[] = "名前を入力してください。";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Emailを正しく入力してください。";
}
if (!in_array($freq, FREQ_LIST, true)) {
    $errors[] = "Q1を選んでください。";
}
if (!in_array($main, MAIN_LIST, true)) {
    $errors[] = "Q2を選んでください。";
}
if ($star < 1 || $star > 5) {
    $errors[] = "Q4の星を選んでください。";
}

//File書き込み
if (count($errors) === 0) {
    $row  = [date("Y-m-d H:i:s"), $name, $email, $freq, $main, implode("/", $with), $star, $memo];
    $file = @fopen(DATA_FILE, "a");
    if ($file === false) {
        $errors[] = "保存できませんでした。dataフォルダの書き込み権限を確認してください。";
    } else {
        flock($file, LOCK_EX);                  // 同時に送信されても混ざらないようにロック
        fputcsv($file, $row, ",", '"', "");     // 「,」や改行が入っていても列がずれない
        fclose($file);                          // 閉じるとロックも外れる
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>送信結果 | 朝ごはんアンケート</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="narrow">
<?php if (count($errors) > 0) { ?>
    <h1>送信できませんでした</h1>
    <ul class="errors">
        <?php foreach ($errors as $e) { ?>
            <li><?= h($e) ?></li>
        <?php } ?>
    </ul>
    <p class="links"><a href="javascript:history.back()">入力画面に戻る</a></p>
<?php } else { ?>
    <h1>ご回答ありがとうございました</h1>
    <p class="lead"><?= h($name) ?>さんの回答を登録しました。</p>
    <p class="links"><a href="read.php">みんなの回答を見る</a><a href="index.php">入力画面に戻る</a></p>
<?php } ?>
</main>
</body>
</html>
