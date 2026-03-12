<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <form action="<?php echo e(route('reviews.store')); ?>" method="POST">

       <?php echo csrf_field(); ?>
       <input type="hidden" name="book_id" value="<?php echo e($book_id); ?>">

      <label>Rating</label>
      <select required type="text" name="rating">
                <option>1</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
      </select>
      <label>Commentaar</label>
      <input required type="text" name="comment">
      <button type="submit">Reageren</button>
     </form>

    </body>
<html><?php /**PATH C:\Users\yaril\Books\resources\views/add_review.blade.php ENDPATH**/ ?>