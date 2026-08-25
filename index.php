<?php
$host = "localhost";
$dbname = "ortalizdb";
$username = "root";
$password = "";    

$message = "";
$message_type = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);

    if (!empty($first_name) && !empty($last_name) && !empty($email)) {
        try {
            $sql = "INSERT INTO students (first_name, last_name, email) VALUES (:fname, :lname, :email)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':fname' => $first_name,
                ':lname' => $last_name,
                ':email' => $email
            ]);

            $message = "Student successfully added to the database!";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Database Error: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please fill in all fields.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    
    
    <div class="form-box">
        <h1>Add Student</h1>
   
    <form>
        <label>First name</label>
        <input type="text" placeholder="Enter first name" required>
        <br></br>
        <label>Last name</label>
        <input type="text" placeholder="Enter last name" required>
        <br></br>
        <label>Email</label>
        <input type="text" placeholder="Enter email " required>
        <br></br>  
        
        <button type="submit">Submit</button>   

    </form>
    
</body>
</html>

<style>
    body {
        font-family: Georgia, 'Times New Roman', Times, serif;
        background-color: lightblue;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .form-box {
        background-color: white;
        padding: 30px;
        width: 350px;
        border-radius: 10px;
        box-shadow: 0 0 15px gray;
    }
    h1 {
        text-align: center;
        margin-top: 0;
        margin-bottom: 30px;

    }
    label {
        display: block;
        margin-top: 15px;
    }
    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        box-sizing: border-box;
        border: 1px solid gray;
        border-radius: 5px;
    }
    button {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        background-color: blue;
        color:aliceblue;
        border: none;
        border-radius: 5px;
        cursor:pointer;
    }
    button:hover {
            background-color: darkblue;
    }
</style>
