<x-app-layout>

    {{-- CABEÇALHO DA PÁGINA --}}
    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>

                <h2 class="font-semibold text-xl text-white leading-tight">
                    Gestão de Turmas
                </h2>

                <p class="text-sm text-white mt-1">
                    Lista de todas as turmas registadas no sistema.
                </p>

            </div>


            {{-- BOTÃO NOVA TURMA --}}
            <a
                href="{{ route('turmas.create') }}"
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
                + Nova Turma
            </a>

        </div>

    </x-slot>


    {{-- CONTEÚDO --}}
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


            {{-- CARTÃO PRINCIPAL --}}
            <div
                class="bg-slate-800
                       rounded-xl
                       shadow-lg
                       overflow-hidden
                       border border-slate-700"
            >

                <div class="p-6">


                    @if ($turmas->count())


                        {{-- CABEÇALHO DA TABELA --}}
                        <div
                            class="flex flex-col sm:flex-row
                                   sm:items-center
                                   sm:justify-between
                                   gap-3
                                   mb-6"
                        >

                            <div>

                                <h3
                                    class="text-lg
                                           font-semibold
                                           text-white"
                                >
                                    Turmas registadas
                                </h3>

                                <p
                                    class="text-sm
                                           text-white
                                           mt-1"
                                >
                                    Total: {{ $turmas->count() }} turma(s)
                                </p>

                            </div>

                        </div>


                        {{-- TABELA --}}
                        <div class="overflow-x-auto">

                            <table
                                class="w-full
                                       min-w-[900px]
                                       table-fixed
                                       text-sm"
                            >


                                {{-- CABEÇALHO --}}
                                <thead class="bg-slate-700">

                                    <tr>


                                        {{-- TURMA --}}
                                        <th
                                            scope="col"
                                            class="w-[22%]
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


                                        {{-- CLASSE / CURSO --}}
                                        <th
                                            scope="col"
                                            class="w-[22%]
                                                   px-6 py-4
                                                   text-left
                                                   text-xs
                                                   font-semibold
                                                   text-white
                                                   uppercase
                                                   tracking-wider"
                                        >
                                            Classe / Curso
                                        </th>


                                        {{-- ANO LECTIVO --}}
                                        <th
                                            scope="col"
                                            class="w-[16%]
                                                   px-6 py-4
                                                   text-left
                                                   text-xs
                                                   font-semibold
                                                   text-white
                                                   uppercase
                                                   tracking-wider"
                                        >
                                            Ano Lectivo
                                        </th>


                                        {{-- PROFESSOR --}}
                                        <th
                                            scope="col"
                                            class="w-[22%]
                                                   px-6 py-4
                                                   text-left
                                                   text-xs
                                                   font-semibold
                                                   text-white
                                                   uppercase
                                                   tracking-wider"
                                        >
                                            Professor
                                        </th>


                                        {{-- ACÇÕES --}}
                                        <th
                                            scope="col"
                                            class="w-[18%]
                                                   px-6 py-4
                                                   text-right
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


                                {{-- CORPO --}}
                                <tbody class="divide-y divide-slate-700">


                                    @foreach ($turmas as $turma)

                                        <tr
                                            class="hover:bg-slate-700/50
                                                   transition duration-150"
                                        >


                                            {{-- TURMA --}}
                                            <td class="px-6 py-5 align-middle">

                                                <div
                                                    class="text-sm
                                                           font-semibold
                                                           text-white"
                                                >
                                                    {{ $turma->nome }}
                                                </div>

                                            </td>


                                            {{-- CLASSE / CURSO --}}
                                            <td class="px-6 py-5 align-middle">

                                                <span
                                                    class="text-sm
                                                           text-white"
                                                >
                                                    {{ $turma->classe_curso }}
                                                </span>

                                            </td>


                                            {{-- ANO LECTIVO --}}
                                            <td class="px-6 py-5 align-middle">

                                                <span
                                                    class="text-sm
                                                           text-white
                                                           whitespace-nowrap"
                                                >
                                                    {{ $turma->ano_letivo }}
                                                </span>

                                            </td>


                                            {{-- PROFESSOR --}}
                                            <td class="px-6 py-5 align-middle">

                                                @if ($turma->professor)

                                                    <div
                                                        class="text-sm
                                                               font-semibold
                                                               text-white"
                                                    >
                                                        {{ $turma->professor->nome }}
                                                    </div>


                                                    @if ($turma->professor->disciplina)

                                                        <div
                                                            class="text-sm
                                                                   text-white
                                                                   mt-1"
                                                        >
                                                            {{ $turma->professor->disciplina }}
                                                        </div>

                                                    @endif

                                                @else

                                                    <span
                                                        class="text-sm
                                                               text-white"
                                                    >
                                                        Professor não definido
                                                    </span>

                                                @endif

                                            </td>


                                            {{-- ACÇÕES --}}
                                            <td class="px-6 py-5 align-middle">

                                                <div
                                                    class="flex
                                                           items-center
                                                           justify-end
                                                           gap-2
                                                           whitespace-nowrap"
                                                >


                                                    {{-- VER --}}
                                                    <a
                                                        href="{{ route('turmas.show', $turma) }}"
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
                                                        href="{{ route('turmas.edit', $turma) }}"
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
                                                        action="{{ route('turmas.destroy', $turma) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Tem a certeza de que deseja eliminar esta turma?');"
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

                                    @endforeach


                                </tbody>

                            </table>

                        </div>


                    @else


                        {{-- ESTADO VAZIO --}}
                        <div
                            class="text-center
                                   py-16"
                        >

                            <div
                                class="flex
                                       items-center
                                       justify-center
                                       w-16 h-16
                                       mx-auto
                                       mb-5
                                       bg-slate-700
                                       rounded-full"
                            >

                                <span class="text-3xl">
                                    🎓
                                </span>

                            </div>


                            <h3
                                class="text-lg
                                       font-semibold
                                       text-white"
                            >
                                Nenhuma turma registada
                            </h3>


                            <p
                                class="mt-2
                                       text-sm
                                       text-white"
                            >
                                Ainda não existe nenhuma turma registada no sistema.
                            </p>


                            <a
                                href="{{ route('turmas.create') }}"
                                class="inline-flex
                                       items-center
                                       justify-center
                                       mt-6
                                       px-5 py-2.5
                                       bg-blue-600
                                       hover:bg-blue-700
                                       text-white
                                       text-sm
                                       font-semibold
                                       rounded-lg
                                       transition"
                            >
                                + Criar primeira turma
                            </a>

                        </div>


                    @endif


                </div>

            </div>

        </div>

    </div>

</x-app-layout>