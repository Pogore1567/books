<!DOCTYPE html>
<html>
    <head></head>
    <title>Login</title>

    <body>

      <form action= "<?php echo e(route('login')); ?>" method = "POST">

       <?php echo csrf_field(); ?>

      <label>Email</label>
      <input required type="email" name = "email">
       <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
       <h2 style = "font-size: 14px"><?php echo e($message); ?></h2>
       <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <label>Password</label>
      <input required type="password" name = "password">
       <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
       <h2 style = "font-size: 14px"><?php echo e($message); ?></h2>
       <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <button type= "submit">Login</button>

      </form>

    </body>
</html><?php /**PATH C:\Users\yaril\Books\resources\views/login.blade.php ENDPATH**/ ?>