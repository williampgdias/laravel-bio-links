<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>William Dias | Links</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-900 text-white font-sans antialiased">

    <div class="max-w-md mx-auto min-h-screen flex flex-col items-center justify-center p-6">

        <div class="relative">
            <div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full blur opacity-75">
            </div>
            <img src="https://ui-avatars.com/api/?name=William+Dias&background=random&size=128"
                class="relative rounded-full w-24 h-24 border-4 border-gray-900 shadow-xl mb-4">
        </div>

        <h1 class="text-2xl font-bold mb-1">William Dias</h1>
        <p class="text-gray-400 mb-8">Backend Developer PHP 🐘</p>

        <div class="w-full space-y-4">
            @foreach ($links as $link)
            <a href="{{ $link->url }}" target="_blank"
                class="block w-full bg-gray-800 hover:bg-gray-700 border border-gray-700 hover:border-purple-500 text-center py-4 rounded-xl transition transform hover:-translate-y-1 hover:shadow-lg font-semibold tracking-wide">
                {{ $link->title }}
            </a>
            @endforeach
        </div>

        <div class="mt-12 text-sm text-gray-500">
            © {{ date('Y') }} BioLinks
        </div>

    </div>

</body>

</html>