<?php
// POSTデータ取得
$name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
$comment = htmlspecialchars($_POST['comment'], ENT_QUOTES, 'UTF-8');
$prefecture = $_POST['prefecture'];

$jobs = isset($_POST['job']) ? implode(", ", $_POST['job']) : "未選択";

// メール内容
$subject = "【確認】登録内容のご確認";
$message = <<<EOT
{$name} 様

以下の内容で登録を受け付けました。

■ お名前
{$name}

■ メールアドレス
{$email}

■ 感想
{$comment}

■ 職種
{$jobs}

■ お住まい
{$prefecture}

ありがとうございました。
EOT;

$headers = "From: no-reply@example.com";

// メール送信
mb_language("Japanese");
mb_internal_encoding("UTF-8");
mb_send_mail($email, $subject, $message, $headers);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>送信完了</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>送信完了</h1>
  <p>確認メールを送信しました。</p>
</div>
</body>
</html>
confirm.php