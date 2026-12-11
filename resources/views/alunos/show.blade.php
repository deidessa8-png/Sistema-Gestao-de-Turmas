<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Detalhes do aluno
                </h2>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Informações completas do aluno.
                </p>
            </div>

            <div class="flex gap-2">

                <a
                    href="{{ route('alunos.edit', $aluno) }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700"
                >
                    Editar
                </a>

                <a
                    href="{{ route('alunos.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-md text-sm font-medium hover:bg-gray-300 dark:hover:bg-gray-600"
                >
                    Voltar
                </a>

            </div>

        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6">

                    {{-- Informações pessoais --}}
                    <div class="mb-8">

                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            Informações pessoais
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Nome
                                </p>

                                <p class="mt-1 text-base font-medium text-gray-900 dark:text-gray-100">
                                    {{ $aluno->nome }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Número de processo
                                </p>

                                <p class="mt-1 text-base font-medium text-gray-900 dark:text-gray-100">
                                    {{ $aluno->numero_processo }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Data de nascimento
                                </p>

                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ \Carbon\Carbon::parse($aluno->data_nascimento)->format('d/m/Y') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Género
                                </p>

                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ $aluno->genero }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Telefone
                                </p>

                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ $aluno->telefone ?: 'Não informado' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Email
                                </p>

                                <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                    {{ $aluno->email ?: 'Não informado' }}
                                </p>
                            </div>

                        </div>

                    </div>

                    {{-- Informações académicas --}}
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-8">

                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            Informações académicas
                        </h3>

                        @if ($aluno->turma)

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Turma
                                    </p>

                                    <p class="mt-1 text-base font-medium text-gray-900 dark:text-gray-100">
                                        {{ $aluno->turma->nome }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Classe / Curso
                                    </p>

                                    <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                        {{ $aluno->turma->classe_curso }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Ano lectivo
                                    </p>

                                    <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                        {{ $aluno->turma->ano_letivo }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Professor
                                    </p>

                                    @if ($aluno->turma->professor)
                                        <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                            {{ $aluno->turma->professor->nome }}
                                        </p>
                                    @else
                                        <p class="mt-1 text-base text-gray-500 dark:text-gray-400">
                                            Não informado
                                        </p>
                                    @endif

                                </div>

                            </div>

                        @else

                            <p class="text-gray-500 dark:text-gray-400">
                                Este aluno não está associado a nenhuma turma.
                            </p>

                        @endif

                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>