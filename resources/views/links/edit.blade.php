<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Link</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-900 text-white font-sans antialiased flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-gray-800 p-8 rounded-xl shadow-lg border border-gray-700">
        <h1 class="text-2xl font-bold mb-6 text-center">✏️ Edit Link</h1>

        @if ($errors->any())
        {
        <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        }
        @endif

        <form action="{{ route('links.update', $link) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT') <div>
                <label class="block text-sm font-medium mb-1 text-gray-300">Link Title</label>
                <input type="text" name="title" value="{{ old('title', $link->title) }}" required
                    class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-white focus:outline-none focus:border-yellow-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-300">URL</label>
                <input type="url" name="url" value="{{ old('url', $link->url) }}" required
                    class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-white focus:outline-none focus:border-yellow-500">
            </div>

            <button type="submit"
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-3 rounded-lg transition">
                Update Link
            </button>

            <a href="{{ route('home') }}"
                class="block text-center text-gray-500 mt-4 text-sm hover:text-white">Cancel</a>
        </form>
    </div>

</body>

</html>