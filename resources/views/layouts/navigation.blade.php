<nav
    x-data="{ open: false }"
    class="bg-slate-900 dark:bg-slate-950 border-b border-slate-700/60 shadow-lg"
>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-20">

            {{-- =====================================================
                 LADO ESQUERDO
            ====================================================== --}}
            <div class="flex items-center">

                {{-- LOGO --}}
                <div class="shrink-0 flex items-center">

                    <a
                        href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 group"
                    >

                        {{-- Área do logo --}}
                        {{-- <div
                            class="flex items-center justify-center w-12 h-12 rounded-xl bg-white shadow-md overflow-hidden"
                        >
                             <x-application-logo
                                class="w-12 h-12 object-contain rounded-full"
                            /> 
                        </div> --}}


                        {{-- Nome do sistema --}}
                        <div class="hidden sm:block leading-tight">

                            <div class="text-sm font-bold text-white tracking-wide">
                                REDE EIFFEL
                            </div>

                            <div class="text-xs text-slate-400">
                                Gestão de Turma
                            </div>

                        </div>

                    </a>

                </div>


                {{-- =================================================
                     MENU DESKTOP
                ================================================== --}}
                <div class="hidden sm:flex items-center ml-8 gap-1">


                    {{-- Dashboard --}}
                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="!border-0 !text-slate-300 hover:!text-white hover:!bg-slate-800 rounded-lg px-4 py-2 transition-all duration-200"
                    >

                        <div class="flex items-center gap-2">

                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 12l9-9 9 9M5 10v10h14V10M9 21v-6h6v6"
                                />
                            </svg>

                            <span>
                                Dashboard
                            </span>

                        </div>

                    </x-nav-link>


                    {{-- Professores --}}
                    <x-nav-link
                        :href="route('professores.index')"
                        :active="request()->routeIs('professores.*')"
                        class="!border-0 !text-slate-300 hover:!text-white hover:!bg-slate-800 rounded-lg px-4 py-2 transition-all duration-200"
                    >

                        <div class="flex items-center gap-2">

                            <svg
                                class="w-5 h-5"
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

                            <span>
                                Professores
                            </span>

                        </div>

                    </x-nav-link>


                    {{-- Turmas --}}
                    <x-nav-link
                        :href="route('turmas.index')"
                        :active="request()->routeIs('turmas.*')"
                        class="!border-0 !text-slate-300 hover:!text-white hover:!bg-slate-800 rounded-lg px-4 py-2 transition-all duration-200"
                    >

                        <div class="flex items-center gap-2">

                            <svg
                                class="w-5 h-5"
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

                            <span>
                                Turmas
                            </span>

                        </div>

                    </x-nav-link>


                    {{-- Alunos --}}
                    <x-nav-link
                        :href="route('alunos.index')"
                        :active="request()->routeIs('alunos.*')"
                        class="!border-0 !text-slate-300 hover:!text-white hover:!bg-slate-800 rounded-lg px-4 py-2 transition-all duration-200"
                    >

                        <div class="flex items-center gap-2">

                            <svg
                                class="w-5 h-5"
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

                            <span>
                                Alunos
                            </span>

                        </div>

                    </x-nav-link>

                </div>

            </div>


            {{-- =====================================================
                 LADO DIREITO
            ====================================================== --}}
            <div class="hidden sm:flex sm:items-center">

                <x-dropdown align="right" width="48">

                    {{-- Utilizador --}}
                    <x-slot name="trigger">

                        <button
                            class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition-all duration-200 focus:outline-none"
                        >

                            {{-- Avatar --}}
                            <div
                                class="flex items-center justify-center w-9 h-9 rounded-full bg-blue-600 text-white shadow-md"
                            >

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5.121 17.804A9 9 0 1118.879 6.196 9 9 0 015.12 17.804z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 9a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>

                            </div>


                            {{-- Nome --}}
                            <div class="text-left">

                                <div class="text-sm font-semibold text-white">
                                    {{ Auth::user()->name }}
                                </div>

                                <div class="text-xs text-slate-400">
                                    Administrador
                                </div>

                            </div>


                            {{-- Seta --}}
                            <svg
                                class="w-4 h-4 text-slate-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>

                        </button>

                    </x-slot>


                    {{-- Dropdown --}}
                    <x-slot name="content">

                        {{-- Perfil --}}
                        <x-dropdown-link :href="route('profile.edit')">

                            <div class="flex items-center gap-2">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5.121 17.804A9 9 0 1118.879 6.196 9 9 0 015.12 17.804z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 9a3 3 0 11-6 0 3 3 0 01-6 0z"
                                    />

                                </svg>

                                Perfil

                            </div>

                        </x-dropdown-link>


                        {{-- Terminar sessão --}}
                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >

                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >

                                <div class="flex items-center gap-2 text-red-600 dark:text-red-400">

                                    <svg
                                        class="w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 5V4a1 1 0 00-1-1H5a1 1 0 00-1 1v16a1 1 0 001 1h7a1 1 0 001-1v-1"
                                        />

                                    </svg>

                                    Terminar sessão

                                </div>

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>


            {{-- =====================================================
                 MENU MOBILE
            ====================================================== --}}
            <div class="-me-2 flex items-center sm:hidden">

                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none transition"
                >

                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24"
                    >

                        <path
                            :class="{'hidden': open, 'inline-flex': ! open}"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{'hidden': ! open, 'inline-flex': open}"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </button>

            </div>

        </div>

    </div>


    {{-- =============================================================
         NAVEGAÇÃO MOBILE
    ============================================================== --}}
    <div
        x-show="open"
        x-transition
        class="sm:hidden border-t border-slate-700 bg-slate-900"
    >

        <div class="px-4 pt-4 pb-3 space-y-1">


            {{-- Dashboard --}}
            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')"
            >
                Dashboard
            </x-responsive-nav-link>


            {{-- Professores --}}
            <x-responsive-nav-link
                :href="route('professores.index')"
                :active="request()->routeIs('professores.*')"
            >
                Professores
            </x-responsive-nav-link>


            {{-- Turmas --}}
            <x-responsive-nav-link
                :href="route('turmas.index')"
                :active="request()->routeIs('turmas.*')"
            >
                Turmas
            </x-responsive-nav-link>


            {{-- Alunos --}}
            <x-responsive-nav-link
                :href="route('alunos.index')"
                :active="request()->routeIs('alunos.*')"
            >
                Alunos
            </x-responsive-nav-link>

        </div>


        {{-- Utilizador mobile --}}
        <div class="border-t border-slate-700 px-4 py-4">

            <div class="mb-3">

                <div class="font-semibold text-white">
                    {{ Auth::user()->name }}
                </div>

                <div class="text-sm text-slate-400">
                    {{ Auth::user()->email }}
                </div>

            </div>


            <div class="space-y-1">

                <x-responsive-nav-link
                    :href="route('profile.edit')"
                >
                    Perfil
                </x-responsive-nav-link>


                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Terminar sessão
                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>

</nav>