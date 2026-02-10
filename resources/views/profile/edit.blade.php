@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-6 md:p-10">
        <!-- Page Header -->
        <div class="mb-8 border-b pb-4">
            <h1 class="text-3xl font-bold text-gray-800">Pengaturan Profil</h1>
            <p class="text-gray-500 mt-1">Kelola informasi akun dan keamanan Anda</p>
        </div>

        @if (session('status'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <!-- Profile Information -->
        <div class="bg-gray-50 rounded-xl p-6 mb-8 border">
            <div class="border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-xl font-bold text-gray-800 text-orange-600"><i class="fas fa-user-circle mr-2"></i>Informasi Profil</h2>
                <p class="text-sm text-gray-500 mt-1">Perbarui informasi profil dan alamat email Anda</p>
            </div>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input id="name" name="name" type="text"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        value="{{ old('name', $user->name) }}" required autofocus>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input id="email" name="email" type="email"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                        <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-sm text-yellow-800">
                                Email Anda belum diverifikasi.
                                <button form="send-verification" class="underline text-yellow-900 hover:text-yellow-700">
                                    Klik di sini untuk mengirim ulang email verifikasi.
                                </button>
                            </p>
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <button type="submit"
                        class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition font-semibold shadow-md">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>

                    @if (session('status') === 'profile-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                            class="text-sm text-green-600 font-medium">
                            <i class="fas fa-check-circle mr-1"></i> Tersimpan!
                        </p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Update Password -->
        <div class="bg-gray-50 rounded-xl p-6 mb-8 border">
            <div class="border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-xl font-bold text-gray-800 text-orange-600"><i class="fas fa-key mr-2"></i>Ubah Password</h2>
                <p class="text-sm text-gray-500 mt-1">Pastikan akun Anda menggunakan password yang kuat</p>
            </div>

            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('put')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        autocomplete="current-password">
                    @error('current_password', 'updatePassword')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                    <input id="password" name="password" type="password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        autocomplete="new-password">
                    @error('password', 'updatePassword')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        autocomplete="new-password">
                    @error('password_confirmation', 'updatePassword')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <button type="submit"
                        class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition font-semibold shadow-md">
                        <i class="fas fa-check mr-2"></i> Ubah Password
                    </button>

                    @if (session('status') === 'password-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                            class="text-sm text-green-600 font-medium">
                            <i class="fas fa-check-circle mr-1"></i> Password diubah!
                        </p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Delete Account -->
        <div class="bg-red-50 rounded-xl p-6 border border-red-100">
            <div class="border-b border-red-200 pb-4 mb-6">
                <h2 class="text-xl font-bold text-red-700"><i class="fas fa-exclamation-triangle mr-2"></i>Hapus Akun</h2>
                <p class="text-sm text-red-600 mt-1">Hapus akun Anda secara permanen</p>
            </div>

            <p class="text-sm text-gray-700 mb-6">
                Setelah akun Anda dihapus, semua data dan informasi akan dihapus secara permanen. Sebelum
                menghapus akun, silakan unduh data atau informasi yang ingin Anda simpan.
            </p>

            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-semibold shadow-md">
                <i class="fas fa-trash-alt mr-2"></i> Hapus Akun
            </button>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-data="{ show: false }"
        x-on:open-modal.window="$event.detail == 'confirm-user-deletion' ? show = true : null"
        x-on:close.stop="show = false" x-on:keydown.escape.window="show = false" x-show="show"
        class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50" style="display: none;">
        <div x-show="show" class="fixed inset-0 transform transition-all" x-on:click="show = false"
            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <div x-show="show"
            class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-md sm:mx-auto"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-900 mb-4">
                    Apakah Anda yakin ingin menghapus akun Anda?
                </h2>

                <p class="text-sm text-gray-600 mb-6">
                    Setelah akun Anda dihapus, semua data dan informasi akan dihapus secara permanen. Masukkan password
                    Anda untuk mengonfirmasi penghapusan akun.
                </p>

                <div class="mb-6">
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" placeholder="Password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    @error('password', 'userDeletion')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" x-on:click="show = false"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection