<x-layout>
    <h1 class = "title" >Register a new account</h1>
    <div class="mx-auto max-w-screen-sm card">
        <form action="{{ route('register')}}" method="post">
            @csrf

            <div class="mb-4">
                <label for="username">Username</label>
                <input type="text" name="username" class="input @error('username') ring-red-500 @enderror " id="" value="{{old ('username')}}">
            </div>
            @error('username')
                <p class="error">{{$message}}</p>
            @enderror
            <div class="mb-4">
                <label for="email">Email</label>
                <input type="text" name="email" class="input ring-red-500" id="" value="{{old ('email')}}">
            </div>
            @error('email')
                <p class="error">{{$message}}</p>
            @enderror
            <div class="mb-4">
                <label for="password">Password</label>
                <input type="pass" name="password" class="input ring-red-500" id="">
            </div>
            @error('password')
                <p class="error">{{$message}}</p>
            @enderror
            <div class="mb-4">
                <label for="password_confirmation">Confirm password</label>
                <input type="pass" name="password_confirmation" class="input ring-red-500" id="">
            </div>
            @error('password_confirmation')
                <p class="error">{{$message}}</p>
            @enderror
            <button class="btn">Register</button>
        </form>

    </div>
</x-layout>
