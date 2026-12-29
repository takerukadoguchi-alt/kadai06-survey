<?php
include("funcs.php");

//File読み込み（1行ずつ配列にして $rows に入れる）
$rows = [];
if (is_readable(DATA_FILE)) {
    $file = fopen(DATA_FILE, "r");
    flock($file, LOCK_SH);
    while (($row = fgetcsv($file, null, ",", '"', "")) !== false) {
        if (count($row) === 8) {    // 列の数が合わない行（空行など）は飛ばす
            $rows[] = $row;
        }
    }
    fclose($file);
}
$total = count($rows);

//集計（まず全部の選択肢を0にしてから数える）
$freqCount = array_fill_keys(FREQ_LIST, 0);
$mainCount = array_fill_keys(MAIN_LIST, 0);
$withCount = array_fill_keys(WITH_LIST, 0);
$starCount = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$starSum   = 0;

foreach ($rows as $row) {
    [$date, $name, $email, $freq, $main, $with, $star, $memo] = $row;
    if (isset($freqCount[$freq])) {
        $freqCount[$freq]++;
    }
    if (isset($mainCount[$main])) {
        $mainCount[$main]++;
    }
    foreach (explode("/", $with) as $w) {
        if (isset($withCount[$w])) {
            $withCount[$w]++;
        }
    }
    if (isset($starCount[(int)$star])) {
        $starCount[(int)$star]++;
    }
    $starSum += (int)$star;
}
$average = $total > 0 ? $starSum / $total : 0;

// 横棒グラフを1つ表示する（棒の長さ＝回答者全体に対する割合）
function barChart($counts, $total)
{
    echo '<div class="chart">';
    foreach ($counts as $label => $count) {
        $percent = $total > 0 ? round($count / $total * 100) : 0;
        echo '<div class="bar-row" title="' . h($label) . '：' . $count . '人（' . $percent . '%）">';
        echo '<span class="bar-label">' . h($label) . '</span>';
        echo '<span class="bar-track"><span class="bar" style="width:' . $percent . '%"></span></span>';
        echo '<span class="bar-value">' . $count . '人（' . $percent . '%）</span>';
        echo '</div>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>みんなの回答 | 朝ごはんアンケート</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
    <h1>みんなの回答</h1>
    <p class="links"><a href="index.php">アンケートに答える</a></p>

<?php if ($total === 0) { ?>
    <p class="lead">まだ回答がありません。最初の回答をお待ちしています。</p>
<?php } else { ?>
    <div class="grid">
        <section>
            <h2>朝ごはんの満足度</h2>
            <p class="average">
                <span class="average-num"><?= number_format($average, 1) ?></span>
                <span class="stars"><?= stars((int)round($average)) ?></span>
                <span class="note"><?= $total ?>人の回答</span>
            </p>
            <?php
            $starLabels = [];
            foreach ($starCount as $num => $count) {
                $starLabels["星" . $num . "つ"] = $count;
            }
            barChart($starLabels, $total);
            ?>
        </section>
        <section>
            <h2>Q1. 食べる頻度</h2>
            <?php barChart($freqCount, $total); ?>
        </section>
        <section>
            <h2>Q2. よく食べるもの</h2>
            <?php barChart($mainCount, $total); ?>
        </section>
        <section>
            <h2>Q3. 一緒にとるもの（複数回答）</h2>
            <?php barChart($withCount, $total); ?>
        </section>
    </div>

    <h2>回答一覧（新しい順）</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>日時</th><th>名前</th><th>Email</th><th>頻度</th><th>よく食べるもの</th><th>一緒にとるもの</th><th>満足度</th><th>備考</th></tr>
            </thead>
            <tbody>
            <?php foreach (array_reverse($rows) as $row) {
                [$date, $name, $email, $freq, $main, $with, $star, $memo] = $row; ?>
                <tr>
                    <td class="nowrap"><?= h(substr($date, 0, 16)) ?></td>
                    <td><?= h($name) ?></td>
                    <td><?= h(maskEmail($email)) ?></td>
                    <td class="nowrap"><?= h($freq) ?></td>
                    <td><?= h($main) ?></td>
                    <td><?= h(str_replace("/", "、", $with)) ?></td>
                    <td class="stars nowrap"><?= stars(max(0, min(5, (int)$star))) ?></td>
                    <td class="memo"><?= nl2br(h($memo)) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>
</main>
</body>
</html>
