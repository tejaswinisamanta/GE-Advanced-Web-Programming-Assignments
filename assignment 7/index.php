<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration System.</title>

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

    <h1>Employee Registration</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        
        <label for="employeeName">Employee Name</label>
        <input type="text" id="employeeName" name="employeeName" /> <br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" /> <br>

        <label for="age">Age</label>
        <input type="number" id="age" name="age" /> <br>

        <label for="salary">Salary</label>
        <input type="number" id="salary" name="salary" /> <br>

        <label for="departmentName">Department Name</label>
        <select name="departmentName" id="departmentName" > 
            <option value="">Select</option>
            <option value="Administration" >Administration</option>
            <option value="Computer Science and Information Technology" >Computer Science and Information Technology</option>
            <option value="Research and Development" >Research and Development</option>
            <option value="Legal and Compliance" >Legal and Compliance</option>
            <option value="Customer Service" >Customer Service</option>
            <option value="Operations" >Operations</option>
            <option value="Marketing" >Marketing</option>
            <option value="Human Resources" >Human Resources</option>
            <option value="Finance and Accounting" >Finance and Accounting</option>
            <option value="Sales" >Sales</option>
        </select>  <br>
        
        

        <button type="submit" name="addButton">Add Data</button>
        <br>
        <button type="submit" name="deleteButton">Delete Data</button>
        <button type="submit" name="displayButton">Display Data</button>

        

    </form>


    <?php 

        $con = mysqli_connect('localhost', 'root', 'TejuPeju913$$', '', '3307');
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $sql = "CREATE DATABASE IF NOT EXISTS company_db";

        if (!mysqli_query($con, $sql)) {
            die("Database creation failed: " . mysqli_error($con));
        }

        mysqli_select_db($con, "company_db");

        $sql = "CREATE TABLE IF NOT EXISTS employees (
        emp_id INT AUTO_INCREMENT PRIMARY KEY,
        emp_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        age INT NOT NULL,
        dept_name VARCHAR(100) NOT NULL,
        salary BIGINT NOT NULL
        
        )";

        if (!mysqli_query($con, $sql)) {
            die("Table creation failed: " . mysqli_error($con));
        }
        
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $employeeName = $_POST["employeeName"];
            $age = $_POST["age"];
            $salary = $_POST["salary"];
            $departmentName = $_POST["departmentName"];
            $email = $_POST["email"];


            if (isset($_POST["addButton"])) {
                
                if (empty($employeeName)) {
                    echo "<script>alert('Name is required.');</script>";
                } elseif (empty($age)) {
                    echo "Age is required.";
                } elseif (empty($email)) {
                    echo "<script>alert('Email is required.');</script>";
                } elseif (empty($salary)) {
                    echo "Salary is required.";
                } elseif (empty($departmentName)) {
                    echo "Department Name is required.";
                } elseif (!preg_match('/^[0-9]+$/', $age)) {
                    echo "Age must be a numberical value.";
                } elseif (!preg_match('/^[0-9]{5,}$/', $salary)) {
                    echo "Salary must be a numeric value containing at least five digits.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo "Invalid email";
                } else {
                    $query = "INSERT INTO employees (emp_name, email, age, dept_name, salary) VALUES (?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($con, $query);
                    
                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssisi",
                        $employeeName,
                        $email,
                        $age,
                        $departmentName,
                        $salary
                        );
                        
                        if (mysqli_stmt_execute($stmt)) {
                            echo "Employee record added successfully!";
                        } else {
                            echo "Error: " . mysqli_stmt_error($stmt);
                        }
                        
                        mysqli_stmt_close($stmt);
                }
                
            }


            if (isset($_POST["displayButton"])) {
                $query = "SELECT emp_name, email, age, salary, dept_name FROM employees";
                $result = mysqli_query($con, $query);

                if (!$result) {
                    die("Error: " . mysqli_error($con));
                }


                    echo "<br><br>";
                    
                    echo "<table border='1' align='center' cellpadding='10' cellspacing='0'>";
                    
                    echo "<tr>
                    <th>Employee Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Salary</th>
                    <th>Department Name</th>
                    </tr>";

                    while ($row = mysqli_fetch_assoc($result)) {

                    echo "<tr>";
                    echo "<td>" . $row['emp_name'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['age'] . "</td>";
                    echo "<td>" . $row['salary'] . "</td>";
                    echo "<td>" . $row['dept_name'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";

            }


            if (isset($_POST["deleteButton"])) {
                
                if (empty($employeeName)) {
                    echo "Employee Name is required.";
                } else {
                    
                $query = "DELETE FROM employees WHERE emp_name = ?";
                $stmt = mysqli_prepare($con, $query);
                
                mysqli_stmt_bind_param($stmt, "s", $employeeName);
                
                if (mysqli_stmt_execute($stmt)) {
                    
                    if (mysqli_stmt_affected_rows($stmt) > 0) {
                        echo "Employee record deleted successfully!";
                    } else {
                        echo "No employee found with that name.";
                    }
                    
                } else {
                    echo "Error: " . mysqli_stmt_error($stmt);
                }
                
                mysqli_stmt_close($stmt);
            
                }
            }

        } 
    

    mysqli_close($con);

    ?>

</body>

</html>