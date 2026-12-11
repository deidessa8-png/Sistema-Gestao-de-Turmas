<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dados do Professor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold">
                            Informações do Professor
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Visualização dos dados cadastrados.
                        </p>
                    </div>

                    <div class="space-y-4">

                        {{-- Nome --}}
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Nome
                            </p>

                            <p class="text-lg font-medium">
                                {{ $professor->nome }}
                            </p>
                        </div>

                        {{-- Email --}}
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Email
                            </p>

                            <p class="text-lg">
                                {{ $professor->email ?? 'Não informado' }}
                            </p>
                        </div>

                        {{-- Telefone --}}
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Telefone
                            </p>

                            <p class="text-lg">
                                {{ $professor->telefone ?? 'Não informado' }}
                            </p>
                        </div>

                        {{-- Disciplina --}}
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Disciplina
                            </p>

                            <p class="text-lg font-medium">
                                {{ $professor->disciplina }}
                            </p>
                        </div>

                    </div>

                    {{-- Botões --}}
                    <div class="flex items-center gap-3 mt-8">

                        <a href="{{ route('professores.edit', $professor) }}"
                           class="px-5 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition">
                            Editar
                        </a>

                        <a href="{{ route('professores.index', $professor) }}"
                           class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                            Voltar
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>