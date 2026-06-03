<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')
   <style type="text/css">
    body{
        background:#f4f7fe;
    }

    .book-container{
        width: 850px;
        margin: 40px auto;
    }

    .book-card{
        background: #ffffff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .book-title{
        text-align: center;
        font-size: 32px;
        font-weight: bold;
        color: #4e73df;
        margin-bottom: 35px;
    }

    .input-group-custom{
        margin-bottom: 22px;
    }

    .input-group-custom label{
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        color: #444;
    }

    .input-group-custom input,
    .input-group-custom textarea{
        width: 100%;
        border: 1px solid #dcdcdc;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 15px;
        transition: 0.3s;
        background: #f9fbff;
    }

    .input-group-custom input:focus,
    .input-group-custom textarea:focus{
        border-color: #4e73df;
        box-shadow: 0 0 10px rgba(78,115,223,0.2);
        outline: none;
        background: #fff;
    }

    .custom-file{
        background: #f9fbff;
        padding: 10px;
        border-radius: 12px;
    }

    .submit-btn{
        width: 100%;
        background: linear-gradient(135deg,#4e73df,#224abe);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 12px;
        font-size: 17px;
        font-weight: bold;
        transition: 0.3s;
    }

    .submit-btn:hover{
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(78,115,223,0.3);
    }

    .row-flex{
        display: flex;
        gap: 20px;
    }

    .row-flex .input-group-custom{
        width: 100%;
    }

    @media(max-width:768px){
        .book-container{
            width: 95%;
        }

        .row-flex{
            flex-direction: column;
            gap: 0;
        }
    }
   </style>
  </head>
  <body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
    <div class="page-content">
    <div class="page-header">

        <div class="book-container">

            <div class="book-card">

                <h1 class="book-title">
                    Add New Book
                </h1>

                <form action="{{url('store_book')}}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="row-flex">

                        <div class="input-group-custom">
                            <label>Book Title</label>
                            <input type="text"
                                   name="book_name"
                                   placeholder="Enter Book Title">
                        </div>

                        <div class="input-group-custom">
                            <label>Author Name</label>
                            <input type="text"
                                   name="author_name"
                                   placeholder="Enter Author Name">
                        </div>

                    </div>

                    <div class="row-flex">

                        <div class="input-group-custom">
                            <label>Price</label>
                            <input type="text"
                                   name="price"
                                   placeholder="Enter Price">
                        </div>

                        <div class="input-group-custom">
                            <label>Quantity</label>
                            <input type="number"
                                   name="quantity"
                                   placeholder="Enter Quantity">
                        </div>

                    </div>

                    <div class="row-flex">

                        <div class="input-group-custom">
                            <label>Book Image</label>
                            <div class="custom-file">
                                <input type="file" name="book_img">
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label>Author Image</label>
                            <div class="custom-file">
                                <input type="file" name="author_img">
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label>File PDF</label>
                            <div class="custom-file">
                                <input type="file" name="book_file" accept=".pdf">
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label>Category</label>
                            <div class="custom-file">
                                <select name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($data as $category)
                                        <option value="{{ $category->id }}">{{ $category->cat_title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="input-group-custom">
                        <label>Description</label>

                        <textarea name="description"
                                  rows="5"
                                  placeholder="Write something about the book..."></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        Add Book
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

       <!-- footer -->
       @include('admin.footer')
  </body>
</html>