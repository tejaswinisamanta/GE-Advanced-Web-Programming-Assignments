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

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

        
        <label for="firstName">First Name</label>
        <input type="text" id="firstName" name="firstName" required /> <br>

        <label for="lastName">Last Name</label>
        <input type="text" id="lastName" name="lastName" required /> <br>

        <label for="gender">Gender</label>
        <select name="gender" id="gender" required > 
            <option value="">Select</option>
            <option value="female" id="female">Female</option>
            <option value="male" id="male">Male</option>
            <option value="trans" id="trans">Trans</option>
            <option value="others" id="others">Others</option>
        </select>  <br>

        <label for="rollNumber">Roll Number</label>
        <input type="number" id="rollNumber" name="rollNumber" required /> <br>

        <label for="phoneNumber">Phone Number</label>
        <input type="number" id="phoneNumber" name="phoneNumber" required /> <br>

        <label for="course">Course</label>
        <input type="text" id="course" name="course" required /> <br>

        <button type="submit" name="submitButton">Submit</button>

    </form>



    <?php 
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $firstName = $_POST["firstName"];
            $lastName = $_POST["lastName"];
            $gender = $_POST["gender"];
            $rollNumber = $_POST["rollNumber"];
            $phoneNumber = $_POST["phoneNumber"];
            $course = $_POST["course"];


            if (isset($_POST["submitButton"])) {
                echo "First Name: " . $firstName . "<br>";
                echo "Last Name: " . $lastName . "<br>";
                echo "Gender: " . $gender . "<br>";
                echo "Roll Number: " . $rollNumber . "<br>";
                echo "Phone Number: " . $phoneNumber . "<br>";
                echo "Course: " . $course . "<br>";
            }
            
            
        } 


    ?>

</body>

</html>