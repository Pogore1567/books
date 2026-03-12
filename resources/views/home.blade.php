<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
      <button type="submit">Logout</button>
    </form>

    <form action="{{ route('books.index') }}" method="GET">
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

    <a href="{{ route('books.create') }}">Toevoegen</a>

    @foreach($books as $book)
      <div>
      <a href="{{ route('books.show', $book->id) }}">{{ $book->book_name}} - {{ $book->book_author}}({{ $book->book_year}})</a>
     </div>
    @endforeach


    </body>
</html>