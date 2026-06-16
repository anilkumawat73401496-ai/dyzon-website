<?php

$conn = new mysqli("localhost", "root", "", "testdb");

$message = "";

if(isset($_POST['btn']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $number = $_POST['number'];

    $sql = "INSERT INTO data(username, email, password, number)
            VALUES('$username', '$email', '$password', '$number')";
 
    if($conn->query($sql) === TRUE)
    {
        $message = "Account Created Successfully!";
    }
    else
    {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign Up</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    width:100%;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background-image:linear-gradient(to right,#00F7EB,#5100FF);
    font-family:Arial,sans-serif;
}

.container{
    width:350px;
}

.container form{
    background-image:linear-gradient(to left,#00F7EB,#5100FF);
    padding:20px;
    border-radius:10px;
}

h1{
    text-align:center;
    margin-bottom:20px;
    color:white;
}

input{
    width:100%;
    height:45px;
    border:none;
    border-radius:10px;
    padding-left:10px;
    margin-bottom:15px;
}

#btn{
    background-image:linear-gradient(to right,#00ced1,#6495ed);
    cursor:pointer;
    color:white;
    font-weight:bold;
}

#btn:hover{
    background-image:linear-gradient(to left,#00F7EB,#5100FF);
}

.message{
    text-align:center;
    color:white;
    margin-bottom:15px;
    font-weight:bold;
}

.login-btn{
    background:#00F7EB;
    border:none;
    padding:8px 15px;
    border-radius:5px;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="container">

<form method="POST">

<h1>Sign Up</h1>

<?php
if(!empty($message))
{
    echo "<div class='message'>$message</div>";
}
?>

<input type="text" name="username" placeholder="name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>


<input type="tel" name="number" placeholder="Enter Mobile Number" required>

<input type="submit" name="btn" id="btn" value="Create Account">

<br><br>

<label style="color:white;">
I agree all statements in Terms of Service
</label>

<br><br>

<label style="color:white;">
Have already an account?
</label>

<button type="button" class="login-btn"
onclick="window.location.href='login.php'">
Login
</button>

</form>

</div>

</body>
</html>