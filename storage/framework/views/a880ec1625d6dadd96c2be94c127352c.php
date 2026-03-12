<!DOCTYPE html>
<html>
    <head></head>
    <title>Registration</title>

    <body>

      <form action= "<?php echo e(route('users.registration')); ?>" method = "POST">

       <?php echo csrf_field(); ?>

      <label>Name</label>
      <input required type="text" name = "username">
      <label>Email</label>
      <input required type="email" name = "email">
      <label>Password</label>
      <input required type="password" name = "password">
      <button type= "submit">Registration</button>

      </form>

    </body>
<html><?php /**PATH C:\Users\yaril\Books\resources\views/registration.blade.php ENDPATH**/ ?>