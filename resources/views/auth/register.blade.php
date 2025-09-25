@extends('layouts.guest')

@section('title', 'Register')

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
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <!-- Name -->
            <div>
                <label class="block mb-2 text-indigo-500" for="name">Name</label>
                <input 
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300 @error('name') border-red-500 @enderror" 
                    type="text" 
                    name="name" 
                    id="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                >
                @error('name')
                    <span class="text-red-500 text-xs block -mt-5 mb-3">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Email Address -->
            <div>
                <label class="block mb-2 text-indigo-500" for="email">Email</label>
                <input 
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300 @error('email') border-red-500 @enderror" 
                    type="email" 
                    name="email" 
                    id="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                >
                @error('email')
                    <span class="text-red-500 text-xs block -mt-5 mb-3">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Password -->
            <div>
                <label class="block mb-2 text-indigo-500" for="password">Password</label>
                <input 
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300 @error('password') border-red-500 @enderror" 
                    type="password" 
                    name="password"
                    id="password"
                    required
                    autocomplete="new-password"
                >
                @error('password')
                    <span class="text-red-500 text-xs block -mt-5 mb-3">{{ $message }}</span>
                @enderror
            </div>
            
            <!-- Confirm Password -->
            <div>
                <label class="block mb-2 text-indigo-500" for="password_confirmation">Confirm Password</label>
                <input 
                    class="w-full p-2 mb-6 text-indigo-700 border-b-2 border-indigo-500 outline-none focus:bg-gray-300" 
                    type="password" 
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                    autocomplete="new-password"
                >
            </div>
            
            <div>          
                <button 
                    type="submit" 
                    class="w-full bg-indigo-700 hover:bg-pink-700 text-white font-bold py-2 px-4 mb-6 rounded transition duration-200"
                >
                    Register
                </button>
            </div>       
        </form>  
        
        <footer class="text-center">
            <a class="text-indigo-700 hover:text-pink-700 text-sm transition duration-200" href="{{ route('login') }}">
                Already registered?
            </a>
        </footer>   
    </div>
</div>
@endsection