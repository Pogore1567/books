<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <form action="<?php echo e(route('reviews.update', $reviews->id)); ?>" method="POST">

       <?php echo csrf_field(); ?>

      <label>Rating</label>
      <select required type="text" name = "rating">
                <option>1</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
      </select>
      <label>Commentaar</label>
      <input required type="text" name = "comment">
      <button type="submit">Reageren</button>
     </form>

    </body>
<html><?php /**PATH C:\Users\yaril\Books\resources\views/edit_review.blade.php ENDPATH**/ ?>