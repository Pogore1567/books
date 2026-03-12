<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <p>Boek: <?php echo e($book->book_name); ?></p>
      <p>Author: <?php echo e($book->book_author); ?></p>
      <p>Jaar: <?php echo e($book->book_year); ?></p>
      <p>Genre: <?php echo e($book->book_genre); ?></p>

       <a href ="<?php echo e(route('books.edit', $book->id)); ?>">Aanpassen</a>
       <a href="<?php echo e(route('reviews.create', $book->id)); ?>">Reviewen</a>
       <p>Commentaren</p>

           <?php $__currentLoopData = $book->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      
           <div>
       <p><?php echo e($review->rating); ?> 
       <p><?php echo e($review->comment); ?></p>
          </div>
       <form action="<?php echo e(route('reviews.destroy', $review->id)); ?>" method="POST" style="display:inline;">
            <?php echo csrf_field(); ?>
            <button type="submit">Verwijderen</button>
       </form>
       
       <a href="<?php echo e(route('reviews.edit', $review->id)); ?>">Aanpassen</a> 
      
           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </body>
</html><?php /**PATH C:\Users\yaril\Books\resources\views/book.blade.php ENDPATH**/ ?>