<x-app-layout>

    {{-- =========================================================
         CABEÇALHO
    ========================================================== --}}
    <x-slot name="header">

        <div>

            <h2 class="text-xl font-bold text-white">
                Sistema de Gestão de Turmas V1.0
            </h2>

            <h1 class="mt-1 text-2xl font-bold text-white sm:text-3xl">
                    Bem-vindo, {{ Auth::user()->name }}
                </h1>

                <p class="mt-2 text-sm text-white">
                    Aqui podes acompanhar o estado actual do sistema.
                </p>

        </div>

    </x-slot>


    {{-- =========================================================
         CONTEÚDO PRINCIPAL
    ========================================================== --}}
    <div class="min-h-screen bg-slate-900 py-8">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">




            {{-- =================================================
                 ESTATÍSTICAS
            ================================================== --}}
            <div class="flex w-full flex-col gap-5 lg:flex-row">


                {{-- =================================================
                     PROFESSORES
                ================================================== --}}
                <a
                    href="{{ route('professores.index') }}"
                    class="group flex-1 rounded-2xl border border-blue-500/30 bg-blue-600 p-6 shadow-lg shadow-blue-950/20 transition duration-200 hover:-translate-y-1 hover:bg-blue-700 hover:shadow-xl"
                >

                    <div class="flex items-center justify-between gap-4">

                        <div>

                            <p class="text-xl font-semibold text-white">
                                Professores
                            </p>

                            <p class="mt-3 text-xl font-bold text-white">
                                {{ $totalProfessores }}
                            </p>

                            <p class="mt-3 text-sm font-medium text-white">
                                Ver professores →
                            </p>

                        </div>


                        <div
                            class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white text-white"
                        >

                            <svg
                                class="h-7 w-7"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5z"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 14l6.16-3.422A12.083 12.083 0 0118 15.5c0 2.485-2.686 4.5-6 4.5s-6-2.015-6-4.5c0-.997.298-1.928.81-2.706"
                                />

                            </svg>

                        </div>

                    </div>

                </a>


                {{-- =================================================
                     TURMAS
                ================================================== --}}
                <a
                    href="{{ route('turmas.index') }}"
                    class="group flex-1 rounded-2xl border border-emerald-500/30 bg-emerald-600 p-6 shadow-lg shadow-emerald-950/20 transition duration-200 hover:-translate-y-1 hover:bg-emerald-700 hover:shadow-xl"
                >

                    <div class="flex items-center justify-between gap-4">

                        <div>

                            <p class="text-xl font-semibold text-white">
                                Turmas
                            </p>

                            <p class="mt-3 text-xl font-bold text-white">
                                {{ $totalTurmas }}
                            </p>

                            <p class="mt-3 text-sm font-medium text-white">
                                Ver turmas →
                            </p>

                        </div>


                        <div
                            class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white"
                        >

                            <svg
                                class="h-7 w-7"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 10h16M4 14h10M4 18h10"
                                />

                            </svg>

                        </div>

                    </div>

                </a>


                {{-- =================================================
                     ALUNOS
                ================================================== --}}
                <a
                    href="{{ route('alunos.index') }}"
                    class="group flex-1 rounded-2xl border border-violet-500/30 bg-violet-600 p-6 shadow-lg shadow-violet-950/20 transition duration-200 hover:-translate-y-1 hover:bg-violet-700 hover:shadow-xl"
                >

                    <div class="flex items-center justify-between gap-4">

                        <div>

                            <p class="text-xl font-semibold text-white">
                                Alunos
                            </p>

                            <p class="mt-3 text-xl font-bold text-white">
                                {{ $totalAlunos }}
                            </p>

                            <p class="mt-3 text-sm font-medium text-white">
                                Ver alunos →
                            </p>

                        </div>


                        <div
                            class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white"
                        >

                            <svg
                                class="h-7 w-7"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"
                                />

                                <circle
                                    cx="9"
                                    cy="7"
                                    r="4"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"
                                />

                            </svg>

                        </div>

                    </div>

                </a>

            </div>

        </div>

    </div>

</x-app-layout>