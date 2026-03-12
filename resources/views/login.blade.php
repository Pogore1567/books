<!DOCTYPE html>
<html>
    <head></head>
    <title>Login</title>

    <body>

      <form action= "{{ route('login') }}" method = "POST">

       @csrf

      <label>Email</label>
      <input required type="email" name = "email">
       @error('email')
       <h2 style = "font-size: 14px">{{$message}}</h2>
       @enderror
      <label>Password</label>
      <input required type="password" name = "password">
       @error('password')
       <h2 style = "font-size: 14px">{{$message}}</h2>
       @enderror
      <button type= "submit">Login</button>

      </form>

    </body>
</html>