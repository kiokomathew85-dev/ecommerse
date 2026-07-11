<?php
    // FIX: Using ../ to reach the root includes folder
    include '../includes/conn.php';
    session_start();

    // Ensure the database connection is available
    if(!isset($pdo)){
        die("Connection variable 'pdo' not found. Check includes/conn.php path.");
    }

    $conn = $pdo->open();

    if(isset($_POST['login'])){
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        try{
            // 1. Fetch the user by email
            $stmt = $conn->prepare("SELECT *, COUNT(*) AS numrows FROM users WHERE email = :email");
            $stmt->execute(['email'=>$email]);
            $row = $stmt->fetch();

            if($row['numrows'] > 0){
                // 2. Verify account type (1 = Admin)
                if($row['type'] == 1){
                    
                    // 3. Verify Password (checks both Hashed and Plain Text)
                    if(password_verify($password, $row['password']) || $password === $row['password']){
                        
                        // Security: Prevent session fixation
                        session_regenerate_id(true);
                        
                        // Set the session variable
                        $_SESSION['admin'] = $row['id'];
                        
                        // Redirect to dashboard
                        header('location: home.php');
                        exit();
                    }
                    else{
                        $_SESSION['error'] = 'Incorrect Password.';
                    }
                }
                else{
                    $_SESSION['error'] = 'Access Denied. This account is not an administrator.';
                }
            }
            else{
                $_SESSION['error'] = 'Admin email not found.';
            }
        }
        catch(PDOException $e){
            $_SESSION['error'] = "Database Error: " . $e->getMessage();
        }
    }
    else{
        $_SESSION['error'] = 'Please provide login credentials.';
    }

    // Close connection and redirect if login fails
    $pdo->close();
    header('location: login.php');
    exit();
?>