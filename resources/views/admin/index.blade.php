<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles / Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="flex p-6 lg:p-8 min-h-screen flex-col">
        <h1 class="text-2xl mb-4">Enquiries</h1>
        <table class="border-collapse w-full shadow-lg/20 rounded-md border-gray-300 border-1">
            <tr>
                <th align="left" class="p-2">Action</th>
                <th align="left" class="p-2">Name</th>
                <th align="left" class="p-2">Email</th>
                <th align="center" class="p-2">Status</th>
            </tr>
            @foreach($enquiries as $enquiry)
            <tr class="odd:bg-white even:bg-gray-100 py-2 px-4">
                <td class="p-2"><a href="/admin/contact/{{ $enquiry->id }}" class="text-blue-500">View</a></td>
                <td class="p-2">{{ $enquiry->name }}</td>
                <td class="p-2">{{ $enquiry->email }}</td>
                <td align="center" class="p-2">{{ $enquiry->status }}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>
