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
        
        <label for="employeeID">Employee ID</label>
        <input type="number" id="employeeID" name="employeeID" /> <br>

        <label for="employeeName">Employee Name</label>
        <input type="text" id="employeeName" name="employeeName" /> <br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" /> <br>

        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" /> <br>

        <label for="salary">Salary</label>
        <input type="number" id="salary" name="salary" /> <br>

        <label for="departmentID">Department ID</label>
        <input type="number" id="departmentID" name="departmentID" /> <br>

        <label for="departmentName">Department Name</label>
        <select name="departmentName" id="departmentName" > 
            <option value="">Select</option>
            <option value="3" >Administration</option>
            <option value="1" >Information Technology</option>
            <option value="2" >Research and Development</option>
            <option value="4" >Legal and Compliance</option>
            <option value="5" >Customer Service</option>
            <option value="6" >Operations</option>
            <option value="7" >Marketing</option>
            <option value="8" >Human Resources</option>
            <option value="9" >Finance and Accounting</option>
            <option value="10" >Sales</option>
        </select>  <br>
        
        

        <button type="submit" name="addButton">Add Data</button>
        <br>
        <button type="submit" name="deleteButton">Delete Data</button>
        <button type="submit" name="displayButton">Display Data</button>

        

    </form>


    <?php 

        $con = mysqli_connect('localhost', 'root', 'TejuPeju913$$', 'company_db', '3307');
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $employeeID = $_POST["employeeID"];
            $employeeName = $_POST["employeeName"];
            $phone = $_POST["phone"];
            $salary = $_POST["salary"];
            $departmentID = $_POST["departmentID"];
            $departmentName = $_POST["departmentName"];
            $email = $_POST["email"];


            if (isset($_POST["addButton"])) {
                
                if (empty($employeeID)) {
                    echo "Employee ID is required.";
                } elseif (empty($employeeName)) {
                    echo "Name is required.";
                } elseif (empty($phone)) {
                    echo "Phone Number is required.";
                } elseif (empty($email)) {
                    echo "Email is required.";
                } elseif (empty($salary)) {
                    echo "Salary is required.";
                } elseif (empty($departmentID)) {
                    echo "Department ID is required.";
                } elseif (empty($departmentName)) {
                    echo "Department Name is required.";
                } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
                    echo "Phone number must contain exactly 10 digits.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo "Invalid email";
                } else {
                    $query = "INSERT INTO employees (emp_id, emp_name, email, phone, dept_id, salary) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($con, $query);
                    
                    mysqli_stmt_bind_param(
                        $stmt,
                        "isssid",
                        $employeeID,
                        $employeeName,
                        $email,
                        $phone,
                        $departmentID,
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
                $query = "SELECT e.emp_id, e.emp_name, e.email, e.phone, e.salary, e.dept_id, d.dept_name FROM employees e JOIN departments d ON e.dept_id = d.dept_id";
                $result = mysqli_query($con, $query);

                if (!$result) {
                    die("Error: " . mysqli_error($con));
                }


                    echo "<br><br>";
                    
                    echo "<table border='1' align='center' cellpadding='10' cellspacing='0'>";
                    
                    echo "<tr>
                    
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Salary</th>
                    <th>Department ID</th>
                    <th>Department Name</th>
                    </tr>";

                    while ($row = mysqli_fetch_assoc($result)) {

                    echo "<tr>";

                    echo "<td>" . $row['emp_id'] . "</td>";
                    echo "<td>" . $row['emp_name'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['salary'] . "</td>";
                    echo "<td>" . $row['dept_id'] . "</td>";
                    echo "<td>" . $row['dept_name'] . "</td>";

                    echo "</tr>";
                }

                echo "</table>";

            }


            if (isset($_POST["deleteButton"])) {
                
                if (empty($employeeID)) {
                    echo "Employee ID is required.";
                } else {
                    
                $query = "DELETE FROM employees WHERE emp_id = ?";
                $stmt = mysqli_prepare($con, $query);
                
                mysqli_stmt_bind_param($stmt, "i", $employeeID);
                
                if (mysqli_stmt_execute($stmt)) {
                    
                    if (mysqli_stmt_affected_rows($stmt) > 0) {
                        echo "Employee record deleted successfully!";
                    } else {
                        echo "No employee found with that ID.";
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