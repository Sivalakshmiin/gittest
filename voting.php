<?php
$votes_file = "votes.txt";
$candidates = array("Alice", "Bob", "Charlie");

if (!file_exists($votes_file)) {
    $votes = array_fill_keys($candidates, 0);
    file_put_contents($votes_file, serialize($votes));
} else {
    $votes = unserialize(file_get_contents($votes_file));
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['candidate'])) {
    $choice = $_POST['candidate'];
    if (array_key_exists($choice, $votes)) {
        $votes[$choice]++;
        file_put_contents($votes_file, serialize($votes), LOCK_EX);
        $message = "<p class='success'>Thank you for voting for <strong>$choice</strong>!</p>";
    } else {
        $message = "<p class='error'>Invalid candidate selected.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Simple PHP Voting System</title>
    <style>
        /* Reset some default styles */
        body, h1, h2, p, ul, li, form, input, button {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f9fafb;
            color: #333;
            padding: 20px;
            max-width: 600px;
            margin: 40px auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        form {
            background: #fff;
            padding: 20px 30px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input[type="radio"] {
            margin-right: 10px;
            cursor: pointer;
        }

        label {
            cursor: pointer;
            font-size: 1.1em;
            color: #34495e;
        }

        .candidate-option {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        button {
            display: block;
            margin: 20px auto 0 auto;
            padding: 10px 25px;
            font-size: 1.1em;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2980b9;
        }

        h2 {
            margin-top: 40px;
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }

        ul {
            list-style: none;
            background: #fff;
            padding: 15px 30px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        li {
            padding: 8px 0;
            font-size: 1.1em;
            border-bottom: 1px solid #ddd;
        }

        li:last-child {
            border-bottom: none;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            border: 1px solid #f5c6cb;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Vote for Your Favorite Candidate</h1>

    <?php
    // Display success or error message if any
    if ($message) {
        echo $message;
    }
    ?>

    <form method="post" novalidate>
        <?php foreach ($candidates as $candidate): ?>
            <div class="candidate-option">
                <input type="radio" id="<?php echo htmlspecialchars($candidate); ?>" name="candidate" value="<?php echo htmlspecialchars($candidate); ?>" required>
                <label for="<?php echo htmlspecialchars($candidate); ?>"><?php echo htmlspecialchars($candidate); ?></label>
            </div>
        <?php endforeach; ?>
        <button type="submit">Vote</button>
    </form>

    <h2>Current Results</h2>
    <ul>
        <?php foreach ($votes as $name => $count): ?>
            <li><?php echo htmlspecialchars($name) . ": " . intval($count) . " vote(s)"; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
