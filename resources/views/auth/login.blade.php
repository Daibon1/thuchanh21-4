<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Đăng nhập</title>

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
    background:#fff;
    width:100%;
    max-width:420px;
    padding:40px 30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    text-align:center;
}

h1{
    font-size:22px;
    font-weight:600;
    margin-bottom:6px;
}

.subtitle{
    font-size:14px;
    color:#777;
    margin-bottom:28px;
}

.btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    width:100%;
    padding:13px;
    border-radius:10px;
    border:1px solid #e5e5e5;
    background:#fff;
    text-decoration:none;
    color:#222;
    font-size:14px;
    font-weight:500;
    transition:all .25s ease;
    margin-bottom:12px;
}

.btn:hover{
    transform:translateY(-1px);
    box-shadow:0 6px 16px rgba(0,0,0,0.06);
}

.icon{
    width:20px;
    height:20px;
}

.error{
    background:#fdecea;
    color:#c0392b;
    padding:12px;
    border-radius:10px;
    font-size:13px;
    margin-bottom:18px;
}
</style>
</head>

<body>

<div class="card">

<h1>Đăng nhập</h1>
<p class="subtitle">Chào mừng bạn quay trở lại</p>

@if(session('error'))
<div class="error">
    {{ session('error') }}
</div>
@endif

<!-- GOOGLE LOGIN -->
<a href="{{ route('social.redirect','google') }}" class="btn">

<svg class="icon" viewBox="0 0 48 48">
<path fill="#EA4335" d="M24 9.5c3.9 0 7.4 1.3 10.1 3.9l7.5-7.5C37.5 2.1 31.2 0 24 0 14.6 0 6.4 5.4 2.4 13.3l8.7 6.8C13.3 13.3 18.2 9.5 24 9.5z"/>
<path fill="#4285F4" d="M46.1 24.5c0-1.6-.1-2.7-.4-3.9H24v7.4h12.7c-.3 2-1.9 5-5.5 7.1l8.5 6.6c5-4.6 7.9-11.3 7.9-17.2z"/>
<path fill="#FBBC05" d="M11.1 28.7c-.5-1.4-.8-2.9-.8-4.7s.3-3.3.8-4.7l-8.7-6.8C.9 16 .1 19 .1 24s.8 8 2.3 11.5l8.7-6.8z"/>
<path fill="#34A853" d="M24 48c7.2 0 13.3-2.4 17.7-6.5l-8.5-6.6c-2.3 1.6-5.3 2.8-9.2 2.8-5.8 0-10.7-3.9-12.5-9.1l-8.7 6.8C6.4 42.6 14.6 48 24 48z"/>
</svg>

Tiếp tục với Google
</a>


<!-- FACEBOOK LOGIN -->
<a href="{{ route('social.redirect','facebook') }}" class="btn">

<svg class="icon" fill="#1877F2" viewBox="0 0 24 24">
<path d="M22 12a10 10 0 10-11.5 9.9v-7h-2.6V12h2.6V9.8c0-2.6 1.5-4 3.9-4 1.1 0 2.3.2 2.3.2v2.5h-1.3c-1.3 0-1.7.8-1.7 1.6V12h2.9l-.5 2.9h-2.4v7A10 10 0 0022 12z"/>
</svg>

Tiếp tục với Facebook
</a>

</div>

</body>
</html>