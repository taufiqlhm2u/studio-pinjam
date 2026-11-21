<x-layout title="Login">
    <div class="min-h-screen flex justify-center items-center">
        <flux:card class="w-100 shadow-rose-100 shadow-lg p-4">
            <flux:heading size="xl" class="text-center">Login Studio Pinjam</flux:heading>
            <flux:separator class="my-4!" />

            <form action="{{ route('login.verif') }}" method="post">
                @csrf
                <div class="mb-3">
                    <flux:input label="Username" name="username" :value="old('username')" placeholder="masukan username" />
                </div>
                <div class="mb-3">
                    <flux:input label="Password" name="password" type="password" viewable placeholder="masukan password" />
                </div>

                <div class="mt-5">
                    <flux:button variant="primary" type="submit" class="w-full">Login</flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</x-layout>