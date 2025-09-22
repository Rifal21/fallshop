<x-layouts.app :title="__('Profile')">
    <div class="flex justify-center mt-10">
        <div
            class="w-full max-w-2xl bg-white dark:bg-zinc-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-lg p-6">
            <div class="flex flex-col items-center text-center">
                {{-- Avatar --}}
                @if (auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}"
                        class="w-24 h-24 rounded-full object-cover mb-4">
                @else
                    <div
                        class="w-24 h-24 rounded-full bg-neutral-200 dark:bg-neutral-700 flex items-center justify-center text-2xl font-bold text-black dark:text-white mb-4">
                        {{ strtoupper(auth()->user()->initials()) }}
                    </div>
                @endif

                {{-- Nama --}}
                <h2 class="text-2xl font-semibold mb-1 text-gray-900 dark:text-white">{{ auth()->user()->name }}</h2>

                {{-- Username --}}
                <p class="text-gray-600 dark:text-gray-300 mb-4">{{ auth()->user()->username }}</p>

                {{-- Detail grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full text-left mb-6">
                    {{-- Email --}}
                    <div>
                        <span class="font-semibold text-gray-700 dark:text-gray-300">Email:</span>
                        <p class="text-gray-600 dark:text-gray-400">{{ auth()->user()->email }}</p>
                    </div>

                    {{-- Phone --}}
                    @if (auth()->user()->phone)
                        <div>
                            <span class="font-semibold text-gray-700 dark:text-gray-300">Phone:</span>
                            <p class="text-gray-600 dark:text-gray-400">📞 {{ auth()->user()->phone }}</p>
                        </div>
                    @endif

                    {{-- Address --}}
                    @if (auth()->user()->address)
                        <div>
                            <span class="font-semibold text-gray-700 dark:text-gray-300">Address:</span>
                            <p class="text-gray-600 dark:text-gray-400">🏠 {{ auth()->user()->address }}</p>
                        </div>
                    @endif

                    {{-- Gender --}}
                    @if (auth()->user()->gender)
                        <div>
                            <span class="font-semibold text-gray-700 dark:text-gray-300">Gender:</span>
                            <p class="text-gray-600 dark:text-gray-400">⚧ {{ ucfirst(auth()->user()->gender) }}</p>
                        </div>
                    @endif

                    {{-- Date of Birth --}}
                    @if (auth()->user()->date_of_birth)
                        <div>
                            <span class="font-semibold text-gray-700 dark:text-gray-300">Date of Birth:</span>
                            <p class="text-gray-600 dark:text-gray-400">🎂
                                {{ auth()->user()->date_of_birth->format('d M Y') }}</p>
                        </div>
                    @endif

                    {{-- Role --}}
                    <div>
                        <span class="font-semibold text-gray-700 dark:text-gray-300">Role:</span>
                        <p class="text-gray-600 dark:text-gray-400">{{ ucfirst(auth()->user()->role->name) }}</p>
                    </div>

                    {{-- Status --}}
                    <div class="flex space-x-2">
                        <span class="font-semibold text-gray-700 dark:text-gray-300">Status:</span>
                        <p>
                            <span
                                class="px-3 py-1 rounded-full bg-green-100 dark:bg-green-700 text-green-800 dark:text-green-200 text-sm mb-4">{{ ucfirst(auth()->user()->status) }}</span>
                        </p>
                    </div>

                    {{-- Registrasi --}}
                    <div>
                        <span class="font-semibold text-gray-700 dark:text-gray-300">Bergabung Sejak:</span>
                        <p class="text-gray-600 dark:text-gray-400">{{ auth()->user()->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>

                {{-- Tombol Edit Profile --}}
                <a href="{{ route('profile.edit') }}"
                    class="inline-block px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition">
                    Edit Profile
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
