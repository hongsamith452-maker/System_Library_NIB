<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Borrow;
use illuminate\Support\Facades\Auth;
class AdminController extends Controller
{
    public function index(){
        if (Auth::id()) {

        $user_type = Auth::user()->usertype;

        if ($user_type == 'admin') {
            $user = User::all()->count();
            $book = Book::all()->count();
            $borrow = Borrow::where('status','approved')->count();
            $returned = Borrow::where('status','returned')->count();
            return view('admin.index',compact('user','book','borrow','returned'));
        }

        if ($user_type == 'user') {

            $data = Book::all();

            return view('home.index', compact('data'));
        }
    }

    return redirect()->back();
    }

    public function category_page(){
        $data = Category::all();
        return view('admin.category',compact('data'));
    }

    public function add_category(Request $request){
        $data = new Category;
        $data -> cat_title = $request->category;
        $data->save();
        return redirect()->back()->with('message','Category Added Successfully');
    }

    public function cat_delete($id){
        $data = Category::find($id);
        $data->delete();

        return redirect()->back()->with('message','Category deleted Successfully!');
    }

    public function edit_category($id){
        $data = Category::find($id);
        return view('admin.edit_category',compact('data'));
    }

    public function update_category(Request $request, $id){
        $data = Category::find($id);
        $data->cat_title = $request->cat_name;
        $data->save();

        return redirect('/category_page')->with('message','Category Updated Successfully1');
    }

    public function add_book(){
        $data = Category::all();
        return view('admin.add_book',compact('data'));
    }

    public function store_book(Request $request)
    {
        $request->validate([
            'book_name'   => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',

            'book_img'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author_img'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // PDF File
            'book_file'   => 'nullable|mimes:pdf|max:10240',
        ]);

        $book = new Book;

        $book->title       = $request->book_name;
        $book->author_name = $request->author_name;
        $book->price       = $request->price;
        $book->description = $request->description;
        $book->quantity    = $request->quantity;
        $book->category_id = $request->category_id;

        // Book Image
        if ($request->hasFile('book_img'))
        {
            $book_image = $request->file('book_img');

            $book_image_name = time().'_book.'.$book_image->getClientOriginalExtension();

            $book_image->move(public_path('book'), $book_image_name);

            $book->book_img = $book_image_name;
        }

        // Author Image
        if ($request->hasFile('author_img'))
        {
            $author_image = $request->file('author_img');

            $author_image_name = time().'_author.'.$author_image->getClientOriginalExtension();

            $author_image->move(public_path('author'), $author_image_name);

            $book->author_img = $author_image_name;
        }

        // PDF File
        if ($request->hasFile('book_file'))
        {
            $pdf = $request->file('book_file');

            $pdf_name = time().'_book.'.$pdf->getClientOriginalExtension();

            $pdf->move(public_path('books_pdf'), $pdf_name);

            $book->book_file = $pdf_name;
        }

        $book->save();

        return redirect()->back()
            ->with('message', 'Book Added Successfully');
    }

    public function show_book(){

        $book = Book::all();
        return view('admin.show_book',compact('book'));
    }

    public function book_delete($id){
        $data = Book::find($id);
        $data -> delete();
        return redirect()->back()->with('message','Book Deleted Successfully!');
    }

    public function edit_book($id){
        $data = Book::find($id);
        $category = Category::all();

        return view('admin.edit_book',compact('data','category'));
    }

    public function update_book(Request $request,$id){
        $data = Book::find($id);

        $data -> title = $request -> title;
        $data -> author_name = $request -> author_name;
        $data -> price = $request -> price;
        $data -> quantity = $request -> quantity;
        $data -> description = $request -> description;
        $data->category_id = $request->category_id;

    // Book Image
    if ($request->hasFile('book_img'))
    {
        // Delete old image if exists
        if ($data->book_img && file_exists(public_path('book/' . $data->book_img)))
        {
            unlink(public_path('book/' . $data->book_img));
        }

        $book_image      = $request->file('book_img');
        $book_image_name = time() . '_book.' . $book_image->getClientOriginalExtension();
        $book_image->move(public_path('book'), $book_image_name);
        $data->book_img  = $book_image_name;
    }

    // Author Image
    if ($request->hasFile('author_img'))
    {
        // Delete old image if exists
        if ($data->author_img && file_exists(public_path('author/' . $data->author_img)))
        {
            unlink(public_path('author/' . $data->author_img));
        }

        $author_image      = $request->file('author_img');
        $author_image_name = time() . '_author.' . $author_image->getClientOriginalExtension();
        $author_image->move(public_path('author'), $author_image_name);
        $data->author_img  = $author_image_name;
    }
        $data->save();

        return redirect('/show_book');

    }

    public function borrow_request(){
        $data = Borrow::all();

        return view('admin.borrow_request',compact('data'));
    }

    public function approv_book($id)
    {
        $borrow = Borrow::find($id);

        if (!$borrow) {
            return redirect()->back()->with('message', 'Borrow request not found');
        }

        $borrow->status = 'approved';
        $borrow->save();

        $bookid = $borrow->book_id;

        $book = Book::find($bookid);

        if ($book) {
            $book->quantity = $book->quantity - 1;
            $book->save();
        }

        return redirect()->back()->with('message', 'Request approved');
    }

    public function return_book($id)
    {
        $borrow = Borrow::find($id);

        if (!$borrow) {
            return redirect()->back()->with('message', 'Borrow request not found');
        }

        $borrow->status = 'returned';
        $borrow->save();

        $bookid = $borrow->book_id;

        $book = Book::find($bookid);

        if ($book) {
            $book->quantity = $book->quantity + 1;
            $book->save();
        }

        return redirect()->back()->with('message', 'Request approved');
    }

    public function rejected_book($id){
        $data = Borrow::find($id);
        $data -> status = "rejected";
        $data -> save();

        return redirect()->back();
    }
}
