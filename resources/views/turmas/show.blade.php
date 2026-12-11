<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Detalhes da Turma
                </h2>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Informações da turma seleccionada.
                </p>
            </div>

            <div class="flex gap-2">

                <a
                    href="{{ route('turmas.index') }}"
                    class="px-4 py-2 rounded-lg
                           border border-gray-300
                           text-gray-700 hover:bg-gray-50
                           dark:border-gray-600
                           dark:text-gray-300
                           dark:hover:bg-gray-700"
                >
                    ← Voltar
                </a>

                <a
                    href="{{ route('turmas.edit', $turma) }}"
                    class="px-4 py-2 rounded-lg
                           bg-indigo-600 hover:bg-indigo-700
                           text-white font-medium"
                >
                    Editar
                </a>

            </div>

        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Dados da turma --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6">

                    {{-- <div class="mb-8">

                        <h3 class="text-2xl font-bold text-white dark:text-white">
                            {{ $turma->nome }}
                        </h3>

                        

                    </div> --}}

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Nome --}}
                        <div>
                            <p class="text-sm text-white dark:text-gray-400">
                                Nome da Turma
                            </p>

                            <p class="mt-1 font-medium text-white dark:text-gray-200">
                                {{ $turma->nome }}
                            </p>
                        </div>

                        {{-- Classe --}}
                        <div>
                            <p class="text-sm text-white dark:text-gray-400">
                                Classe / Curso
                            </p>

                            <p class="mt-1 font-medium text-white dark:text-gray-200">
                                {{ $turma->classe_curso }}
                            </p>
                        </div>

                        {{-- Ano Lectivo --}}
                        <div>
                            <p class="text-sm text-white dark:text-gray-400">
                                Ano Lectivo
                            </p>

                            <p class="mt-1 font-medium text-white dark:text-gray-300">
                                {{ $turma->ano_letivo }}
                            </p>
                        </div>

                        {{-- Professor --}}
                        <div>
                            <p class="text-sm text-white dark:text-gray-400">
                                Professor Responsável
                            </p>

                            @if ($turma->professor)

                                <p class="mt-1 font-medium text-white dark:text-gray-200">
                                    {{ $turma->professor->nome }}
                                </p>

                                @if ($turma->professor->disciplina)

                                    <p class="text-sm text-white dark:text-gray-300">
                                        {{ $turma->professor->disciplina }}
                                    </p>

                                @endif

                            @else

                                <p class="mt-1 text-red-500">
                                    Professor não definido
                                </p>

                            @endif

                        </div>

                    </div>

                    {{-- Informações do registo --}}
                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-400">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <p class="text-sm text-gray-100 dark:text-gray-400">
                                    Criada em
                                </p>

                                <p class="mt-1 text-gray-200 dark:text-white">
                                    {{ $turma->created_at?->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-200 dark:text-gray-300">
                                    Última actualização
                                </p>

                                <p class="mt-1 text-gray-200 dark:text-white">
                                    {{ $turma->updated_at?->format('d/m/Y H:i') }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Acção de eliminação --}}
            <div class="mt-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6">

                    <h3 class="font-semibold text-red-300 dark:text-white">
                        Zona de perigo
                    </h3>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        A eliminação desta turma é permanente.
                    </p>

                    <form
                        action="{{ route('turmas.destroy', $turma) }}"
                        method="POST"
                        class="mt-4"
                        onsubmit="return confirm('Tem a certeza de que deseja eliminar esta turma?');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg
                                   bg-red-600 hover:bg-red-700
                                   text-white font-medium"
                        >
                            Eliminar Turma
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>