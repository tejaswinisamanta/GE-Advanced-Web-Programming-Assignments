<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reverse Number</title>

    <style>
        body {
            padding: 50px;
            background-color: #F5F1FE;
            text-align: center;
        }

        label,
        input {
            padding: 10px;
            margin: 10px;
        }

        button {
            padding: 10px;
            margin: 10px;
            background-color: #662EED;
            color: white;
            font-size: 15px;
            font-family: sans-serif;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

        <label for="number">Number: </label>

        <input
            type="number"
            id="number"
            name="number"
            required
        />

        <br>

        <button type="submit" name="reverseButton">
            Reverse
        </button>

    </form>


    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (isset($_POST["reverseButton"])) {

            $num = $_POST["number"];
            $reversed_num = 0;

            while ($num != 0) {

                $digit = $num % 10;

                $reversed_num = $reversed_num * 10 + $digit;

                $num = intdiv($num, 10);
            }

            echo "Reversed Number: " . $reversed_num;
        }
    }

    ?>

</body>

</html>