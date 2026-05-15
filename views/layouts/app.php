<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href='/'>Home</a> | <a href='/about'>About</a> | <a href='/contact'>Contact</a> <?php if (App\Controllers\ProfileController::isAuth()):?> | <a href='/auth/profile'>Profile</a> | <a href='/auth/logout'>Logout</a> <?php else:?> | <a href='/auth/register'>Sign Up</a> | <a href='/auth/login'>Sign In</a><?php endif?>



    {{ content }}

</body>
</html>