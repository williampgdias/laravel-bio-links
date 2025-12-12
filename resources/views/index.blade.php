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

        @auth
        <div class="w-full mb-8 p-4 border border-dashed border-gray-600 rounded-lg bg-gray-800/50 text-center">
            <p class="text-gray-400 text-xs uppercase tracking-widest mb-3">Modo Administrador</p>

            <div class="flex justify-center gap-4">
                <a href="{{ route('links.create') }}"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition">
                    + Novo Link
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition">
                        Sair
                    </button>
                </form>
            </div>
        </div>
        @endauth

        <div class="w-full space-y-4">
            @foreach ($links as $link)
            <div class="relative group">
                <a href="{{ $link->url }}" target="_blank"
                    class="block w-full bg-gray-800 hover:bg-gray-700 border border-gray-700 hover:border-purple-500 text-center py-4 rounded-xl transition transform hover:-translate-y-1 hover:shadow-lg font-semibold tracking-wide">
                    {{ $link->title }}
                </a>

                @auth
                <div
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('links.edit', $link) }}"
                        class="bg-yellow-500 hover:bg-yellow-400 text-white p-2 rounded-full shadow-lg" title="Editar">
                        ✏️
                    </a>

                    <form action="{{ route('links.destroy', $link) }}" method="POST"
                        onsubmit="return confirm('Tem certeza que quer apagar este link?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-400 text-white p-2 rounded-full shadow-lg"
                            title="Excluir">
                            🗑️
                        </button>
                    </form>
                </div>
                @endauth
            </div>
            @endforeach
        </div>

        <div class="mt-12 text-sm text-gray-500 flex flex-col items-center gap-2">
            <span>© {{ date('Y') }} BioLinks</span>

            @guest
            <a href="{{ route('login') }}" class="opacity-20 hover:opacity-100 transition duration-300"
                title="Admin Login">
                🔒
            </a>
            @endguest
        </div>

    </div>

</body>

</html>