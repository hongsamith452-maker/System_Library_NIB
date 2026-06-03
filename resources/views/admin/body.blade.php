<style>
.dashboard-title{
    font-size:28px;
    font-weight:700;
    color:#ffff;
    margin-bottom:25px;
}

.stats-card{
    background:#ffffff;
    border-radius:18px;
    padding:18px;
    box-shadow:0 5px 20px rgba(0,0,0,.06);
    transition:.3s;
    height:100%;
}

.stats-card:hover{
    transform:translateY(-4px);
}

.stats-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.stats-icon{
    width:50px;
    height:50px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    color:white;
}

.bg-users{
    background:#4f46e5;
}

.bg-books{
    background:#06b6d4;
}

.bg-borrow{
    background:#f59e0b;
}

.bg-return{
    background:#10b981;
}

.stats-value{
    font-size:28px;
    font-weight:700;
    color:#1e293b;
    margin-top:15px;
}

.stats-label{
    font-size:14px;
    color:#64748b;
    font-weight:500;
}

.stats-footer{
    margin-top:12px;
    font-size:12px;
    color:#94a3b8;
}

</style>



<div class="page-content" style="background-color: #49769f;">

    <div class="container-fluid">



        <div class="row mt-2">

            <!-- Users -->
            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-card">

                    <div class="stats-top">

                        <div class="stats-label">
                            Total Users
                        </div>

                        <div class="stats-icon bg-users">
                            <i class="fa fa-users"></i>
                        </div>

                    </div>

                    <div class="stats-value">
                        {{ $user }}
                    </div>

                    <div class="stats-footer">
                        Registered users
                    </div>

                </div>

            </div>

            <!-- Books -->
            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-card">

                    <div class="stats-top">

                        <div class="stats-label">
                            Total Books
                        </div>

                        <div class="stats-icon bg-books">
                            <i class="fa fa-book"></i>
                        </div>

                    </div>

                    <div class="stats-value">
                        {{ $book }}
                    </div>

                    <div class="stats-footer">
                        Available books
                    </div>

                </div>

            </div>

            <!-- Borrow -->
            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-card">

                    <div class="stats-top">

                        <div class="stats-label">
                            Borrowed
                        </div>

                        <div class="stats-icon bg-borrow">
                            <i class="fa fa-exchange"></i>
                        </div>

                    </div>

                    <div class="stats-value">
                        {{ $borrow }}
                    </div>

                    <div class="stats-footer">
                        Borrow requests
                    </div>

                </div>

            </div>

            <!-- Returned -->
            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-card">

                    <div class="stats-top">

                        <div class="stats-label">
                            Returned
                        </div>

                        <div class="stats-icon bg-return">
                            <i class="fa fa-check-circle"></i>
                        </div>

                    </div>

                    <div class="stats-value">
                        {{ $returned }}
                    </div>

                    <div class="stats-footer">
                        Returned books
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>