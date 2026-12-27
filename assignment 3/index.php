<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 3</title>
    <style>
        body {
            padding: 50px;
            background-color: #F5F1FE;

        }
        label, input {
            padding: 10px;
            margin: 10px;
            text-align: left;
        }

        button {
            display: block; 
            margin: 0 auto;
            padding: 10px;
            margin: 10px;
            background-color: #662EED;
            color: white;
            font-size: 15px;
            font-family: sans-serif;
            border-radius: 5px;

        }

        label {
            font-size: 20px; 
        }


    </style>
</head>
<body>
    <main>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="string">String: </label>
            <input id="string" name="string" required /> <br>
            
            <label>Remove whitespace and other predefined characters from both sides of a string:</label>
            <button type="submit" id="removeButton" name="removeButton">Trim</button> <br>
        
            <label for="checkString">Check if a value is a string: </label><br>
            <button type="submit" id="checkString" name="checkString">Check</button> <br>

            <label for="convertString">Convert the first character of each word in a string into uppercase:</label>
            <button type="submit" id="convertString" name="convertString">Convert</button> <br>

            <?php if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $string = $_POST["string"];

                    if (isset($_POST["removeButton"])) {
                        echo trim($string);
                    }

                    

                    if (isset($_POST["checkString"])) {
                        if (is_string($string)) {
                            echo "It is a string";
                        } else {
                            echo "It is not a string";
                        }
                    }
    
                    if (isset($_POST["convertString"])) {
                        echo ucwords($string);
                    }

                } 

                            
            ?>
        </form>
    </main>
    
</body>
</html>