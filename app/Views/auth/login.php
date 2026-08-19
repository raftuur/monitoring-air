<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>

<h2>Login Monitoring Air</h2>

<?php if(session()->getFlashdata('error')) : ?>
    <div style="color:red;">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('login') ?>" method="post">

    <label>Username</label><br>

    <input type="text" name="username">

    <br><br>

    <label>Password</label><br>

    <input type="password" name="password">

    <br><br>

    <button type="submit">
        Login
    </button>

</form>

</body>

</html>