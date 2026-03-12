<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <form action= "<?php echo e(route('books.update', $book->id)); ?>" method = "POST">

       <?php echo csrf_field(); ?>

      <label>Boek</label>
      <input required type="text" name = "book_name">
      <label>Autuer</label>
      <input required type="text" name = "book_author">
      <label>Jaar</label>
      <input required type="number" name = "book_year">

      <button type="submit">Aanpassen</button>
     </form>

    </body>
<html><?php /**PATH C:\Users\yaril\Books\resources\views/edit_book.blade.php ENDPATH**/ ?>