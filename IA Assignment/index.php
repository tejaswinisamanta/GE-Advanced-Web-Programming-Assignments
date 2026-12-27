<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>“Student Result and Grade Calculator”.</title>

    <style>
        body {
            padding: 50px;
            background-color: #F5F1FE;
            text-align: center;
        }

        label,
        input, select {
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

        select {
            width: 180px;
        }



    </style>
</head>

<body>



    <h1>Student Result and Grade Calculator</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">


        
        <label for="studentName">Student Name</label>
        <input type="text" id="studentName" name="studentName" required /> <br>

        <label for="rollno">Roll No</label>
        <input type="number" id="rollno" name="rollno" required /> <br>

        <h3>Enter your marks in all subjects.</h3>
        <label for="english">English: </label>
        <input type="number" id="english" name="english" max="100" min="0" required /> <br>

        <label for="mathematics">Mathematics: </label>
        <input type="number" id="mathematics" name="mathematics" max="100" min="0" required /> <br>

        <label for="physics">Physics: </label>
        <input type="number" id="physics" name="physics" max="100" min="0" required /> <br>

        <label for="chemistry">Chemistry: </label>
        <input type="number" id="chemistry" name="chemistry" max="100" min="0" required /> <br>

        <label for="ip">Informatics Practices: </label>
        <input type="number" id="ip" name="ip" max="100" min="0" required /> <br>

        <label for="options">Show statistics: </label>
        <select id="options" name="options" required>
            <option value="totalMarks">Total Marks</option>
            <option value="avgMarks">Average Marks</option>
            <option value="highMarks">Highest Marks</option>
            <option value="lowMarks">Lowest Marks</option>
            <option value="grade">Grade</option>
            <option value="result">Complete Result</option>
        </select>

        

        <button type="submit" name="submitButton">Submit</button>

        

    </form>


    <?php 
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            if (isset($_POST["submitButton"])) {
                $studentName = $_POST["studentName"];
                $rollno = $_POST["rollno"];
                
                $english = filter_input(INPUT_POST, "english", FILTER_SANITIZE_NUMBER_FLOAT);
                $mathematics = filter_input(INPUT_POST, "mathematics", FILTER_SANITIZE_NUMBER_FLOAT);
                $physics = filter_input(INPUT_POST, "physics", FILTER_SANITIZE_NUMBER_FLOAT);
                $chemistry = filter_input(INPUT_POST, "chemistry", FILTER_SANITIZE_NUMBER_FLOAT);
                $ip = filter_input(INPUT_POST, "ip", FILTER_SANITIZE_NUMBER_FLOAT);
                $options = $_POST["options"];


                // Store all marks in an array 
                $marks = [$english, $mathematics, $physics, $chemistry, $ip]; 
                
                // Initialize variables 
                $total = 0; $highest = $marks[0]; $lowest = $marks[0]; 
                
                // Calculate total, highest and lowest using loop 
                foreach ($marks as $mark) { 
                    $total = $total + $mark; 
                    if ($mark > $highest) { 
                        $highest = $mark; 
                    } if ($mark < $lowest) { 
                        $lowest = $mark; 
                    } 
                } 
                
                if ($english < 40 || $mathematics < 40 || $physics < 40 || $chemistry < 40 || $ip < 40) {
                    echo "<h2 style='color: red'>FAIL</h2>";
                } else {
                    echo "<h2 style='color: green'>PASS</h2>";
                }


                // Calculate average 
                $average = $total / count($marks); 
                

                if ($average >= 80) {
                    $grade = "A";
                } elseif ($average >= 70) {
                    $grade = "B";
                } elseif ($average >= 60) {
                    $grade = "C";
                } elseif ($average >= 50) {
                    $grade = "D";
                } elseif ($average >= 40) {
                    $grade = "E";
                } else {
                    $grade = "F";
                }


                switch($options) {

                    case "totalMarks":
                        echo "<p><strong>Total Marks:</strong> $total</p>";
                        break;
                    case "avgMarks":
                        echo "<p><strong>Average Marks:</strong> " . number_format($average, 2) . "</p>"; 
                        break;
                    case "highMarks":
                        echo "<p><strong>Highest Marks:</strong> $highest</p>";
                        break;
                    case "lowMarks":
                        echo "<p><strong>Lowest Marks:</strong> $lowest</p>";
                        break;
                    case "grade":
                        echo "<p><strong>Grade:</strong> $grade</p>"; 
                        break;
                    case "result":
                        echo "
                        <h2>Student Result</h2>
                        <p><strong>Student Name:</strong> $studentName</p>
                        <p><strong>Roll Number:</strong> $rollno</p> 
                        <p><strong>Total Marks:</strong> $total</p> 
                        <p><strong>Average Marks:</strong> "
                        . number_format($average, 2) 
                        . "</p> 
                        <p><strong>Highest Marks:</strong> $highest</p> 
                        <p><strong>Lowest Marks:</strong> $lowest</p> 
                        <p><strong>Grade:</strong> $grade</p>";
                        break;
                }
            

            }
        }
    

    ?>




</body>

</html>