<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Two Factor Authentication
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow sm:rounded-lg">

                @if (session('status'))
                    <div class="mb-4 text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                <p class="mb-4">
                    Enable Two Factor Authentication for extra security.
                </p>

                <!-- Enable 2FA -->
                <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                    @csrf

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Enable 2FA
                    </button>
                </form>

                <hr class="my-6">

                <!-- Disable 2FA -->
                <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                    @csrf
                    @method('DELETE')

                    <button class="bg-red-600 text-white px-4 py-2 rounded">
                        Disable 2FA
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>