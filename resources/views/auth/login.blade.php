{{-- Login --}}
<x-app>
    <div class="col-3 offset-5">
        <form class="text-white d-flex flex-column gap-2" action="/login" method="POST">
            @csrf
            <h2>Login</h2>

            {{-- Email --}}
            <div class="form-floating">
                <input class="form-control" name="email" type="email" id="email" placeholder="john-doe@somemail.com"
                    required>
                <label for="email">Email</label>
                {{-- <div class="invalid-feedback">Invalid Email</div>
                <div class="valid-feedback">Correct Email</div> --}}
            </div>


            {{-- Password --}}
            <div class="form-floating">
                <input class="form-control" name="password" type="password" id="password" placeholder="Enter Password"
                    required>
                <label for="password">Password</label>
            </div>

            <div class="row row-cols-2">
                <div class="col w-100 btn-group">
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </form>
    </div>
</x-app>
