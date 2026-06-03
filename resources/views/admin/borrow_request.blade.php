<!DOCTYPE html>
<html>
<head>

    @include('admin.css')

    <style>

        .page-content{
            background: #f4f6f9;
            min-height: 100vh;
            padding: 25px;
        }

        .request-card{
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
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

        .modern-table{
            width: 100%;
            border-collapse: collapse;
        }

        .modern-table thead{
            background: #4e73df;
            color: white;
        }

        .modern-table th{
            padding: 15px;
            text-align: center;
            font-size: 14px;
            white-space: nowrap;
        }

        .modern-table td{
            padding: 15px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #eee;
        }

        .modern-table tbody tr:hover{
            background: #f8f9fc;
        }

        .book-image{
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
        }

        .status-approved{
            background: #d1fae5;
            color: #065f46;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-rejected{
            background: #fee2e2;
            color: #991b1b;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-returned{
            background: #fef3c7;
            color: #92400e;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-pending{
            background: #dbeafe;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .btn{
            border-radius: 10px;
            margin: 2px;
            padding: 8px 14px;
            font-size: 13px;
        }

        .action-buttons{
            min-width: 220px;
        }

        .empty-row{
            padding: 20px;
            color: #777;
        }

    </style>

</head>

<body>

@include('admin.header')

<div class="d-flex align-items-stretch">

    @include('admin.sidebar')

    <div class="page-content">

        <div class="container-fluid">

            <div class="request-card">

                <h2 class="page-title">
                    📚 Borrow Requests
                </h2>

                <div class="table-responsive">

                    <table class="modern-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Book Title</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Book Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($data as $request)

                            <tr>

                                <td>{{ $request->id }}</td>

                                <td>{{ $request->user->name }}</td>

                                <td>{{ $request->user->email }}</td>

                                <td>{{ $request->user->phone }}</td>

                                <td>{{ $request->book->title }}</td>

                                <td>{{ $request->book->quantity }}</td>

                                <td>

                                    @if($request->status == 'approved')
                                        <span class="status-approved">
                                            Approved
                                        </span>

                                    @elseif($request->status == 'rejected')
                                        <span class="status-rejected">
                                            Rejected
                                        </span>

                                    @elseif($request->status == 'returned')
                                        <span class="status-returned">
                                            Returned
                                        </span>

                                    @else
                                        <span class="status-pending">
                                            Pending
                                        </span>
                                    @endif

                                </td>

                                <td>
                                    <img
                                        src="{{ asset('book/'.$request->book->book_img) }}"
                                        class="book-image"
                                        alt="Book">
                                </td>

                                <td class="action-buttons">

                                    <a href="{{ url('approv_book',$request->id) }}"
                                       class="btn btn-warning">
                                        Approve
                                    </a>

                                    <a href="{{ url('rejected_book',$request->id) }}"
                                       class="btn btn-danger">
                                        Reject
                                    </a>

                                    <a href="{{ url('return_book',$request->id) }}"
                                       class="btn btn-info">
                                        Return
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty-row">
                                    No borrow requests found.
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

</body>
</html>
