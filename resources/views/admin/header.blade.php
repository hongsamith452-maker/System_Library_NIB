<style>
  .modern-navbar{
    background:#fff;
    height:75px;
    border-radius:20px;
    margin:10px;
    box-shadow:0 3px 15px rgba(0,0,0,.08);
    padding:0 20px;
}

.logo-circle{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#4f46e5;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
}

.search-box{
    width:350px;
    background:#f8fafc;
    border-radius:30px;
    padding:10px 20px;
    display:flex;
    align-items:center;
}

.search-box i{
    color:#64748b;
    margin-right:10px;
}

.search-box input{
    border:none;
    outline:none;
    background:transparent;
    width:100%;
}

.nav-menu{
    display:flex;
    list-style:none;
    margin:0;
    padding:0;
    gap:30px;
}

.nav-menu a{
    text-decoration:none;
    color:#475569;
    font-weight:600;
}

.active-link{
    color:#4f46e5 !important;
}

.right-section{
    display:flex;
    align-items:center;
    gap:20px;
}

.right-section a{
    color:#475569;
    font-size:18px;
}

.profile-box img{
    width:42px;
    height:42px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #4f46e5;
}

.sidebar-toggle{
    border:none;
    background:none;
    font-size:20px;
    color:#475569;
}

@media(max-width:992px){

    .search-box{
        display:none;
    }

    .nav-menu{
        display:none;
    }

}
</style>

<header class="header"  >

    <nav class="navbar navbar-expand-lg modern-navbar">

        <div class="container-fluid">

            <!-- Logo -->
            <div class="d-flex align-items-center">

                <button class="sidebar-toggle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <a href="{{ url('/home') }}" class="logo-box">

                    <div class="logo-circle">
                        📚
                    </div>

                </a>

            </div>

            <!-- Search -->
            <div class="search-box">

                <i class="fa fa-search"></i>

                <input type="text"
                       placeholder="Search books...">

            </div>

            <!-- Menu -->
            <ul class="nav-menu">

                <li>
                    <a href="{{ url('/home') }}" class="active-link">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ url('category_page') }}">
                        Categories
                    </a>
                </li>

                <li>
                    <a href="{{ url('show_book') }}">
                        Books
                    </a>
                </li>

                <li>
                    <a href="{{ url('borrow_request') }}">
                        Requests
                    </a>
                </li>

            </ul>

            <!-- Right Icons -->
            <div class="right-section">

                <a href="#">
                    <i class="fa fa-heart-o"></i>
                </a>

                <a href="#">
                    <i class="fa fa-bell-o"></i>
                </a>

                <div class="profile-box">

                    <img src="{{ asset('admin/img/avatar-6.jpg') }}"
                         alt="Profile">

                </div>

                <div class="logout-btn">
                    <x-app-layout>
                    </x-app-layout>
                </div>

            </div>

        </div>

    </nav>

</header>