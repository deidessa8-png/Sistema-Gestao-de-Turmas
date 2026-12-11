<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Editar Professor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Cabeçalho da página --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold">
                            Editar dados do professor
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Actualize as informações abaixo.
                        </p>
                    </div>

                    {{-- Mensagem de sucesso --}}
                    @if (session('success'))
                        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-400 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Erros de validação --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <p class="font-semibold mb-2">
                                Corrija os seguintes erros:
                            </p>

                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulário --}}
                    <form
    action="{{ route('professores.update', $professor) }}"
    method="POST"
>
    @csrf
    @method('PUT')

                        {{-- Nome --}}
                        <div class="mb-4">
                            <label
                                for="nome"
                                class="block text-sm font-medium mb-2"
                            >
                                Nome *
                            </label>

                            <input
                                type="text"
                                name="nome"
                                id="nome"
                                value="{{ old('nome', $professor->nome) }}"
                                required
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('nome')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-4">
                            <label
                                for="email"
                                class="block text-sm font-medium mb-2"
                            >
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $professor->email) }}"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('email')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Telefone --}}
                        <div class="mb-4">
                            <label
                                for="telefone"
                                class="block text-sm font-medium mb-2"
                            >
                                Telefone
                            </label>

                            <input
                                type="text"
                                name="telefone"
                                id="telefone"
                                value="{{ old('telefone', $professor->telefone) }}"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('telefone')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Disciplina --}}
                        <div class="mb-6">
                            <label
                                for="disciplina"
                                class="block text-sm font-medium mb-2"
                            >
                                Disciplina *
                            </label>

                            <input
                                type="text"
                                name="disciplina"
                                id="disciplina"
                                value="{{ old('disciplina', $professor->disciplina) }}"
                                required
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('disciplina')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Botões --}}
                        <div class="flex items-center gap-3">

                            <button
                                type="submit"
                                class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition"
                            >
                                Actualizar Professor
                            </button>

                            <a
                                href="{{ route('professores.index') }}"
                                class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition"
                            >
                                Cancelar
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>