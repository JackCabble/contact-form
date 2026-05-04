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
        <form class="w-full max-w-100 p-10 shadow-lg/20 rounded-md border-gray-300 border-1">
            <h1 class="text-2xl mb-4">Send us a message</h1>
            <label>Full name*:
                <input type="text" value="" class="block w-full border-gray-300 border-1 rounded-md py-1 px-2">
            </label>
            <label>Email address*:
                <input type="email" value="" class="block w-full border-gray-300 border-1 rounded-md py-1 px-2">
            </label>
            <label>Phone number (optional):
                <input type="number" value="" class="block w-full border-gray-300 border-1 rounded-md py-1 px-2">
            </label>
            <label>Service of interest*:
                <select name="service" class="block border-gray-300 border-1 rounded-md py-1 px-2">
                    <option value="strategy">Strategy & Planning</option>
                    <option value="operations">Operations</option>
                    <option value="people">HR & People</option>
                    <option value="finance">Finance</option>
                </select>
            </label>
            <label>Description of enquiry*:
                <textarea name="description" rows="4" class="block w-full border-gray-300 border-1 rounded-md py-1 px-2"></textarea>
            </label>
        </form>
    </body>
</html>
