<!DOCTYPE html>
<html>
<head>

    @include('admin.css')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <style>

        .page-content{
            background: #f4f6f9;
            min-height: 100vh;
            padding: 30px;
        }

        .card-box{
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .cat_label{
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
            text-align: center;
        }

        .category-form{
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .category-form label{
            font-size: 16px;
            font-weight: 600;
            color: #555;
        }

        .category-form input[type="text"]{
            width: 320px;
            height: 45px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 0 15px;
            outline: none;
            transition: 0.3s;
        }

        .category-form input[type="text"]:focus{
            border-color: #4e73df;
            box-shadow: 0 0 10px rgba(78,115,223,.2);
        }

        .btn-primary{
            border-radius: 10px;
            padding: 10px 20px;
        }

        .table-modern{
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 12px;
        }

        .table-modern thead{
            background: #4e73df;
            color: white;
        }

        .table-modern th{
            padding: 15px;
            text-align: center;
            font-weight: 600;
        }

        .table-modern td{
            padding: 15px;
            text-align: center;
            background: white;
            color: #333;
            border-bottom: 1px solid #eee;
        }

        .table-modern tr:hover td{
            background: #f8f9fc;
        }

        .btn-info,
        .btn-danger{
            border-radius: 8px;
            padding: 8px 15px;
        }

        .alert{
            border-radius: 10px;
        }

        .action-buttons a{
            margin: 0 3px;
        }

    </style>

</head>
<body>

@include('admin.header')

<div class="d-flex align-items-stretch">

    @include('admin.sidebar')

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

            {{-- Add Category Card --}}
            <div class="card-box">

                <h1 class="cat_label">
                    📚 Category Management
                </h1>

                <form action="{{ url('add_category') }}"
                      method="POST"
                      class="category-form">

                    @csrf

                    <label>Category Name</label>

                    <input type="text"
                           name="category"
                           placeholder="Enter category name"
                           required>

                    <input type="submit"
                           value="Add Category"
                           class="btn btn-primary">

                </form>

            </div>

            {{-- Category Table --}}
            <div class="card-box">

                <table class="table-modern">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th width="250">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($data as $category)

                        <tr>

                            <td>{{ $category->id }}</td>

                            <td>{{ $category->cat_title }}</td>

                            <td class="action-buttons">

                                <a href="{{ url('edit_category', $category->id) }}"
                                   class="btn btn-info">
                                    Edit
                                </a>

                                <a href="{{ url('cat_delete', $category->id) }}"
                                   onclick="confirmation(event)"
                                   class="btn btn-danger">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3">
                                No categories found
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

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
        text: "This category will be permanently deleted!",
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

