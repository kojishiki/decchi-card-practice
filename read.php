<?php
require __DIR__ . '/fields.php';
$file = fopen(__DIR__ . '/data/data.csv', 'r');

if ($file === false){
    exit('CSVを読み込めませんでした。');
}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>職人カード一覧</title>

    <style>
        body {
            margin: 0;
            padding: 16px;
            background: #101f24;
            color: #f5ead7;
            font-family: sans-serif;
        }

        h1, .card-grid {
            max-width: 1200px;
            margin: 0 auto 16px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
            align-items: stretch;
            grid-auto-rows: 1fr;
        }

        .worker-card {
            padding: 12px;
            border: 1px solid #b58b50;
            border-radius: 12px;
            background: #1a3338;
            overflow-wrap: anywhere;
        }

        .worker-card .serial {
            color: #f0bd70;
            font-family: monospace;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
        }

        .worker-art {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 3 / 2;
            object-fit: cover;
            object-position: center;
            background-color: #101f24;
            border-radius: 8px;
        }

        @media (min-width: 600px) {
            .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (min-width: 900px) {
            .card-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (min-width: 1200px) {
            .card-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
    </style>
</head>
<body>
<?php


echo '<h1>職人カード一覧</h1>';

echo '<p style="max-width:1200px; margin:0 auto 16px;"><a href="index.php" style="display:inline-block; padding:10px 16px; border-radius:8px; background:#f0bd70; color:#101f24; text-decoration:none; font-weight:bold;">← 職人カードを作る</a></p>';

$cards = [];

while (($row = fgetcsv($file, 0, ',', '"', '')) !== false) {
    
    $nickname = $row[0];
    $hasAge = count($row) >= 8;
    $old = $hasAge ? ($row[1] ?? '') : '';
    $offset = $hasAge ? 1 : 0;
    
    $trade = $row[1 + $offset] ?? '';
    $years = $row[2 + $offset] ?? '';
    $values = $row[3 + $offset] ?? '';
    $prefecture = $row[4 + $offset] ?? '';
    $hobby = $row[5 + $offset] ?? '';
    $privateValues = $row[6 + $offset] ?? '';
    
    $card = [
    'nickname'       => $nickname,
    'old'            => $old,
    'trade'          => $trade,
    'prefecture'     => $prefecture,
    'years'          => $years,
    'values'         => $values,
    'hobby'          => $hobby,
    'private_values' => $privateValues,
    'id' => $row[8] ?? '',
    'gender' => $row[9] ?? '',
    'photo' => $row[10] ?? '',
];

    $cards[] = $card;
}

fclose($file);

echo '<div class="card-grid">';

foreach (array_reverse($cards) as $card) {
    echo '<article class="worker-card">';
    
    
    $tradeImages = [
    '足場' => 'ashiba',
    '大工' => 'daiku',
    '土木' => 'doboku',
    '解体' => 'kaitai',
    '塗装' => 'toso',
];

$image = 'worker-hero.jpg';
$tradeImage = $tradeImages[$card['trade']] ?? '';

if ($tradeImage !== '') {
    $base = 'characters/' . $tradeImage . '.jpg';

    if (is_file(__DIR__ . '/' . $base)) {
        $image = $base;
    }

    $age = (int) $card['old'];

    if ($age >= 20 && $age < 50) {
        $decade = intdiv($age, 10) * 10;
        $variant = 'characters/' . $tradeImage . '-' . $decade . '.jpg';

        if (is_file(__DIR__ . '/' . $variant)) {
            $image = $variant;
        }
    }
}

$gender = $card['gender'];

if ($tradeImage !== '' && in_array($gender, ['male', 'female'], true)) {
    $genderImage = 'characters/' . $tradeImage . '-' . $gender . '.jpg';

    if (is_file(__DIR__ . '/' . $genderImage)) {
        $image = $genderImage;
    }
}

//本人の写真を優先する
$photoName = $card['photo'];

if (preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $photoName)
    && is_file(__DIR__ . '/uploads/' . $photoName)) {
    $image = 'uploads/' . $photoName;
}


echo '<img class="worker-art" src="' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '" alt="職人キャラクターのイラスト">';

    echo '<h2>' . htmlspecialchars($card['nickname'], ENT_QUOTES, 'UTF-8') . '</h2>';

    if ($card['id'] !== '') {
    echo '<p class="serial">No. ' . htmlspecialchars($card['id'], ENT_QUOTES, 'UTF-8') . '</p>';
    }
    
    $genderLabels = ['male' => '男性', 'female' => '女性'];
    if (isset($genderLabels[$card['gender']])) {
        
    echo '<p>性別：' . $genderLabels[$card['gender']] . '</p>';
    }

    foreach ($fields as $key => $title) {
        $value = $card[$key] ?? '';
        
        if ($key !== 'nickname') {
            if ($key === 'old' && $value !== '') {
            $value .= '歳';
            }

            if ($key === 'years' && $value !== '') {
                $value .= '年';
                }



            echo '<p>' . htmlspecialchars($title . '：' . $value, ENT_QUOTES, 'UTF-8') . '</p>';
        }
    }

    echo '</article>';
}

echo '</div>';

echo '</body></html>';