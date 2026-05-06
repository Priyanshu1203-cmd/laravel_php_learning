<div>
    <h1>Profile page</h1>
    @if(session('user'))
    <h1>welcome, {{session('user')}}</h1>
    @else
    <h1>no user found in session <a href="login">login</a></h1>
    @endif


    <a href="logout">logout</a>
    <!-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead -->
</div>
