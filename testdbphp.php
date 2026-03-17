<!DOCTYPE html>
<html>
<head>
    <title>Northland Analytics PHP/MySQL Test Page</title>
</head>
<body>

<h1>Northland Analytics PHP/MySQL Test Page</h1>
<p>Database Records Found</p>

<?php

//this is the php object oriented style of creating a mysql connection
$conn = new mysqli('localhost', 'rnur', 'abc123', 'employees' );

//check for connection success
if ($conn->connect_error) {
    die("MySQL Connection Failed: " . $conn->connect_error);
}

echo "MySQL Connection Succeeded<br><br>";

//based on using the GET attribute
$lastname = $_GET['lastname'] ?? 'Weedman';

$sql = "SELECT first_name, last_name, hire_date FROM employees WHERE last_name = '$lastname'";

$result = $conn->query($sql);

if ($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "Employee: " . $row["first_name"] . " " . $row["last_name"] . " - Hire Date: " . $row["hire_date"] . "<br>";
    }
} else {
    echo "No Records Found";
}

$conn->close();

?>

<br><br>
For more information on connecting PHP to MySQL click here:
<a href="https://www.php.net/manual/en/book.mysqli.php">mysqli</a>

</body>
</html>
