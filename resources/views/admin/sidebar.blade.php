<style>

#sidebar{
    width:240px;
    min-width:240px;
    background:linear-gradient(180deg,#1e293b,#0f172a);
    color:white;
    min-height:100vh;
    padding-top:15px;
}

.sidebar-header{
    padding:15px;
    border-bottom:1px solid rgba(255,255,255,.1);
}

.sidebar-header .avatar img{
    width:55px;
    height:55px;
    object-fit:cover;
    border:3px solid #4f46e5;
}

.sidebar-header .title{
    margin-left:12px;
}

.sidebar-header .title h1{
    font-size:15px;
    margin-bottom:3px;
    color:white;
}

.sidebar-header .title p{
    font-size:12px;
    color:#94a3b8;
    margin:0;
}

.heading{
    display:block;
    padding:15px 20px 8px;
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#94a3b8;
}

#sidebar ul{
    padding-left:0;
}

#sidebar ul li{
    list-style:none;
    margin:4px 10px;
}

#sidebar ul li a{
    display:flex;
    align-items:center;
    gap:10px;
    color:#e2e8f0;
    text-decoration:none;
    padding:10px 15px;
    border-radius:10px;
    transition:.3s;
    font-size:14px;
}

#sidebar ul li a:hover{
    background:#4f46e5;
    color:white;
}

#sidebar ul li.active a{
    background:#4f46e5;
    color:white;
    box-shadow:0 4px 15px rgba(79,70,229,.3);
}

#sidebar ul li i{
    font-size:16px;
}

.collapse li a{
    margin-left:15px;
    font-size:13px;
    padding:8px 15px;
}

.menu-badge{
    margin-left:auto;
    background:#ef4444;
    padding:2px 8px;
    border-radius:20px;
    font-size:10px;
}

</style>


<nav id="sidebar">

    <div class="sidebar-header d-flex align-items-center">

        <div class="avatar">
            <img src="{{ asset('admin/img/avatar-6.jpg') }}"
                 class="img-fluid rounded-circle">
        </div>

        <div class="title">
            <h1 class="h5">Admin Panel</h1>
            <p>Library Manager</p>
        </div>

    </div>

    <span class="heading">Main Menu</span>

    <ul class="list-unstyled">

        <li class="active">
            <a href="{{ url('/home') }}">
                <i class="icon-home"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ url('category_page') }}">
                <i class="icon-grid"></i>
                Categories
            </a>
        </li>

        <li>

            <a href="#bookDropdown"
               data-toggle="collapse"
               aria-expanded="false">

                <i class="icon-book"></i>
                Books

            </a>

            <ul id="bookDropdown"
                class="collapse list-unstyled">

                <li>
                    <a href="{{ url('add_book') }}">
                        Add Book
                    </a>
                </li>

                <li>
                    <a href="{{ url('show_book') }}">
                        Manage Books
                    </a>
                </li>

            </ul>

        </li>

        <li>
            <a href="{{ url('borrow_request') }}">
                <i class="icon-writing-whiteboard"></i>
                Borrow Requests
            </a>
        </li>

    </ul>

    <span class="heading">Extras</span>

    <ul class="list-unstyled">

        <li>
            <a href="#">
                <i class="icon-settings"></i>
                Settings
            </a>
        </li>

        <li>
            <a href="#">
                <i class="icon-chart"></i>
                Reports
            </a>
        </li>

    </ul>

</nav>
