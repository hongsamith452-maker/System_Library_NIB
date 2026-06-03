<!DOCTYPE html>
<html>
<head>

    @include('admin.css')

    <style>

        body{
            background:#f4f6f9;
        }

        .history-card{
            max-width:1000px;
            margin:30px auto;
            background:#fff;
            border-radius:15px;
            padding:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        }

        .page-title{
            font-size:26px;
            font-weight:700;
            color:#2c3e50;
            margin-bottom:20px;
            text-align:center;
        }

        .book-img{
            width:50px;
            height:70px;
            object-fit:cover;
            border-radius:8px;
            border:1px solid #ddd;
        }

        .table{
            margin-bottom:0;
        }

        .table th{
            font-size:14px;
            padding:12px;
            text-align:center;
            white-space:nowrap;
        }

        .table td{
            font-size:14px;
            padding:12px;
            vertical-align:middle;
            text-align:center;
        }

        .badge-status{
            padding:6px 12px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
        }

        .approved{
            background:#d1fae5;
            color:#065f46;
        }

        .returned{
            background:#dbeafe;
            color:#1e40af;
        }

        .applied{
            background:#ffedd5;
            color:#c2410c;
        }

        .btn-sm{
            border-radius:8px;
            padding:6px 12px;
            font-size:12px;
        }

        .not-allowed{
            color:#6c757d;
            font-size:13px;
            font-weight:600;
        }

        .table-responsive{
            overflow-x:auto;
        }

    </style>

</head>

<body>

@include('admin.header')

<div class="container">

    <div class="history-card">

        @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}

                <button type="button"
                        class="close"
                        data-dismiss="alert">
                    ×
                </button>
            </div>
        @endif

        <h2 class="page-title">
            📚 My Borrow History
        </h2>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>Book</th>
                        <th>Author</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($data as $borrow)

                    <tr>

                        <td>
                            {{ $borrow->book->title ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $borrow->book->author_name ?? 'N/A' }}
                        </td>

                        <td>

                            @if(isset($borrow->book))

                                <img
                                    src="{{ asset('book/'.$borrow->book->book_img) }}"
                                    class="book-img"
                                    alt="Book">

                            @endif

                        </td>

                        <td>

                            @if($borrow->status == 'approved')

                                <span class="badge-status approved">
                                    Approved
                                </span>

                            @elseif($borrow->status == 'returned')

                                <span class="badge-status returned">
                                    Returned
                                </span>

                            @else

                                <span class="badge-status applied">
                                    Applied
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $borrow->created_at->format('d M Y') }}
                        </td>

                        <td>

                            @if(strtolower($borrow->status) == 'applied')

                                <a href="{{ url('cancel_reg', $borrow->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Cancel
                                </a>

                            @else

                                <span class="not-allowed">
                                    Not Allowed
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">
                            No borrow history found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
