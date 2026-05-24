<?php

session_start();

require_once 'classes/User.php';

if(isset($_POST['login'])){

    $user = new User();

    $user->setUsername($_POST['username']);
    $user->setPassword($_POST['password']);

    if($user->login()){

        $_SESSION['login'] = true;

        header("Location: index.php");
        exit;

    }else{

        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login - Studify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body">

                    <h2 class="text-center text-primary">
                        🎓 STUDIFY
                    </h2>

                    <p class="text-center text-muted">
                        Academic Management System
                    </p>

                    <?php if(isset($error)){ ?>

                    <div class="alert alert-danger">

                        <?= $error ?>

                    </div>

                    <?php } ?>

                    <form method="POST">

                        <input
                            type="text"
                            name="username"
                            class="form-control mb-3"
                            placeholder="Username"
                            required
                        >

                        <input
                            type="password"
                            name="password"
                            class="form-control mb-3"
                            placeholder="Password"
                            required
                        >

                        <button
                            class="btn btn-primary w-100"
                            name="login"
                        >
                            Login
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>