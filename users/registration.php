<!DOCTYPE html>
<html>
    <head>
        <title>User Registration</title>
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    </head>
    <body>
        <div>
            <?php
            if(isset($_POST["create"])){
                $first_name = $_POST["firstname"];
                $last_name = $_POST["lastname"];
                $email = $_POST["email"];
                $phonenumber = $_POST["phonenumber"];
                $password = $_POST["passwod"];
            }
            ?>
        </div>
<div>
    <form action="registration.php" method="post">
        <div class="container">

        <div class="row">
            <div class="col-sm-3">
            <h1>Registration</h1>
            <p>Fill up the form with correct values.</p>
            
            <label for="fname"><b>First name</b></label>
            <input type="text" name="firstname" required>

            <label for="lname"><b>Last name</b></label>
            <input type="text" name="lastname" required>
            
            <label for="email"><b>Email id</b></label>
            <input type="email" name="email" required>
            
            <label for="phonenumber"><b>Phone number</b></label>
            <input type="text" name="phonenumber" required>
            
            <label for="password"><b>Password</b></label>
            <input type="password" name="password" required>
        <hr class="mb-3">

            <input class="btn btn-primary" type="submit" name="create" value="Sign Up">
    </div>
        </div>
        </div>
    </form>
    </div>
</div>
    </body>
</html>