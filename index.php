<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>登録フォーム</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h1>登録フォーム</h1>

  <form action="confirm.php" method="post">
    <label>お名前</label>
    <input type="text" name="name" required>

    <label>メールアドレス</label>
    <input type="email" name="email" required>

    <label>感想</label>
    <textarea name="comment" rows="5" required></textarea>

    <label>関連する職種（複数選択可）</label>
    <div class="checkbox-group">
      <label><input type="checkbox" name="job[]" value="エンジニア"> エンジニア</label>
      <label><input type="checkbox" name="job[]" value="デザイナー"> デザイナー</label>
      <label><input type="checkbox" name="job[]" value="営業"> 営業</label>
      <label><input type="checkbox" name="job[]" value="事務"> 事務</label>
    </div>

    <label>お住まいの都道府県</label>
    <select name="prefecture" required>
      <option value="">選択してください</option>
      <?php
      $prefs = [
        "北海道","青森県","岩手県","宮城県","秋田県","山形県","福島県",
        "茨城県","栃木県","群馬県","埼玉県","千葉県","東京都","神奈川県",
        "新潟県","富山県","石川県","福井県","山梨県","長野県",
        "岐阜県","静岡県","愛知県","三重県",
        "滋賀県","京都府","大阪府","兵庫県","奈良県","和歌山県",
        "鳥取県","島根県","岡山県","広島県","山口県",
        "徳島県","香川県","愛媛県","高知県",
        "福岡県","佐賀県","長崎県","熊本県","大分県","宮崎県","鹿児島県","沖縄県"
      ];
      foreach ($prefs as $pref) {
        echo "<option value='{$pref}'>{$pref}</option>";
      }
      ?>
    </select>

    <button type="submit">送信</button>
  </form>
</div>

</body>
</html>
<