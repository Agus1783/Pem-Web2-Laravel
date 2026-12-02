<h1>Dashboard</h1>
{{ Auth::user()->name }}
<br>

<br>
 <form action="/logout" method="POST" class="d-inline">

    @csrf

    <button type="submit"
            class="btn btn-danger btn-sm">
        Logout
    </button>

</form>
