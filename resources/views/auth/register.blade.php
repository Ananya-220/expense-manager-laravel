<x-auth.card title="BudgeIT - Register">

    <div class="p-5">

        <div class="text-center">
            <h1 class="h4 text-gray-900 mb-4">
                Create an Account!
            </h1>
        </div>

        <form action="{{ route('register') }}" method="POST">

            @csrf

            <x-form.input page="register" label="Name" name="name" placeholder="Enter your name" />

            <x-form.input page="register" type="email" label="Email" name="email" placeholder="Enter your email" />

            <x-form.input page="register" type="password" label="Password" name="password" placeholder="Enter your password" />

            <button class="btn btn-primary btn-user btn-block">
                Register
            </button>

        </form>

        <p class="text-center mt-3">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </p>

    </div>

</x-auth.card>
