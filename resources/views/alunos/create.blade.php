<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Novo aluno
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Registar um novo aluno no sistema.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6">

                    {{-- Erros de validação --}}
                    @if ($errors->any())
                        <div class="mb-6 rounded-lg bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 px-4 py-3 text-red-800 dark:text-red-200">

                            <p class="font-semibold mb-2">
                                Corrija os seguintes erros:
                            </p>

                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif

                    <form
                        action="{{ route('alunos.store') }}"
                        method="POST"
                    >

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- Nome --}}
                            <div class="md:col-span-2">

                                <label
                                    for="nome"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                >
                                    Nome *
                                </label>

                                <input
                                    type="text"
                                    name="nome"
                                    id="nome"
                                    value="{{ old('nome') }}"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Nome completo do aluno"
                                >

                                @error('nome')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- Número de processo --}}
                            <div>

                                <label
                                    for="numero_processo"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                >
                                    Número de processo *
                                </label>

                                <input
                                    type="text"
                                    name="numero_processo"
                                    id="numero_processo"
                                    value="{{ old('numero_processo') }}"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Ex.: PROC-001"
                                >

                                @error('numero_processo')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- Data de nascimento --}}
                            <div>

                                <label
                                    for="data_nascimento"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                >
                                    Data de nascimento *
                                </label>

                                <input
                                    type="date"
                                    name="data_nascimento"
                                    id="data_nascimento"
                                    value="{{ old('data_nascimento') }}"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                >

                                @error('data_nascimento')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- Género --}}
                            <div>

                                <label
                                    for="genero"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                >
                                    Género *
                                </label>

                                <select
                                    name="genero"
                                    id="genero"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                >

                                    <option value="">
                                        Seleccione o género
                                    </option>

                                    <option value="Masculino" {{ old('genero') == 'Masculino' ? 'selected' : '' }}>
                                        Masculino
                                    </option>

                                    <option value="Feminino" {{ old('genero') == 'Feminino' ? 'selected' : '' }}>
                                        Feminino
                                    </option>

                                </select>

                                @error('genero')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- Telefone --}}
                            <div>

                                <label
                                    for="telefone"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                >
                                    Telefone
                                </label>

                                <input
                                    type="text"
                                    name="telefone"
                                    id="telefone"
                                    value="{{ old('telefone') }}"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Ex.: 936456190"
                                >

                                @error('telefone')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- Email --}}
                            <div>

                                <label
                                    for="email"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                >
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="aluno@email.com"
                                >

                                @error('email')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- Turma --}}
                            <div class="md:col-span-2">

                                <label
                                    for="turma_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                                >
                                    Turma *
                                </label>

                                <select
                                    name="turma_id"
                                    id="turma_id"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                >

                                    <option value="">
                                        Seleccione uma turma
                                    </option>

                                    @foreach ($turmas as $turma)

                                        <option
                                            value="{{ $turma->id }}"
                                            {{ old('turma_id') == $turma->id ? 'selected' : '' }}
                                        >
                                            {{ $turma->nome }}
                                            — {{ $turma->classe_curso }}
                                            — {{ $turma->ano_letivo }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('turma_id')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                                        {{ $message }}
                                    </p>
                                @enderror

                                @if ($turmas->count() === 0)
                                    <p class="mt-2 text-sm text-yellow-600 dark:text-yellow-400">
                                        Não existem turmas registadas. Crie uma turma antes de registar um aluno.
                                    </p>
                                @endif

                            </div>

                        </div>

                        {{-- Botões --}}
                        <div class="flex items-center justify-end gap-3 mt-8">

                            <a
                                href="{{ route('alunos.index') }}"
                                class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 transition"
                            >
                                Cancelar
                            </a>

                            <button
                                type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition"
                            >
                                Guardar aluno
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>