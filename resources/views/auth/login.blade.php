@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="flex h-screen bg-indigo-700">
    <div class="w-full max-w-xs m-auto bg-indigo-100 rounded p-5">   
     <header>
        <img class="w-32 h-auto mx-auto mb-5" src="{{ asset('images/logo1.svg') }}" alt="Logo" />
     </header>
        
        <!-- Menampilkan error jika ada -->
        @if ($errors->any())
            <div class="mb-4 p-2 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Menampilkan pesan sukses jika ada -->
        @if (session('success'))
            <div class="mb-4 p-2 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div>
                <label class="block mb-2 text-indigo-500" for="email">Email</label>
                <input 
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300 @error('email') border-red-500 @enderror" 
                    type="text" 
                    name="email" 
                    id="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    autofocus
                >
                @error('email')
                    <span class="text-red-500 text-xs block -mt-5 mb-3">{{ $message }}</span>
                @enderror
            </div>
            
            <div>
                <label class="block mb-2 text-indigo-500" for="password">Password</label>
                <input 
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300 @error('password') border-red-500 @enderror" 
                    type="password" 
                    name="password"
                    id="password"
                    required
                    autocomplete="current-password"
                >
                @error('password')
                    <span class="text-red-500 text-xs block -mt-5 mb-3">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Remember Me Checkbox -->
            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" class="form-checkbox text-indigo-600" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-indigo-700">Remember me</span>
                </label>
            </div>
            
            <div>          
                <button 
                    type="submit" 
                    class="w-full bg-indigo-700 hover:bg-pink-700 text-white font-bold py-2 px-4 mb-6 rounded transition duration-200"
                >
                    Login
                </button>
            </div>       
        </form>  
        
         <footer class="clearfix">
            @if (Route::has('password.request'))
                <a class="text-indigo-700 hover:text-pink-700 text-sm float-left transition duration-200" href="{{ route('password.request') }}">
                    Forgot Password?
                </a>
            @endif
            
            @if (Route::has('register'))
                <a class="text-indigo-700 hover:text-pink-700 text-sm float-right transition duration-200" 
                   href="{{ route('register') }}"
                   onclick="console.log('Register link clicked')">
                    Create Account
                </a>
            @endif
        </footer>   
    </div>
</div>
@endsection