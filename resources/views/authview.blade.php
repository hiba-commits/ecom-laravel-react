<div>
    <!-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead -->
    @if (isset($msg))
    <p style="font-size:xx-large;color:red">{{ $msg }}</p>
   @endif

    <form action="{{route('verif.user')}}" method="post">

        @csrf
        <h1 style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(81, 81, 141)">Authentication Form</h1> 

        <label style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(81, 81, 141)">Login :</label>
        <input type="text" name="login"><br><br>

        <label style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(81, 81, 141)">Password :</label>
        <input type="password" name="pass"><br><br>

        <button style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(126, 80, 187)" type="submit">Submit</button>

    </form>



</div>
