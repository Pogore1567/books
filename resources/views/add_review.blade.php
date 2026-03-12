<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <form action="{{ route('reviews.store')  }}" method="POST">

       @csrf
       <input type="hidden" name="book_id" value="{{ $book_id }}">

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
<html>