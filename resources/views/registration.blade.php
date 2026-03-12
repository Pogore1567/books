<!DOCTYPE html>
<html>
    <head></head>
    <title>Registration</title>

    <body>

      <form action= "{{ route('users.registration') }}" method = "POST">

       @csrf

      <label>Name</label>
      <input required type="text" name = "username">
       @error('username')
       <h2 style = "font-size: 14px">{{$message}}</h2>
       @enderror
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
      <button type= "submit">Registration</button>

      </form>

    </body>
<html>