<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Professores
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Mensagem de sucesso --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Cabeçalho --}}
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-semibold">
                                Lista de Professores
                            </h3>

                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Gestão dos professores cadastrados no sistema.
                            </p>
                        </div>

                        {{-- Novo Professor --}}
                        <a
                            href="{{ route('professores.create') }}"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition"
                        >
                            + Novo Professor
                        </a>
                    </div>

                    {{-- Verifica se existem professores --}}
                    @if ($professores->count() > 0)

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">

                                <thead class="text-xs uppercase bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3">
                                            Nome
                                        </th>

                                        <th class="px-6 py-3">
                                            Email
                                        </th>

                                        <th class="px-6 py-3">
                                            Telefone
                                        </th>

                                        <th class="px-6 py-3">
                                            Disciplina
                                        </th>

                                        <th class="px-6 py-3 text-center">
                                            Acções
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($professores as $professor)

                                        <tr class="border-b dark:border-gray-700">

                                            {{-- Nome --}}
                                            <td class="px-6 py-4 font-medium">
                                                {{ $professor->nome }}
                                            </td>

                                            {{-- Email --}}
                                            <td class="px-6 py-4">
                                                {{ $professor->email ?? '—' }}
                                            </td>

                                            {{-- Telefone --}}
                                            <td class="px-6 py-4">
                                                {{ $professor->telefone ?? '—' }}
                                            </td>

                                            {{-- Disciplina --}}
                                            <td class="px-6 py-4">
                                                {{ $professor->disciplina }}
                                            </td>

                                            {{-- Acções --}}
                                            <td class="px-6 py-4">

                                                <div class="flex justify-center gap-2">

                                                    {{-- Visualizar --}}
                                                    <a
                                                        href="{{ route('professores.show', $professor) }}"
                                                        class="px-3 py-1 bg-gray-600 hover:bg-gray-700 text-white rounded"
                                                    >
                                                        Ver
                                                    </a>

                                                    {{-- Editar --}}
                                                    <a
                                                        href="{{ route('professores.edit', $professor) }}"
                                                        class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded"
                                                    >
                                                        Editar
                                                    </a>

                                                    {{-- Eliminar --}}
                                                    <form
                                                        action="{{ route('professores.destroy', $professor) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Tem certeza que deseja eliminar este professor?');"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded"
                                                        >
                                                            Eliminar
                                                        </button>
                                                    </form>

                                                </div>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                    @else

                        {{-- Nenhum professor --}}
                        <div class="text-center py-10">

                            <p class="text-gray-500 dark:text-gray-400 mb-4">
                                Ainda não existem professores cadastrados.
                            </p>

                            <a
                                href="{{ route('professores.create') }}"
                                class="inline-block px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg"
                            >
                                Cadastrar primeiro professor
                            </a>

                        </div>

                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>