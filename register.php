<?php
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

	include 'includes/session.php';

	if(isset($_POST['signup'])){
		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$email = $_POST['email'];
		$contact = $_POST['contact']; 
		$address = $_POST['address']; 
		$password = $_POST['password'];
		$repassword = $_POST['repassword'];

		$_SESSION['firstname'] = $firstname;
		$_SESSION['lastname'] = $lastname;
		$_SESSION['email'] = $email;
		$_SESSION['contact'] = $contact;
		$_SESSION['address'] = $address;

		// 1. ReCAPTCHA Logic
		if(!isset($_SESSION['captcha'])){
			$captcha = $_POST['g-recaptcha-response'];
			$secret = '6LevO1IUAAAAAFCCiOHERRXjh3VrHa5oywciMKcw'; 
			
			$verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$captcha);
			$responseData = json_decode($verifyResponse);

			if (!$responseData->success){
				$_SESSION['error'] = 'Please answer recaptcha correctly';
				header('location: signup.php');	
				exit();	
			}	
			else{
				$_SESSION['captcha'] = time() + (10*60);
			}
		}

		if($password != $repassword){
			$_SESSION['error'] = 'Passwords did not match';
			header('location: signup.php');
			exit();
		}
		else{
			$conn = $pdo->open();

			$stmt = $conn->prepare("SELECT COUNT(*) AS numrows FROM users WHERE email=:email");
			$stmt->execute(['email'=>$email]);
			$row = $stmt->fetch();

			if($row['numrows'] > 0){
				$_SESSION['error'] = 'Email already taken';
				header('location: signup.php');
				exit();
			}
			else{
				$now = date('Y-m-d');
				$password_hashed = password_hash($password, PASSWORD_DEFAULT);
				$set='123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
				$code=substr(str_shuffle($set), 0, 12);

				try{
					$stmt = $conn->prepare("INSERT INTO users (email, password, firstname, lastname, contact, address, activate_code, created_on) VALUES (:email, :password, :firstname, :lastname, :contact, :address, :code, :now)");
					$stmt->execute(['email'=>$email, 'password'=>$password_hashed, 'firstname'=>$firstname, 'lastname'=>$lastname, 'contact'=>$contact, 'address'=>$address, 'code'=>$code, 'now'=>$now]);
					$userid = $conn->lastInsertId();

					$message = "
						<h2>Thank you for Registering.</h2>
						<p>Your Account:</p>
						<p>Email: ".$email."</p>
						<p>Password: ".$password."</p>
						<p>Please click the link below to activate your account.</p>
						<a href='http://localhost/ecommerce/activate.php?code=".$code."&user=".$userid."'>Activate Account</a>
					";

					// 2. PHPMailer Logic
					require 'vendor/autoload.php';
					$mail = new PHPMailer(true);
					try {
						$mail->isSMTP();
						$mail->Host       = 'smtp.gmail.com';
						$mail->SMTPAuth   = true;
						$mail->Username   = 'testsourcecodester@gmail.com';
						$mail->Password   = 'mysourcepass'; 
						$mail->SMTPSecure = 'tls'; 
						$mail->Port       = 587; 

						$mail->setFrom('testsourcecodester@gmail.com', 'Ecommerce Admin');
						$mail->addAddress($email);
						$mail->addReplyTo('testsourcecodester@gmail.com');
					
						$mail->isHTML(true);
						$mail->Subject = 'ECommerce Site Sign Up';
						$mail->Body    = $message;

						$mail->send();

						unset($_SESSION['firstname']);
						unset($_SESSION['lastname']);
						unset($_SESSION['email']);
						unset($_SESSION['contact']);
						unset($_SESSION['address']);

						$_SESSION['success'] = 'Account created. Check your email to activate.';
						header('location: signup.php');

					} 
					catch (Exception $e) {
						$_SESSION['error'] = 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo;
						header('location: signup.php');
					}

				}
				catch(PDOException $e){
					$_SESSION['error'] = $e->getMessage();
					header('location: signup.php');
				}

				$pdo->close();
			}
		}
	}
	else{
		$_SESSION['error'] = 'Fill up signup form first';
		header('location: signup.php');
	}
?>