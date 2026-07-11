<?php
	include 'includes/session.php';
	$conn = $pdo->open();

	if(isset($_POST['login'])){
		
		$email = $_POST['email'];
		$password = $_POST['password'];

		try{
			$stmt = $conn->prepare("SELECT *, COUNT(*) AS numrows FROM users WHERE email = :email");
			$stmt->execute(['email'=>$email]);
			$row = $stmt->fetch();

			if($row['numrows'] > 0){
				// REMOVED: if($row['status']) check to allow unactivated users to login
				if(password_verify($password, $row['password'])){
					
					$_SESSION['id'] = $row['id'];
					$_SESSION['logged_in'] = 1;
					$_SESSION['category'] = $row['type'];
					
					if($row['type']){
						$_SESSION['admin'] = $row['id'];
						header('location: admin/home.php');
					}
					else{
						$_SESSION['user'] = $row['id'];
						header('location: index.php'); // Or mavuno_tips_view.php
					}
					exit();
				}
				else{
					$_SESSION['error'] = 'Incorrect Password';
				}
			}
			else{
				$_SESSION['error'] = 'Email not found';
			}
		}
		catch(PDOException $e){
			$_SESSION['error'] = "Connection error: " . $e->getMessage();
		}
	}
	else{
		$_SESSION['error'] = 'Input login credentials first';
	}

	$pdo->close();
	header('location: login.php');
	exit();
?>