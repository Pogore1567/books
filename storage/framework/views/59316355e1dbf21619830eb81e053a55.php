<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <form action= "<?php echo e(route('books.store')); ?>" method = "POST">

       <?php echo csrf_field(); ?>

      <label>Boek</label>
      <input required type="text" name = "book_name">
      <label>Autuer</label>
      <input required type="text" name = "book_author">
      <label>Jaar</label>
      <input required type="number" name = "book_year">
      <select required type="text" name="book_genre">
                <option>Wetenschap</option>
                <option>Drama</option>
                <option>Comedy</option>
                <option>Horror</option>
                <option>Sci-fi</option>
      </select>
      <button type="submit">Toevoegen</button>
     </form>

    </body>
<html><?php /**PATH C:\Users\yaril\Books\resources\views/add_book.blade.php ENDPATH**/ ?>