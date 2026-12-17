<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECCHI 職人カード</title>

<style>
    body {
        margin: 0;
        padding: 24px 16px;
        font-family: sans-serif;
        background: #f5f3ed;
        color: #222;
    }

    h1, form {
        max-width: 520px;
        margin: 0 auto 16px;
    }

    form {
        box-sizing: border-box;
        padding: 20px;
        border-radius: 12px;
        background: white;
    }

    label {
        display: block;
        margin-bottom: 16px;
    }

    input, select, textarea {
        display: block;
        box-sizing: border-box;
        width: 100%;
        margin-top: 6px;
        padding: 10px;
        border: 1px solid #bbb;
        border-radius: 6px;
        font: inherit;
    }

    button {
        width: 100%;
        padding: 12px;
        border: 0;
        border-radius: 6px;
        background: #294e3f;
        color: white;
        font: inherit;
    }
</style>



</head>

<body>
    <h1>職人カードを作る</h1>
    
    <p style="max-width:520px; margin:0 auto 16px;"><a href="read.php">職人カードを見る →</a></p>

    <!-- 写真を送るため、formタグに enctype="multipart/form-data" を指定する -->
    <form action="create.php" method="POST" enctype="multipart/form-data">
        <label>
            ニックネーム
            <input name="nickname" required>
        </label>

        <label>
            年齢
            <input type="number" name="old" min="0" max"100" step="1" required>
        </label>

        <label>
            性別<select name="gender">
                <option value="unspecified">回答しない</option>
                <option value="male">男性</option>
                <option value="female">女性</option>
            </select>
        </label>

        <label>
            普段どんな仕事をしていますか？
            <select name="trade" required>
                <option value="">仕事を選んでください</option>
                <option value="足場">足場</option>
                <option value="大工">大工</option>
                <option value="塗装">塗装</option>
                <option value="土木">土木</option>
                <option value="解体">解体</option>
            </select>
        </label>

        <label>
            活動する都道府県
            <select name="prefecture" required>
                <option value="">都道府県を選んでください</option>>
                <option value="福岡県">福岡県</option>
                <option value="佐賀県">佐賀県</option>
                <option value="熊本県">熊本県</option>
                <option value="大分県">大分県</option>
                <option value="長崎県">長崎県</option>
                <option value="鹿児島県">鹿児島県</option>
                <option value="宮崎県">宮崎県</option>
            </select>
        </label>
                
        <label>
            経験年数
            <input type="number" name="years" min="0" max"100" step="1" required>
        </label>
        
        <label>
            仕事で大切にしていること
            <textarea name="values" rows="3" required></textarea>
        </label>

        <label>
            趣味（任意）
            <input name="hobby" placeholder="例：釣り、キャンプ">
        </label>
        
        <label>
            プライベートで大切にしていること（任意）
            <input name="private_values" placeholder="例：家族と食卓を囲む時間">
        </label>

        <label>
            プロフィール画像を選ぶ（任意）
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        </label>
        
        <label>
            その場で写真を撮る（任意）
            <input type="file" name="camera_photo" accept="image/*" capture="user">
        </label>


        <button type="submit">登録する</button>
    </form>
</body>
</html>