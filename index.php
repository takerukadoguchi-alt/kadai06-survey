<?php include("funcs.php"); ?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>朝ごはんアンケート</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="narrow">
    <h1>朝ごはんアンケート</h1>
    <p class="lead">ふだんの朝ごはんについて教えてください。1分で終わります。</p>

    <form action="write.php" method="post">
        <label class="field">
            <span class="q">名前（ニックネームOK）</span>
            <input type="text" name="name" maxlength="50" required>
        </label>

        <label class="field">
            <span class="q">Email</span>
            <input type="email" name="email" maxlength="100" required>
        </label>

        <fieldset class="field">
            <legend class="q">Q1. 朝ごはんはどのくらい食べますか？</legend>
            <?php foreach (FREQ_LIST as $v) { ?>
                <label class="choice"><input type="radio" name="freq" value="<?= h($v) ?>" required> <?= h($v) ?></label>
            <?php } ?>
        </fieldset>

        <label class="field">
            <span class="q">Q2. いちばんよく食べるものは？</span>
            <select name="main" required>
                <option value="">選んでください</option>
                <?php foreach (MAIN_LIST as $v) { ?>
                    <option value="<?= h($v) ?>"><?= h($v) ?></option>
                <?php } ?>
            </select>
        </label>

        <fieldset class="field">
            <legend class="q">Q3. 一緒にとるものは？（いくつでも）</legend>
            <?php foreach (WITH_LIST as $v) { ?>
                <label class="choice"><input type="checkbox" name="with[]" value="<?= h($v) ?>"> <?= h($v) ?></label>
            <?php } ?>
        </fieldset>

        <fieldset class="field">
            <legend class="q">Q4. いまの朝ごはんの満足度は？</legend>
            <!-- CSSで左右を逆に並べるため、5から順に書いている -->
            <div class="star-input">
                <?php for ($i = 5; $i >= 1; $i--) { ?>
                    <input type="radio" name="star" id="star<?= $i ?>" value="<?= $i ?>" required>
                    <label for="star<?= $i ?>" title="星<?= $i ?>つ"><span class="sr">星<?= $i ?>つ</span>★</label>
                <?php } ?>
            </div>
        </fieldset>

        <label class="field">
            <span class="q">備考（朝ごはんのこだわりなど・任意）</span>
            <textarea name="memo" rows="4" maxlength="500"></textarea>
        </label>

        <p class="note">名前・回答・備考は集計ページに公開されます。Emailは一部をかくして表示します。</p>
        <button type="submit">送信する</button>
    </form>

    <p class="links"><a href="read.php">みんなの回答を見る</a></p>
</main>
</body>
</html>
