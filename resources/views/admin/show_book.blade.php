<!DOCTYPE html>
<html>
<head>

    @include('admin.css')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <style>

        .page-content{
            background: #f4f6f9;
            min-height: 100vh;
            padding: 25px;
        }

        .book-card{
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .page-title{
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .table-responsive{
            overflow-x: auto;
        }

        .table-modern{
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 15px;
        }

        .table-modern thead{
            background: #4e73df;
            color: white;
        }

        .table-modern th{
            padding: 15px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .table-modern td{
            padding: 15px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #eeeeee;
            color: #333;
        }

        .table-modern tbody tr:hover{
            background: #f8f9fc;
        }

        .book-image{
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
        }

        .description-cell{
            max-width: 250px;
            word-wrap: break-word;
        }

        .btn{
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 500;
        }

        .btn-danger{
            background: #e74a3b;
            border: none;
        }

        .btn-danger:hover{
            background: #d52a1a;
        }

        .btn-info{
            background: #36b9cc;
            border: none;
            color: white;
        }

        .btn-info:hover{
            background: #2c9faf;
        }

        .alert{
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .empty-data{
            padding: 20px;
            color: #777;
            font-size: 16px;
        }

    </style>

</head>

<body>

@include('admin.header')

<div class="d-flex align-items-stretch">

    <!-- Sidebar -->
    @include('admin.sidebar')

    <!-- Page Content -->
    <div class="page-content">

        <div class="container-fluid">

            {{-- Success Message --}}
            @if(session()->has('message'))
                <div class="alert alert-success">
                    {{ session()->get('message') }}

                    <button type="button"
                            class="close"
                            data-dismiss="alert"
                            aria-hidden="true">
                        ×
                    </button>
                </div>
            @endif

            {{-- Error Message --}}
            @if(session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}

                    <button type="button"
                            class="close"
                            data-dismiss="alert"
                            aria-hidden="true">
                        ×
                    </button>
                </div>
            @endif

            <div class="book-card">

                <h2 class="page-title">
                    📚 Book Management
                </h2>

                <div class="table-responsive">

                    <table class="table-modern">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Author Image</th>
                                <th>Book Image</th>
                                <th>Delete</th>
                                <th>Update</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($book as $item)

                            <tr>

                                <td>{{ $item->id }}</td>

                                <td>{{ $item->title }}</td>

                                <td>{{ $item->author_name }}</td>

                                <td>${{ $item->price }}</td>

                                <td>{{ $item->quantity }}</td>

                                <td class="description-cell">
                                    {{ $item->description }}
                                </td>

                                <td>
                                    {{ $item->category?->cat_title }}
                                </td>

                                <td>
                                    <img
                                        src="{{ asset('author/'.$item->author_img) }}"
                                        alt="Author"
                                        class="book-image">
                                </td>

                                <td>
                                    <img
                                        src="{{ asset('book/'.$item->book_img) }}"
                                        alt="Book"
                                        class="book-image">
                                </td>

                                <td>
                                    <a href="{{ url('book_delete',$item->id) }}"
                                       onclick="confirmation(event)"
                                       class="btn btn-danger">
                                        Delete
                                    </a>
                                </td>

                                <td>
                                    <a href="{{ url('edit_book',$item->id) }}"
                                       class="btn btn-info">
                                        Edit
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="empty-data">
                                    No books available.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@include('admin.footer')

<script>

function confirmation(ev)
{
    ev.preventDefault();

    var urlToRedirect = ev.currentTarget.getAttribute('href');

    swal({
        title: "Are you sure?",
        text: "This book will be permanently deleted!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })

    .then((willDelete) => {

        if (willDelete)
        {
            window.location.href = urlToRedirect;
        }

    });
}

</script>

</body>
</html>
