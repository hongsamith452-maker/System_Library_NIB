<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class HomeController extends Controller
{
    public function index(){
        $data = Book::all();
        return view('home.index',compact('data'));
    }

    public function borrow_books($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return redirect()->back()->with('message', 'Book not found');
        }

        if ($book->quantity < 1) {
            return redirect()->back()->with('message', 'Not enough books available');
        }

        if (!Auth::check()) {
            return redirect('/login');
        }

        $borrow = new Borrow();

        $borrow->book_id = $book->id;
        $borrow->user_id = Auth::id();
        $borrow->status = 'Applied';

        $borrow->save();

        return redirect()->back()->with('message', 'A requst is is send to admin to borrow this book');
    }

    public function book_history()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userid = Auth::id();

        $data = Borrow::where('user_id', $userid)->get();

        return view('home.book_history', compact('data'));
    }

    public function cancel_reg($id){
        $data = Borrow::find($id);
        $data->delete();
        return redirect()->back()->with('message','Book Borrow Request canceled successfully!');
    }

    public function explore(){
        $data = Book::all();

    return view('home.explore',compact('data'));
    }

    public function search(Request $request){
        $category = Category::all();

        $search = $request -> search;
        $data = Book::where('title','Like','%'.$search.'%')->orWhere('author_name','Like','%'.$search.'%')->get();

        return view('home.explore',compact('data','category'));
    }

    public function cat_search($id){
        $category = Category::all();
        $data = Book::where('category_id',$id)->get();
        return view('home.explore',compact('data','category'));
    }

}
