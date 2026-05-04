<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles / Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 w-full max-w-100">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 w-full max-w-100">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" class="w-full max-w-100 p-10 shadow-lg/20 rounded-md border-gray-300 border-1">
            @csrf
            @method('POST')
            <h1 class="text-2xl mb-4">Send us a message</h1>
            <label class="mt-2 block">Full name*:
                <input type="text" name="name" required value="{{ old('name') }}" class="block w-full border-gray-300 border-1 rounded-md py-1 px-2 @error('name') border-red-500 @enderror">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </label>
            <label class="mt-2 block">Email address*:
                <input type="email" name="email" required value="{{ old('email') }}" class="block w-full border-gray-300 border-1 rounded-md py-1 px-2 @error('email') border-red-500 @enderror">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </label>
            <label class="mt-2 block">Phone number (optional):
                <input type="text" name="telephone"  required value="{{ old('telephone') }}" class="block w-full border-gray-300 border-1 rounded-md py-1 px-2 @error('telephone') border-red-500 @enderror">
                @error('telephone')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </label>
            <label class="mt-2 block">Service of interest*:
                <select name="service" class="block border-gray-300 border-1 rounded-md py-1 px-2 @error('service') border-red-500 @enderror">
                    <option value="">Select a service</option>
                    <option value="strategy" {{ old('service') == 'strategy' ? 'selected' : '' }}>Strategy & Planning</option>
                    <option value="operations" {{ old('service') == 'operations' ? 'selected' : '' }}>Operations</option>
                    <option value="people" {{ old('service') == 'people' ? 'selected' : '' }}>HR & People</option>
                    <option value="finance" {{ old('service') == 'finance' ? 'selected' : '' }}>Finance</option>
                </select>
                @error('service')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </label>
            <label class="mt-2 block">Description of enquiry*:
                <textarea name="message" rows="4" required class="block w-full border-gray-300 border-1 rounded-md py-1 px-2 @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                @error('message')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </label>
            <input type="submit" value="Send" class="bg-blue-500 text-white rounded-md py-2 px-4 mt-4 hover:bg-blue-600 cursor-pointer">
        </form>
    </body>
</html>
