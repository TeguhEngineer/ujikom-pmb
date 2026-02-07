<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fi fi-rs-user text-2xl leading-none relative"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Profile</h2>
        </div>

        <div class="flex gap-2 items-center">
            <i class="fi fi-rs-home text-sm"></i>
            <a href="{{ route('dashboard') }}" class="text-gray-800 text-sm gap-2">Dashboard</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-600 text-sm">Profile</span>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4">
            <x-toast-success>{{ session('success') }}</x-toast-success>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4">
            <x-toast-danger>{{ session('error') }}</x-toast-danger>
        </div>
    @endif

    <div class="my-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        <!-- Card 1: Profile Information -->
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">
                <i class="fi fi-rs-user-pen text-sm mr-2"></i>
                Informasi Profile
            </h2>
            <p class="mt-1 text-sm text-gray-600">Perbarui informasi profil dan alamat email akun Anda.</p>

            <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('patch')

                <div>
                    <x-label for="name" required>Nama Lengkap</x-label>
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                        :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-error-message for="name" />
                </div>

                <div>
                    <x-label for="email" required>Email</x-label>
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                        :value="old('email', $user->email)" required autocomplete="email" />
                    <x-error-message for="email" />
                </div>

                <div>
                    <x-label for="telepon">Nomor Telepon</x-label>
                    <x-text-input id="telepon" name="telepon" type="text" class="mt-1 block w-full"
                        :value="old('telepon', $user->telepon)" autocomplete="tel" placeholder="08123456789" />
                    <x-error-message for="telepon" />
                </div>

                <div class="flex items-center gap-4">
                    <x-btn-primary type="submit">
                        <i class="fi fi-rs-disk mr-2"></i>
                        Simpan Perubahan
                    </x-btn-primary>

                    @if (session('status') === 'profile-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                            class="text-sm text-green-600 flex items-center">
                            <i class="fi fi-rs-check-circle mr-1"></i>
                            Berhasil disimpan!
                        </p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Card 2: Update Password -->
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">
                <i class="fi fi-rs-lock text-sm mr-2"></i>
                Ubah Password
            </h2>
            <p class="mt-1 text-sm text-gray-600">Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.</p>

            <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('put')

                <div>
                    <x-label for="current_password" required>Password Saat Ini</x-label>
                    <x-text-input id="current_password" name="current_password" type="password"
                        class="mt-1 block w-full" autocomplete="current-password" />
                    <x-error-message for="current_password" />
                </div>

                <div>
                    <x-label for="password" required>Password Baru</x-label>
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                        autocomplete="new-password" />
                    <x-error-message for="password" />
                </div>

                <div>
                    <x-label for="password_confirmation" required>Konfirmasi Password Baru</x-label>
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                        class="mt-1 block w-full" autocomplete="new-password" />
                    <x-error-message for="password_confirmation" />
                </div>

                <div class="flex items-center gap-4">
                    <x-btn-primary type="submit">
                        <i class="fi fi-rs-disk mr-2"></i>
                        Ubah Password
                    </x-btn-primary>

                    @if (session('status') === 'password-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                            class="text-sm text-green-600 flex items-center">
                            <i class="fi fi-rs-check-circle mr-1"></i>
                            Password berhasil diubah!
                        </p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Card 3: Delete Account -->
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                <i class="fi fi-rs-trash text-sm mr-2"></i>
                Hapus Akun
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen.
            </p>

            <div class="mt-6">
                <x-btn-danger x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                    <i class="fi fi-rs-trash mr-2"></i>
                    Hapus Akun
                </x-btn-danger>
            </div>

            <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                    @csrf
                    @method('delete')

                    <h2 class="text-lg font-medium text-gray-900">
                        Apakah Anda yakin ingin menghapus akun Anda?
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. 
                        Silakan masukkan password Anda untuk mengkonfirmasi bahwa Anda ingin menghapus akun secara permanen.
                    </p>

                    <div class="mt-6">
                        <x-label for="password" value="Password" class="sr-only" />

                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-3/4"
                            placeholder="Masukkan password Anda" />

                        <x-error-message class="mt-2" :messages="$errors->userDeletion->get('password')" />
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <x-btn-secondary x-on:click="$dispatch('close')">
                            Batal
                        </x-btn-secondary>

                        <x-btn-danger type="submit">
                            <i class="fi fi-rs-trash mr-2"></i>
                            Hapus Akun
                        </x-btn-danger>
                    </div>
                </form>
            </x-modal>
        </div>
    </div>
</x-app-layout>
