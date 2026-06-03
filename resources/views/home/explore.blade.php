<!DOCTYPE html>
<html>
  <head> 
    <base href="/public">
   @include('admin.css')
  </head>
  <body>
    @include('admin.header')
      <!-- Sidebar Navigation-->
        <style>
  .currently-market{
    padding:80px 0;
    background:#000;
}

.modern-book-card{
    display:flex;
    background:#fff;
    border-radius:24px;
    overflow:hidden;
    padding:20px;
    gap:20px;
    height:100%;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:all .3s ease;
}

.modern-book-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

.book-cover{
    width:200px;
    flex-shrink:0;
}

.book-cover img{
    width:100%;
    height:280px;
    object-fit:cover;
    border-radius:18px;
}

.book-content{
    flex:1;
}

.book-content h4{
    font-size:24px;
    font-weight:700;
    margin-bottom:15px;
    color:#222;
}

.author-info{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:20px;
}

.author-info img{
    width:55px;
    height:55px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #eee;
}

.author-info small{
    color:#999;
    display:block;
    font-size:12px;
}

.author-info h6{
    margin:0;
    font-size:16px;
    font-weight:600;
}

.book-stats{
    display:flex;
    gap:15px;
    margin-bottom:20px;
}

.stat-box{
    flex:1;
    background:#f5f7ff;
    border-radius:12px;
    padding:15px;
    text-align:center;
}

.stat-box span{
    display:block;
    color:#777;
    font-size:13px;
}

.stat-box strong{
    display:block;
    margin-top:5px;
    color:#333;
    font-size:20px;
}

.book-desc{
    color:#666;
    line-height:1.7;
    margin-bottom:25px;
}

.details-btn{
    display:inline-block;
    padding:12px 28px;
    background:#6c63ff;
    color:white;
    border-radius:50px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.details-btn:hover{
    background:#564df0;
    color:white;
}

.filters ul{
    display:flex;
    justify-content:end;
    gap:10px;
    list-style:none;
    padding:0;
}

.filters li{
    padding:10px 20px;
    border-radius:30px;
    background:#fff;
    cursor:pointer;
    box-shadow:0 3px 10px rgba(0,0,0,.05);
}

.filters li.active{
    background:#6c63ff;
    color:white;
}

@media(max-width:768px){

    .modern-book-card{
        flex-direction:column;
    }

    .book-cover{
        width:100%;
    }

    .book-cover img{
        width:100%;
        height:320px;
    }

    .filters ul{
        justify-content:start;
        margin-top:20px;
    }
}
</style>

<div class="currently-market">
    <div class="container">

        <div class="row mb-5">
            <div class="col-lg-6">
                <div class="section-heading">
                    <div class="line-dec"></div>
                    <h2><em>Books</em> Available In Library</h2>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="filters">
                    <ul>
                        <li class="active">All Books</li>
                        @foreach($category as $category)
                        <a href="{{url('cat_search',$category->id)}}">{{$category -> cat_title}}</a>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="row">
                <form action="{{url('search')}}" method="GET">
                    @csrf
                    <div class="col-md-8">
                        <input type="search" class="form-cnontrol" name="search" placeholder="search for book">
                    </div>
                    <div class="col-md-4">
                        <input type="submit" class="btn btn-primary" value="search">
                    </div>
                </form>
            </div>


        </div>

        @if(session()->has('message'))
          <div class="alert alert-success">
            <button class="close" data-bs-dismiss="alert" type="button" arai-hidden="true">x</button>
            {{session()->get('message')}}
          </div>
          @endif

        <div class="row">

            @foreach($data as $book)
            <div class="col-lg-6 mb-4">

                <div class="modern-book-card">

                    <div class="book-cover">
                        <img src="{{ asset('book/' . $book->book_img) }}"
                             alt="{{ $book->title }}">
                    </div>

                    <div class="book-content">

                        <h4>{{ $book->title }}</h4>

                        <div class="author-info">
                            <img src="{{ asset('author/' . $book->author_img) }}"
                                 alt="{{ $book->author_name }}">

                            <div>
                                <small>Author</small>
                                <h6>{{ $book->author_name }}</h6>
                            </div>
                        </div>

                        <div class="book-stats">

                            <div class="stat-box">
                                <span>Available</span>
                                <strong>{{ $book->quantity }}</strong>
                            </div>

                            <div class="stat-box">
                                <span>Price</span>
                                <strong>${{ $book->price }}</strong>
                            </div>

                        </div>

                        <p class="book-desc">
                            {{ \Illuminate\Support\Str::limit($book->description, 120) }}
                        </p>

                        <a href="#" class="details-btn">
                            View Details
                        </a>  

                        <a href="{{ url('borrow_books', $book->id) }}" class="details-btn">
                            Apply to Borrow
                        </a>

                    </div>

                </div>

            </div>
            @endforeach

        </div>

    </div>
</div>
       <!-- footer -->
       @include('admin.footer')
  </body>
</html>