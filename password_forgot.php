<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition login-page">
<div class="login-box">
    <?php
      if(isset($_SESSION['error'])){
        echo "
          <div class='callout callout-danger text-center'>
            <p>".$_SESSION['error']."</p> 
          </div>
        ";
        unset($_SESSION['error']);
      }
      if(isset($_SESSION['success'])){
        echo "
          <div class='callout callout-success text-center'>
            <p>".$_SESSION['success']."</p> 
          </div>
        ";
        unset($_SESSION['success']);
      }
    ?>
    <div class="login-box-body" style="border-radius: 10px;">
        <p class="login-box-msg">Reset your password</p>

        <form action="reset.php" method="POST">
            <div class="form-group has-feedback">
                <input type="email" class="form-control" name="email" placeholder="Enter your Registered Email" required>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>

            <hr>

            <div class="form-group has-feedback">
                <input type="password" class="form-control" name="password" placeholder="New Password" required>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" name="repassword" placeholder="Confirm New Password" required>
                <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-success btn-block btn-flat" name="direct_reset">
                        <i class="fa fa-refresh"></i> UPDATE PASSWORD
                    </button>
                </div>
            </div>
        </form>
        <br>
        <a href="login.php">I remembered my password</a><br>
        <a href="index.php"><i class="fa fa-home"></i> Home</a>
    </div>
</div>
<?php include 'includes/scripts.php' ?>
</body>
</html>