<!DOCTYPE html>
<html>
<head>

    @include('admin.css')

    <style>

        .page-content{
            background: #f4f6f9;
            min-height: 100vh;
            padding: 30px;
        }

        .update-card{
            max-width: 600px;
            margin: 50px auto;
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .title_deg{
            text-align: center;
            color: #2c3e50;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-group{
            margin-bottom: 25px;
        }

        .form-label{
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: 600;
            color: #555;
        }

        .form-control-custom{
            width: 100%;
            height: 50px;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 0 15px;
            font-size: 15px;
            transition: all .3s ease;
        }

        .form-control-custom:focus{
            border-color: #4e73df;
            box-shadow: 0 0 10px rgba(78,115,223,.2);
            outline: none;
        }

        .btn-update{
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 12px;
            background: #4e73df;
            color: white;
            font-size: 16px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-update:hover{
            background: #2e59d9;
        }

        .icon-title{
            font-size: 40px;
            text-align: center;
            margin-bottom: 10px;
        }

    </style>

</head>
<body>

@include('admin.header')

<div class="d-flex align-items-stretch">

    @include('admin.sidebar')

    <div class="page-content">

        <div class="container-fluid">

            <div class="update-card">

                <div class="icon-title">
                    📚
                </div>

                <h2 class="title_deg">
                    Update Category
                </h2>

                <form action="{{ url('update_category', $data->id) }}" method="POST">

                    @csrf

                    <div class="form-group">

                        <label class="form-label">
                            Category Name
                        </label>

                        <input type="text"
                               name="cat_name"
                               value="{{ $data->cat_title }}"
                               class="form-control-custom"
                               required>

                    </div>

                    <button type="submit" class="btn-update">
                        Update Category
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@include('admin.footer')

</body>
</html>
