<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Abrir Chamado</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-xl shadow-md w-full max-w-xl">

    <h1 class="text-2xl font-bold mb-6">
        Abrir Chamado
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="/chamado" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 font-medium">
                Título
            </label>

            <input
                type="text"
                name="titulo"
                class="w-full border rounded-lg p-3"
                required
            >
        </div>

        <div>
            <label class="block mb-1 font-medium">
                Setor
            </label>

            <input
                type="text"
                name="setor"
                class="w-full border rounded-lg p-3"
                required
            >
        </div>

        <div>
            <label class="block mb-1 font-medium">
                Patrimônio
            </label>

            <input
                type="text"
                name="patrimonio"
                class="w-full border rounded-lg p-3"
                required
            >
        </div>

        <div>
            <label class="block mb-1 font-medium">
                Descrição
            </label>

            <textarea
                name="descricao"
                rows="5"
                class="w-full border rounded-lg p-3"
                required
            ></textarea>
        </div>

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg w-full"
        >
            Enviar Chamado
        </button>
    </form>
</div>

</body>
</html>