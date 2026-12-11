<x-app-layout>

    {{-- CABEÇALHO DA PÁGINA --}}
    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Alunos
                </h2>

                <p class="text-sm text-white mt-1">
                    Gestão dos alunos registados no sistema.
                </p>
            </div>

            {{-- BOTÃO NOVO ALUNO --}}
            <a
                href="{{ route('alunos.create') }}"
                class="inline-flex items-center justify-center
                       px-5 py-2.5
                       bg-blue-600 hover:bg-blue-700
                       text-white
                       text-sm font-semibold
                       rounded-lg
                       transition duration-200
                       shadow-sm hover:shadow-md
                       w-full sm:w-auto"
            >
                + Novo Aluno
            </a>

        </div>

    </x-slot>


    {{-- CONTEÚDO DA PÁGINA --}}
    <div class="py-8 bg-slate-900 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- MENSAGEM DE SUCESSO --}}
            @if (session('success'))

      
                <div
                    class="mb-6
                           px-4 py-3
                           bg-emerald-600
                           border border-emerald-500
                           text-white
                           rounded-lg
                           shadow-sm"
                >
                    {{ session('success') }}
                </div>

            @endif
      {{-- PESQUISA DE ALUNOS --}}
<div class="mb-6">

    <form
        action="{{ route('alunos.index') }}"
        method="GET"
        class="flex flex-col sm:flex-row gap-3"
    >

        <div class="flex-1">

            <label
                for="pesquisa"
                class="block text-sm font-medium text-white mb-2"
            >
                Pesquisar aluno
            </label>

            <input
                type="text"
                name="pesquisa"
                id="pesquisa"
                value="{{ $pesquisa ?? '' }}"
                placeholder="Nome ou número de processo..."
                class="w-full
                       bg-slate-800
                       border border-slate-700
                       {{-- text-white --}}
                       placeholder-white/60
                       rounded-lg
                       px-4 py-3
                       focus:ring-2
                       focus:ring-blue-500
                       focus:border-blue-500"
            >

        </div>

        <div class="flex items-end gap-2">

            <button
                type="submit"
                class="px-5 py-3
                       bg-blue-600
                       hover:bg-blue-700
                       text-white
                       font-semibold
                       rounded-lg
                       transition"
            >
                Pesquisar
            </button>

            @if (!empty($pesquisa))

                <a
                    href="{{ route('alunos.index') }}"
                    class="px-5 py-3
                           bg-slate-700
                           hover:bg-slate-600
                           text-white
                           font-semibold
                           rounded-lg
                           transition"
                >
                    Limpar
                </a>

            @endif

        </div>

    </form>

