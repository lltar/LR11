<?php

$file = "notes.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
}

$data = file_get_contents($file);
$notes = json_decode($data, true);

if (!$notes) {
    $notes = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $text = trim($_POST["text"]);

    if (!empty($title) && !empty($text)) {
        $newNote = [
            "id" => time(),
            "title" => $title,
            "text" => $text
        ];

        $notes[] = $newNote;

        file_put_contents($file, json_encode($notes, JSON_PRETTY_PRINT));

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Каталог заметок</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            width: 600px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        h2 {
            margin-top: 30px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background-color: #4e73df;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #2e59d9;
        }

        .note {
            background: #f8f9fc;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .note h3 {
            margin: 0 0 10px 0;
        }

        .empty {
            text-align: center;
            color: gray;
            margin-top: 15px;
        }
    </style>

</head>
<body>

<div class="container">

    <h1>Каталог заметок</h1>

    <h2>Добавить заметку</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Заголовок" required>
        <textarea name="text" placeholder="Текст заметки" required></textarea>
        <button type="submit">Добавить</button>
    </form>

    <h2>Список заметок</h2>

    <?php if (empty($notes)): ?>
        <p class="empty">Заметок пока нет</p>
    <?php else: ?>
        <?php foreach ($notes as $note): ?>
            <div class="note">
                <h3><?= htmlspecialchars($note["title"]) ?></h3>
                <p><?= htmlspecialchars($note["text"]) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

</body>
</html>