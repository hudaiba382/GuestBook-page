<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $message = trim($_POST["message"]);

    if ($name && $message) {
        $entry = date("Y-m-d H:i:s") . " | " . htmlspecialchars($name) . ": " . htmlspecialchars($message) . "\n";
        file_put_contents("guestbook.txt", $entry, FILE_APPEND | LOCK_EX);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guestbook</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Quicksand', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            margin-top: 50px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            color: #fff;
            animation: fadeIn 1s ease;
        }

        h2, h3 {
            text-align: center;
            margin-bottom: 25px;
            text-shadow: 1px 1px 3px #00000033;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 15px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            outline: none;
            box-shadow: inset 0 0 5px rgba(255, 255, 255, 0.3);
        }

        input::placeholder,
        textarea::placeholder {
            color:BLACK;       }

        button {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            border: none;
            border-radius: 12px;
            background: #ffffffaa;
            color: #333;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #fff;
            transform: scale(1.03);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.4);
        }

        .messages {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 15px;
            max-height: 300px;
            overflow-y: auto;
            margin-top: 25px;
        }

        .messages p {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 15px;
            color:black;
            box-shadow: inset 0 0 4px rgba(255, 255, 255, 0.2);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background-color: #ffffff55;
            border-radius: 3px;
        }
    </style>
    <script>
        function validateForm() {
            const name = document.forms["guestForm"]["name"].value.trim();
            const message = document.forms["guestForm"]["message"].value.trim();
            if (!name || !message) {
                alert("Please fill out both Name and Message.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>🌟 Welcome to the Guestbook</h2>
        <form name="guestForm" method="post" onsubmit="return validateForm();">
            <input type="text" name="name" placeholder="Your Name" required>
            <textarea name="message" rows="4" placeholder="Write your message here..." required></textarea>
            <button type="submit">📩 Submit</button>
        </form>

        <h3>📝 Recent Messages</h3>
        <div class="messages">
            <?php
            if (file_exists("guestbook.txt")) {
                $entries = file("guestbook.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach (array_reverse($entries) as $entry) {
                    echo "<p>" . htmlspecialchars($entry) . "</p>";
                }
            } else {
                echo "<p>No entries yet.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
