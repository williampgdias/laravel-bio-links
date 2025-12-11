<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Link</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-900 text-white font-sans antialiased">
    <div class="max-w-md mx-auto min-h-screen flex flex-col justify-center p-6">
        <div class="bg-gray-800 p-8 rounded-xl shadow-lg border border-gray-700">
            <h1 class="text-2xl font-bold mb-6 text-center">🚀 Add New Link</h1>

            <form action="{{ route('links.store') }}" method="POST" class="space-y-4">
                @csrf <div>
                    <label class="block text-sm font-medium mb-1 text-gray-300">Link Title</label>
                    <input type="text" name="title" placeholder="ex: My Portfolio" required
                        class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-purple-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-300">URL</label>
                    <input type="url" name="url" placeholder="https://..." required
                        class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-purple-500 focus:outline-none">
                </div>

                <button type="submit"
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-lg transition">
                    Save Link
                </button>

                <a href="{{ route('links.index') }}"
                    class="block text-center text-gray-500 hover:text-white mt-4 text-sm">
                    Cancel and Go Back
                </a>
            </form>
        </div>
    </div>
</body>

</html>