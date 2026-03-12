<!DOCTYPE html>
<html>
    <head></head>
    <title></title>

    <body>

      <p>Boek: {{ $book->book_name}}</p>
      <p>Author: {{ $book->book_author}}</p>
      <p>Jaar: {{ $book->book_year}}</p>
      <p>Genre: {{ $book->book_genre}}</p>

       <a href ="{{ route('books.edit', $book->id) }}">Aanpassen</a>
       <a href="{{ route('reviews.create', $book->id) }}">Reviewen</a>
       <p>Commentaren</p>

           @foreach($book->reviews as $review)
      
           <div>
       <p>{{ $review->rating}} 
       <p>{{ $review->comment}}</p>
          </div>
       <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Verwijderen</button>
       </form>
       
       <a href="{{ route('reviews.edit', $review->id) }}">Aanpassen</a> 
      
           @endforeach

    </body>
</html>