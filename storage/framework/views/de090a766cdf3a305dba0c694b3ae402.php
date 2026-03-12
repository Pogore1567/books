<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <form action="<?php echo e(route('logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
      <button type="submit">Logout</button>
    </form>

    <form action="<?php echo e(route('books.index')); ?>" method="GET">
      <input type="text" name="search_book_name">
      <input type="text" name="search_book_author">
      <input type="number" name="search_book_year">
      <select required type="text" name="search_book_genre">
                <option>Wetenschap</option>
                <option>Drama</option>
                <option>Comedy</option>
                <option>Horror</option>
                <option>Sci-fi</option>
      </select>
      <button type="submit">Zoeken</button>
    </form>

    <a href="<?php echo e(route('books.create')); ?>">Toevoegen</a>

    <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div>
      <a href="<?php echo e(route('books.show', $book->id)); ?>"><?php echo e($book->book_name); ?> - <?php echo e($book->book_author); ?>(<?php echo e($book->book_year); ?>)</a>
     </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


    </body>
</html><?php /**PATH C:\Users\yaril\Books\resources\views/home.blade.php ENDPATH**/ ?>