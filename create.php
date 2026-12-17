<?php
$nickname = trim($_POST['nickname'] ?? '');
$old = trim($_POST['old'] ?? '');
$trade = trim($_POST['trade'] ?? '');
$years = trim($_POST['years'] ?? '');
$values = trim($_POST['values'] ?? '');
$prefecture = trim($_POST['prefecture'] ?? '');
$hobby = trim($_POST['hobby'] ?? '');
$privateValues = trim($_POST['private_values'] ?? '');

$gender = $_POST['gender'] ?? 'unspecified';

if (!in_array($gender, ['male', 'female', 'unspecified'], true)) {
    $gender = 'unspecified';
}

$file = fopen(__DIR__ . '/data/data.csv', 'a+');

if ($file === false) {
    exit('CSVを開けません。dataフォルダの書き込み権限を確認してください。');
}

if (!flock($file, LOCK_EX)) {
    fclose($file);
    exit('登録できませんでした。もう一度お試しください。');
}

$counterPath = __DIR__ . '/data/last_number.txt';

if (is_file($counterPath)) {
    $savedNumber = file_get_contents($counterPath);

    if ($savedNumber === false || !ctype_digit(trim($savedNumber))) {
        fclose($file);
        exit('前回のカード番号を読み込めませんでした。');
    }

    $lastNumber = (int) trim($savedNumber);
} else {
    // 初回だけ、登録済みのカードの件数から続き番号を決める
    $lastNumber = 0;
    rewind($file);

    while (fgetcsv($file, 0, ',', '"', '') !== false) {
        $lastNumber++;
    }
}

$nextNumber = $lastNumber + 1;

if ($nextNumber > 9999999) {
    fclose($file);
    exit('カード番号が上限に達しました。');
}

$id = sprintf('%07d', $nextNumber);

// 番号を先に確保する。カードを削除しても、その番号は使い回さない
$temporaryPath = $counterPath . '.tmp';
if (file_put_contents($temporaryPath, (string) $nextNumber) === false
    || !rename($temporaryPath, $counterPath)) {
    fclose($file);
    exit('カード番号を保存できませんでした。');
}


//写真を保存する
$photoName = '';
$photo = $_FILES['camera_photo'] ?? [];

if (($photo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    $photo = $_FILES['photo'] ?? [];
}

if (($photo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($photo['error'] !== UPLOAD_ERR_OK || $photo['size'] > 5 * 1024 * 1024) {
        exit('5MB以内の画像を選んでください。');
    }

    $extensions = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];
    $imageInfo = @getimagesize($photo['tmp_name']);
    $extension = $extensions[$imageInfo[2] ?? 0] ?? '';

    if ($extension === '') {
        exit('JPEG・PNG・WebPの画像を選んでください。');
    }

    $photoName = bin2hex(random_bytes(16)) . '.' . $extension;

    if (!move_uploaded_file($photo['tmp_name'], __DIR__ . '/uploads/' . $photoName)) {
        exit('写真を保存できませんでした。uploadsフォルダの書き込み権限を確認してください。');
    }
}



if (fputcsv($file, [$nickname, $old, $trade, $years, $values, $prefecture, $hobby, $privateValues, $id, $gender, $photoName], ',', '"', '') === false
    || !fflush($file)) {
    fclose($file);
    exit('カードを保存できませんでした。');
}


flock($file, LOCK_UN);
fclose($file);

header('Location: read.php', true, 303);
exit;
