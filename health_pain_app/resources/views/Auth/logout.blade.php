<!-- resources/views/logout.blade.php -->

<form method="POST" action="/logout'">
    @csrf

    <div class="mb-3">
        <p>Click the button below to logout from your account:</p>
    </div>

    <button type="submit" class="btn btn-outline-primary"
        style="
            display: inline;
            padding: 0.375rem 0.75rem;
            border-radius: 0.25rem;
            border: 1px solid #80b1f9;
            background: none;
        ">
        Logout
    </button>
</form>