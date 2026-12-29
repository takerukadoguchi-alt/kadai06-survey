<?php
// 3つのページ（index / write / read）で共通して使うもの

date_default_timezone_set("Asia/Tokyo");

// データの保存先
const DATA_FILE = __DIR__ . "/data/data.csv";

// アンケートの選択肢（ここを書きかえると、入力画面とグラフの両方が変わる）
const FREQ_LIST = ["毎日食べる", "週4〜6日", "週1〜3日", "ほとんど食べない"];
const MAIN_LIST = ["ごはん", "パン", "シリアル", "麺類", "フルーツ・ヨーグルト", "その他"];
const WITH_LIST = ["コーヒー", "お茶・紅茶", "牛乳・豆乳", "ジュース", "みそ汁・スープ", "卵料理"];

// XSS対策：画面に出す文字は必ずこれを通す
function h($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, "UTF-8");
}

// 星の表示（例：3 → ★★★☆☆）
function stars($num)
{
    return str_repeat("★", $num) . str_repeat("☆", 5 - $num);
}

// メールアドレスを一部かくす（例：taro@example.com → t***@example.com）
function maskEmail($email)
{
    $parts = explode("@", $email, 2);
    if (count($parts) < 2) {
        return "***";
    }
    return mb_substr($parts[0], 0, 1, "UTF-8") . "***@" . $parts[1];
}