</div>

            {{-- TABELA --}}
            <div
                class="bg-slate-800
                       rounded-xl
                       shadow-lg
                       overflow-hidden
                       border border-slate-700"
            >

                {{-- SCROLL HORIZONTAL EM ECRÃS PEQUENOS --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[900px] table-fixed">


                        {{-- CABEÇALHO DA TABELA --}}
                        <thead class="bg-slate-700">

                            <tr>

                                {{-- NOME --}}
                                <th
                                    class="w-[27%]
                                           px-6 py-4
                                           text-left
                                           text-xs
                                           font-semibold
                                           text-white
                                           uppercase
                                           tracking-wider"
                                >
                                    Nome
                                </th>


                                {{-- Nº PROCESSO --}}
                                <th
                                    class="w-[15%]
                                           px-6 py-4
                                           text-left
                                           text-xs
                                           font-semibold
                                           text-white
                                           uppercase
                                           tracking-wider"
                                >
                                    Nº Processo
                                </th>


                                {{-- GÉNERO --}}
                                <th
                                    class="w-[15%]
                                           px-6 py-4
                                           text-left
                                           text-xs
                                           font-semibold
                                           text-white
                                           uppercase
                                           tracking-wider"
                                >
                                    Género
                                </th>


                                {{-- TURMA --}}
                                <th
                                    class="w-[23%]
                                           px-6 py-4
                                           text-left
                                           text-xs
                                           font-semibold
                                           text-white
                                           uppercase
                                           tracking-wider"
                                >
                                    Turma
                                </th>


                                {{-- ACÇÕES --}}
                                <th
                                    class="w-[20%]
                                           px-6 py-4
                                           text-left
                                           text-xs
                                           font-semibold
                                           text-white
                                           uppercase
                                           tracking-wider"
                                >
                                    Acções
                                </th>

                            </tr>

                        </thead>


                        {{-- CORPO DA TABELA --}}
                        <tbody class="divide-y divide-slate-700">


                            {{-- LISTA DE ALUNOS --}}
                            @forelse ($alunos as $aluno)

                                <tr
                                    class="hover:bg-slate-700/50
                                           transition duration-150"
                                >


                                    {{-- NOME --}}
                                    <td class="px-6 py-5 align-middle">

                                        <div
                                            class="text-sm
                                                   font-semibold
                                                   text-white"
                                        >
                                            {{ $aluno->nome }}
                                        </div>

                                        @if ($aluno->email)

                                            <div
                                                class="text-sm
                                                       text-white
                                                       mt-1"
                                            >
                                                {{ $aluno->email }}
                                            </div>

                                        @endif

                                    </td>


                                    {{-- Nº PROCESSO --}}
                                    <td class="px-6 py-5 align-middle">

                                        <span
                                            class="text-sm
                                                   text-white
                                                   whitespace-nowrap"
                                        >
                                            {{ $aluno->numero_processo }}
                                        </span>

                                    </td>


                                    {{-- GÉNERO --}}
                                    <td class="px-6 py-5 align-middle">

                                        <span
                                            class="text-sm
                                                   text-white
                                                   whitespace-nowrap"
                                        >
                                            {{ $aluno->genero }}
                                        </span>

                                    </td>


                                    {{-- TURMA --}}
                                    <td class="px-6 py-5 align-middle">

                                        @if ($aluno->turma)

                                            <div
                                                class="text-sm
                                                       font-semibold
                                                       text-white"
                                            >
                                                {{ $aluno->turma->nome }}
                                            </div>

                                            <div
                                                class="text-sm
                                                       text-white
                                                       mt-1"
                                            >
                                                {{ $aluno->turma->classe_curso }}
                                            </div>

                                        @else

                                            <span
                                                class="text-sm
                                                       text-white"
                                            >
                                                Sem turma
                                            </span>

                                        @endif

                                    </td>


                                    {{-- ACÇÕES --}}
                                    <td class="px-6 py-5 align-middle">

                                        <div
                                            class="flex
                                                   items-center
                                                   gap-2
                                                   whitespace-nowrap"
                                        >


                                            {{-- VER --}}
                                            <a
                                                href="{{ route('alunos.show', $aluno) }}"
                                                class="inline-flex
                                                       items-center
                                                       px-3 py-1.5
                                                       text-sm
                                                       font-medium
                                                       text-white
                                                       bg-slate-700
                                                       hover:bg-slate-600
                                                       rounded-md
                                                       transition"
                                            >
                                                Ver
                                            </a>


                                            {{-- EDITAR --}}
                                            <a
                                                href="{{ route('alunos.edit', $aluno) }}"
                                                class="inline-flex
                                                       items-center
                                                       px-3 py-1.5
                                                       text-sm
                                                       font-medium
                                                       text-white
                                                       bg-blue-600
                                                       hover:bg-blue-700
                                                       rounded-md
                                                       transition"
                                            >
                                                Editar
                                            </a>


                                            {{-- ELIMINAR --}}
                                            <form
                                                action="{{ route('alunos.destroy', $aluno) }}"
                                                method="POST"
                                                onsubmit="return confirm('Tem certeza que deseja eliminar este aluno?');"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex
                                                           items-center
                                                           px-3 py-1.5
                                                           text-sm
                                                           font-medium
                                                           text-white
                                                           bg-red-600
                                                           hover:bg-red-700
                                                           rounded-md
                                                           transition"
                                                >
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>


                            @empty

                                {{-- QUANDO NÃO EXISTEM ALUNOS --}}
                                <tr>

                                    <td
                                        colspan="5"
                                        class="px-6
                                               py-12
                                               text-center
                                               text-white"
                                    >

                                        <div class="text-white">
                                            Não existem alunos registados.
                                        </div>


                                        <a
                                            href="{{ route('alunos.create') }}"
                                            class="inline-flex
                                                   mt-4
                                                   text-white
                                                   bg-blue-600
                                                   hover:bg-blue-700
                                                   px-4 py-2
                                                   rounded-lg
                                                   font-medium
                                                   transition"
                                        >
                                            + Registar primeiro aluno
                                        </a>

                                    </td>

                                </tr>

                            @endforelse


                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>