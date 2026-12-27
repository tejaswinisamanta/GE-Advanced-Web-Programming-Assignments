<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 1</title>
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
            <input type="text" id="string" name="string" required /> <br>
            
            <button type="submit" id="lengthButton" name="lengthButton">Find the length</button> <br>
        
            <label>Substring:</label> <br>
            <label for="start">Start: </label>
            <input type="number" id="start" name="start" /> <br>
            <label for="end">End: </label>
            <input type="number" id="end" name="end" /> <br>
            <button type="submit" id="subButton" name="subButton">Find a substring</button> <br>

            <label for="replaceString">Replace: </label>
            <input type="text" id="replaceString" name="replaceString" /> 
            <label for="withString">with: </label>
            <input type="text" id="withString" name="withString" /> 

            <button type="submit" id="replaceButton" name="replaceButton">Replace text</button> <br>

            <?php if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $string = $_POST["string"];
                    $subStringStart = $_POST["start"];
                    $subStringEnd = $_POST["end"];
                    $replaceString = $_POST["replaceString"];
                    $withString = $_POST["withString"];


                    if (isset($_POST["lengthButton"])) {
                        echo strlen($string);
                    }

                    if (isset($_POST["subButton"])) {
                        echo substr($string, $subStringStart, $subStringEnd);
                    }
    
                    if (isset($_POST["replaceButton"])) {
                        echo str_replace($replaceString, $withString, $string);
                    }

                } 

                            
            ?>
        </form>
    </main>
    
</body>
</html>