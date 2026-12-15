<x-layout title="BudgeIT - Profile Page">

    <div class="container mt-5">

        <div class="row">

            <div class="col-md-6">

                <x-card title="Update Profile" color="primary">

                    <form action="{{ route('profile.update') }}" method="POST">

                        @csrf

                        <input type="hidden" name="action" value="update">

                        <div class="mb-3">
                            <label>User Name</label>
                            <input type="text" class="form-control" name="name" id="name"
                                value="{{ Auth::user()->name }}">
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" id="email"
                                value="{{ Auth::user()->email }}">
                        </div>

                        <div class="mb-3">
                            <label>Mobile Number</label>
                            <input type="text" class="form-control" name="contact_no" id="contact_no"
                                value="{{ Auth::user()->contact_no }}">
                        </div>


                        <x-button type="submit">

                            Update Profile

                        </x-button>

                    </form>

                </x-card>

            </div>

            <div class="col-md-6">

                <x-card title="Reset Password" color="success">

                    <form action="{{ route('profile.update') }}" method="POST">

                        @csrf

                        <input type="hidden" name="action" value="password">

                        <div class="mb-3">
                            <x-form.input page="profile"  label="Old Password" type="password" class="form-control" name="old_password"
                                id="old_password" />
                        </div>

                        <div class="mb-3">
                            <x-form.input page="profile" label="New Password" type="password" class="form-control" name="new_password"
                                id="new_password" />
                        </div>

                        <div class="mb-3">
                            <x-form.input page="profile" label="Confirm Password" type="password" class="form-control"
                                name="confirm_password" id="confirm_password" />
                        </div>

                        <x-button type="submit" class="btn btn-success">

                            Reset Password

                        </x-button>

                    </form>

                </x-card>

            </div>

        </div>

    </div>

</x-layout>
