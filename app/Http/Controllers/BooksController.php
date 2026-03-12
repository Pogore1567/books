<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModelBooks;
use App\Models\ModelReviews;
use App\Http\Controllers\BooksController;

class BooksController extends Controller
{
    public function store(Request $request){

        $validator= $request->validate([
          'book_name'=> 'required|min:2',
          'book_author'=> 'required|min:5',
          'book_year'=> 'required|min:4|max:4',
          'book_genre'=> 'required'
        ]);
        
        ModelBooks::create([
        'book_name'=>$validator['book_name'],
        'book_author'=>$validator['book_author'],
        'book_year'=>$validator['book_year'],
        'book_genre'=>$validator['book_genre']
        ]);
        
        return redirect()->route('books.index');
    }
    
        public function store_review(Request $request){

        $validator= $request->validate([
          'book_id' => 'required|integer|exists:books,id',
          'comment'=> '',
          'rating'=> 'required'
        ]);
        
        ModelReviews::create([
        'book_id' => $validator['book_id'],
        'comment'=>$validator['comment'],
        'rating'=>$validator['rating']
        ]);

        return redirect()->route('books.show', $validator['book_id']);
    }

        public function update_review(Request $request, $id){
         
        $reviews = ModelReviews::findOrFail($id);

        $validator= $request->validate([
          'comment'=> '',
          'rating'=> 'required'
        ]);

        $reviews->update($validator);

        return redirect()->route('books.show', $reviews->book_id);
    }
    

public function update(Request $request, $id){
         
        $book = ModelBooks::findOrFail($id);

        $validator= $request->validate([
          'book_name'=> 'required|min:2',
          'book_author'=> 'required|min:5',
          'book_year'=> 'required|min:4|max:4',
          'book_genre'=> 'required'
        ]);

        $book->update($validator);

        return redirect()->route('books.show', $book->id);
    }
    
    public function create(){

        return view('add_book');
    }

    public function create_review($book_id){

        ModelBooks::findOrFail($book_id);

        return view('add_review', ['book_id' => $book_id]);
    }


    public function destroy($id){
         
        $books = ModelBooks::findOrFail($id);

        $books->delete();

        return view('home');
    }

    public function destroy_reviews($id){
         
        $reviews = ModelReviews::findOrFail($id);
        $book_id = $reviews->book_id;

        $reviews->delete();

        return redirect()->route('books.show', $book_id);
    }

    public function edit($id){

        $book = ModelBooks::findOrFail($id);
        return view('edit_book', compact('book'));
    }

    public function edit_review($id){

        $reviews = ModelReviews::findOrFail($id);
        return view('edit_review', compact('reviews'));
    }

    public function show($id){

        $book = ModelBooks::with('reviews')->findOrFail($id);

        return view('book', compact('book'));

    }


    public function index(Request $request){
        
        
        $search_book_name = $request->input('search_book_name');
        $search_book_author = $request->input('search_book_author');
        $search_book_year = $request->input('search_book_year');
        $search_book_genre = $request->input('search_book_genre');

         $books = ModelBooks::query()

         ->when($search_book_genre, function($query, $search_book_genre){
            
          return $query->where('book_genre', 'like', "%{$search_book_genre}%");
            })

         ->when($search_book_name, function($query, $search_book_name){
            
          return $query->where('book_name', 'like', "%{$search_book_name}%");
            })

         ->when($search_book_author, function($query, $search_book_author){
                
          return  $query->where('book_author', 'like', "%{$search_book_author}%");
            })
             
         ->when($search_book_year, function($query, $search_book_year){
                
          return $query->where('book_year', 'like', "%{$search_book_year}%");
            })->get();

        return view('home', compact('books'));
    }

}
