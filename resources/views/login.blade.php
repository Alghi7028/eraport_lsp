{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <script src="{{asset('assets/js/script.js')}} "></script>
</head>
<body>
   <div class="container">
    <div class="logo">
        <img src="{{asset('assets/img/smkn1cibinong.png')}}" alt="">


    </div>
    <div class="form-container">
        <div class="tab">
            <button class="tablinks active" onclick="openTab( event, 'Student')">Login Siswa</button>
            <button class="tablinks" onclick="openTab( event, 'Teacher')">Login Walas</button>
        </div>
        <div id="Student" class="tabcontent" style="display: block;">
            <h2>Login Siswa</h2>
            <h3>{{session('error')}}</h3>
            <form action="/login-siswa" method="POST">
                @csrf
                <label for="">NISN</label>
                <input type="text" name="txt_nis" placeholder="Masukan NISN" required>
                 <label for="">PASWORD</label>
                <input type="password" name="txt_password"placeholder="Masukan Password" required>
                <button type="submit">Login</button>
            </form>

        </div>
         <div id="Teacher" class="tabcontent" style="display: none;">
            <h2>Login Walas</h2>
            <h3>{{session('error')}}</h3>
            <form action="/login-walas" method="POST">
                @csrf
                <label for="">NIG</label>
                <input type="text" name="txt_nig" id="txt_nig" placeholder="Masukan NIG" required>
                 <label for="">PASSWORD</label>
                <input type="password" name="txt_password" id="txt_password" placeholder="Masukan Password" required>
                <button type="submit">Login</button>
            </form>

        </div>

    </div>

   </div>

</body>
</html> --}}





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="{{ asset('assets/img/smkn1cibinong.png') }}" alt="">

        </div>
        <div class="form-container">
            <div class="tab">
                <button class="tablinks active" onclick="openTab(event, 'Student')">LOGIN SISWA</button>
                <button class="tablinks" onclick="openTab(event, 'Teacher')">LOGIN WALAS</button>

            </div>
            <div id="Student" class="tabcontent" style="display: block;">
                <h2>SISWA</h2>
                <h3>{{ session('error') }}</h3>
                <form action="/login-siswa" method="POST">
                    @csrf
                    <label for="">NIS</label>
                    <input type="text" name="txt_nis" placeholder="Masukan NIS" required>
                    <label for="">PASSWORD</label>
                    <input type="text" name="txt_password" placeholder="Masukan Password" required>
                    <button type="submit">LOGIN</button>
                </form>
            </div>
            <div id="Teacher" class="tabcontent" style="display: none;">
                <h2>SISWA</h2>
                <h3>{{ session('error') }}</h3>
                <form action="/login-walas" method="POST">
                    @csrf
                    <label for="">NIG</label>
                    <input type="text" name="txt_nig" placeholder="Masukan NIG" required>
                    <label for="">PASSWORD</label>
                    <input type="password" name="txt_password" placeholder="Masukan Password" required>
                    <button type="submit">LOGIN</button>
                </form>
            </div>

        </div>

    </div>
<script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
