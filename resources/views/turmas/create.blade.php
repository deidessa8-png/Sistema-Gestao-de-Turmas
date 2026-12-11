<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Nova Turma
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Registar uma nova turma no sistema.
            </p>
        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Erros --}}
            @if ($errors->any())

                <div class="mb-6 p-4 rounded-lg
                            bg-red-100 text-red-800
                            dark:bg-red-900/30 dark:text-red-300">

                    <h3 class="font-semibold mb-2">
                        Existem erros no formulário:
                    </h3>

                    <ul class="list-disc list-inside text-sm">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">

                <div class="p-6">

                    <form
                        action="{{ route('turmas.store') }}"
                        method="POST"
                    >

                        @csrf

                        {{-- Nome --}}
                        <div class="mb-6">

                            <label
                                for="nome"
                                class="block text-sm font-medium
                                       text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Nome da Turma *
                            </label>

                            <input
                                type="text"
                                name="nome"
                                id="nome"
                                value="{{ old('nome') }}"
                                placeholder="Ex.: Turma A"
                                required
                                class="w-full rounded-lg border-gray-300
                                       dark:border-gray-600
                                       dark:bg-gray-700
                                       dark:text-white
                                       focus:border-indigo-500
                                       focus:ring-indigo-500"
                            >

                            @error('nome')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Classe / Curso --}}
                        <div class="mb-6">

                            <label
                                for="classe_curso"
                                class="block text-sm font-medium
                                       text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Classe / Curso *
                            </label>

                            <input
                                type="text"
                                name="classe_curso"
                                id="classe_curso"
                                value="{{ old('classe_curso') }}"
                                placeholder="Ex.: 10ª Classe - Informática"
                                required
                                class="w-full rounded-lg border-gray-300
                                       dark:border-gray-600
                                       dark:bg-gray-700
                                       dark:text-white
                                       focus:border-indigo-500
                                       focus:ring-indigo-500"
                            >

                            @error('classe_curso')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Ano Lectivo --}}
                        <div class="mb-6">

                            <label
                                for="ano_letivo"
                                class="block text-sm font-medium
                                       text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Ano Lectivo *
                            </label>

                            <input
                                type="text"
                                name="ano_letivo"
                                id="ano_letivo"
                                value="{{ old('ano_letivo') }}"
                                placeholder="Ex.: 2026/2027"
                                required
                                class="w-full rounded-lg border-gray-300
                                       dark:border-gray-600
                                       dark:bg-gray-700
                                       dark:text-white
                                       focus:border-indigo-500
                                       focus:ring-indigo-500"
                            >

                            @error('ano_letivo')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Professor --}}
                        <div class="mb-6">

                            <label
                                for="professor_id"
                                class="block text-sm font-medium
                                       text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Professor Responsável *
                            </label>

                            <select
                                name="professor_id"
                                id="professor_id"
                                required
                                class="w-full rounded-lg border-gray-300
                                       dark:border-gray-600
                                       dark:bg-gray-700
                                       dark:text-white
                                       focus:border-indigo-500
                                       focus:ring-indigo-500"
                            >

                                <option value="">
                                    -- Seleccione um professor --
                                </option>

                                @foreach ($professores as $professor)

                                    <option
                                        value="{{ $professor->id }}"
                                        {{ old('professor_id') == $professor->id ? 'selected' : '' }}
                                    >
                                        {{ $professor->nome }}
                                        @if ($professor->disciplina)
                                            - {{ $professor->disciplina }}
                                        @endif
                                    </option>

                                @endforeach

                            </select>

                            @if ($professores->isEmpty())

                                <p class="mt-2 text-sm text-amber-600">
                                    Ainda não existem professores registados.
                                    <a
                                        href="{{ route('professores.create') }}"
                                        class="font-medium underline"
                                    >
                                        Cadastrar professor
                                    </a>
                                </p>

                            @endif

                            @error('professor_id')
                                <p class="mt-1 text-sm text-white">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Botões --}}
                        <div class="flex items-center justify-end gap-3">

                            <a
                                href="{{ route('turmas.index') }}"
                                class="px-4 py-2 rounded-lg
                                       border border-gray-300
                                       text-gray-700
                                       hover:bg-gray-50
                                       dark:border-gray-600
                                       dark:text-gray-300
                                       dark:hover:bg-gray-700"
                            >
                                Cancelar
                            </a>

                            <button
                                type="submit"
                                class="px-5 py-2 rounded-lg
                                       bg-indigo-600 hover:bg-indigo-700
                                       text-white font-medium
                                       transition"
                            >
                                Guardar Turma
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>