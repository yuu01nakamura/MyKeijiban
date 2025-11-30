<?php
    $name = "";
    $comment = "";
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $comment = $_POST["comment"];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="post-card">
            <?php 
                if($_SERVER["REQUEST_METHOD"] == "POST") {
                    echo "名前：".$name;
                    echo "コメント：".$comment;
                }
            ?>
        </div>
        <form class="form-area" action="" method="POST">
            <input type="text" name="name">
            <textarea name="comment"></textarea>
            <button type="submit">投稿する</button>
        </form>
    </div>
</body>
</html>