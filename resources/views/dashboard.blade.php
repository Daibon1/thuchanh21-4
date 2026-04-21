<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Trang cá nhân</title>

<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Be Vietnam Pro',sans-serif;
    background:linear-gradient(135deg,#f5f5f3,#ffffff);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.card{
    width:100%;
    max-width:420px;
    background:#fff;
    border-radius:18px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
    text-align:center;
}

.avatar{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #f1f1f1;
    margin-bottom:15px;
}

.name{
    font-size:20px;
    font-weight:600;
    margin-bottom:5px;
}

.info{
    color:#666;
    font-size:14px;
    margin-bottom:8px;
}

.badge{
    background:#f5f5f3;
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
    display:inline-block;
    margin-top:6px;
}

.logout-btn{
    margin-top:25px;
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#111;
    color:#fff;
    font-size:14px;
    font-weight:500;
    cursor:pointer;
    transition:.25s;
}

.logout-btn:hover{
    background:#333;
}
</style>
</head>

<body>

<div class="card">

@if(auth()->user()->avatar)
    <img src="{{ auth()->user()->avatar }}" class="avatar">
@else
    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" class="avatar">
@endif

<div class="name">
    {{ auth()->user()->name }}
</div>

<div class="info">
    {{ auth()->user()->email }}
</div>

<div class="badge">
    Mã sinh viên:
    {{ auth()->user()->student_id ?? '23810310422' }}
</div>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="logout-btn">
        Đăng xuất
    </button>
</form>

</div>

</body>
</html>