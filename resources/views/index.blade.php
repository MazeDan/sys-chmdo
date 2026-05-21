<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Chamados</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto p-8">

    <!-- TOPO -->

    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Sistema de Chamados
            </h1>

            <p class="text-gray-500">
                Gerenciamento interno de suporte técnico
            </p>
        </div>

        <a href="/chamado"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow">
            Novo Chamado
        </a>
    </div>

    <!-- CARDS -->

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">
                Chamados Abertos
            </p>

            <h2 class="text-4xl font-bold text-red-500 mt-2">
                {{ $abertos }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">
                Em Andamento
            </p>

            <h2 class="text-4xl font-bold text-yellow-500 mt-2">
                {{ $andamento }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">
                Resolvidos
            </p>

            <h2 class="text-4xl font-bold text-green-500 mt-2">
                {{ $resolvidos }}
            </h2>
        </div>

    </div>

    <!-- TABELA -->

    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-5 border-b">

            <form method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Buscar chamado..."
                    class="w-full border rounded-xl px-4 py-3"
                >

            </form>

        </div>

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr class="text-left text-gray-600 text-sm">

                    <th class="p-4">Título</th>
                    <th class="p-4">Setor</th>
                    <th class="p-4">Patrimônio</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Data</th>
                    <th class="p-4">Ações</th>

                </tr>

            </thead>

            <tbody>

                @foreach($tickets as $ticket)

                    <tr class="border-t hover:bg-gray-50 transition">

                        <td class="p-4 font-medium">
                            {{ $ticket->titulo }}
                        </td>

                        <td class="p-4">
                            {{ $ticket->setor }}
                        </td>

                        <td class="p-4">
                            <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">
                                {{ $ticket->patrimonio }}
                            </span>
                        </td>

                        <td class="p-4">

                            @if($ticket->status == 'aberto')

                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">
                                    Aberto
                                </span>

                            @elseif($ticket->status == 'em_andamento')

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    Em andamento
                                </span>

                            @else

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Resolvido
                                </span>

                            @endif

                        </td>

                        <td class="p-4 text-gray-500">
                            {{ $ticket->created_at->format('d/m/Y') }}
                        </td>

                        <td class="p-4 flex gap-2">

                            <a href="/admin/chamados/{{ $ticket->id }}"
                               class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg text-sm">
                                Ver
                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>
</html>