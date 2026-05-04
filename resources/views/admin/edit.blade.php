<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles / Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="p-6 lg:p-8">
        <a href="/admin/contact" class="mb-4 text-blue-500">< Back to list</a>
        <div class="flex p-6 items-center min-h-screen flex-col">
            <h1 class="text-2xl mb-4">Edit Enquiry</h1>
            <form action="/admin/contact/{{ $enquiry->id }}" method="POST" class="w-full max-w-100 p-6 shadow-lg/20 rounded-md border-gray-300 border-1">
                @csrf
                @method('PATCH')
                <div class="mb-4">
                    <h2>Name</h2>
                    <p>{{ $enquiry->name }}</p>
                </div>
                <div class="mb-4">
                    <h2>Email</h2>
                    <p>{{ $enquiry->email }}</p>
                </div>
                <div class="mb-12">
                    <h2>Message</h2>
                    <p>{{ nl2br($enquiry->message) }}</p>
                </div>
                <label class="block mb-4">Status:
                    <select name="status" class="border-gray-300 border-1 rounded-md py-1 px-2">
                        <option value="open">Open</option>
                        <option value="reviewed" {{ $enquiry->status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                    </select>
                </label>
                <input type="submit" value="Update" class="bg-blue-500 text-white rounded-md py-2 px-4 hover:bg-blue-600 cursor-pointer">
            </form>
        </div>
    </body>
</html>
