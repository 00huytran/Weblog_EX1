<x-layout>
    <h1 class = "title" >Register a new account</h1>
    <div class="mx-auto max-w-screen-sm card">
        <form action="{{ route('login')}}" method="post">
            @csrf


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
                <input type="checkbox" name="remember"  id="remember"> remember
            </div>

            <button class="btn">Login</button>
        </form>

    </div>
</x-layout>
