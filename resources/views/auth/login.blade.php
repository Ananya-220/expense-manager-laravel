<x-auth.card title="BudgeIT - Login">

    <div class="p-5">

        <div class="text-center">
            <h1 class="h4 text-gray-900 mb-4">
                Welcome Back!
            </h1>
        </div>

        <form action="{{ route('login') }}" method="POST">

            @csrf

            <x-form.input page="login" type="email" label="Email" name="email" placeholder="Enter your email" />

            <x-form.input page="login" type="password" label="Password" name="password" placeholder="Enter your password" />

            <button class="btn btn-primary btn-user btn-block">
                Login
            </button>

        </form>

        <p class="text-center mt-3">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>

    </div>

</x-auth.card>
