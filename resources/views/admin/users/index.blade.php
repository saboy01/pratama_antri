<x-layout title="Kelola Pengguna">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-700 text-sm mb-2 inline-flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Dashboard
            </a>
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Kelola Pengguna</h1>
                    <p class="text-sm text-slate-500 mt-1">Buat akun operator dan atur aksesnya di sini.</p>
                </div>
                <a href="#buat-akun" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-medium">+ Tambah Akun</a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-lg bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 text-red-800 px-4 py-3">
                <p class="font-medium">Periksa kembali isian berikut:</p>
                <ul class="list-disc ml-5 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section id="buat-akun" class="bg-white rounded-xl border border-slate-200 p-6 mb-8">
            <h2 class="text-lg font-semibold text-slate-900">Buat akun baru</h2>
            <p class="text-sm text-slate-500 mt-1 mb-5">Untuk operator, pilih role Operator dan tentukan lokasinya.</p>
            <form method="POST" action="{{ route('admin.users.store') }}" class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @csrf
                <label class="block text-sm font-medium text-slate-700">Nama
                    <input name="name" value="{{ old('name') }}" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
                </label>
                <label class="block text-sm font-medium text-slate-700">Email
                    <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
                </label>
                <label class="block text-sm font-medium text-slate-700">Role
                    <select name="role" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
                        <option value="operator" {{ old('role', 'operator') === 'operator' ? 'selected' : '' }}>Operator</option>
                        <option value="viewer" {{ old('role') === 'viewer' ? 'selected' : '' }}>Viewer</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-700">Lokasi
                    <select name="location_id" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
                        <option value="">-- Pilih lokasi --</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ (string) old('location_id') === (string) $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-700">Kata sandi awal
                    <input type="password" name="password" required autocomplete="new-password" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
                </label>
                <label class="block text-sm font-medium text-slate-700">Ulangi kata sandi
                    <input type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
                </label>
                <div class="md:col-span-2 lg:col-span-3">
                    <button class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-medium">Buat Akun</button>
                </div>
            </form>
        </section>

        <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">Akun terdaftar</h2>
                <p class="text-sm text-slate-500 mt-1">Ubah data lalu klik Simpan. Kata sandi kosong berarti tidak diubah.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase">Nama</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase">Email</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase">Role</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase">Lokasi</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase">Kata sandi baru (opsional)</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase">Ulangi kata sandi</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($users as $user)
                            <tr>
                                <form id="edit-user-{{ $user->id }}" method="POST" action="{{ route('admin.users.update', $user) }}">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <td class="px-4 py-3"><input form="edit-user-{{ $user->id }}" name="name" value="{{ $user->name }}" required class="w-full min-w-36 border border-slate-300 rounded px-2 py-2"></td>
                                <td class="px-4 py-3"><input form="edit-user-{{ $user->id }}" type="email" name="email" value="{{ $user->email }}" required class="w-full min-w-52 border border-slate-300 rounded px-2 py-2"></td>
                                <td class="px-4 py-3">
                                    <select form="edit-user-{{ $user->id }}" name="role" class="w-full border border-slate-300 rounded px-2 py-2">
                                        <option value="viewer" {{ $user->role === 'viewer' ? 'selected' : '' }}>Viewer</option>
                                        <option value="operator" {{ $user->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <select form="edit-user-{{ $user->id }}" name="location_id" class="w-full min-w-44 border border-slate-300 rounded px-2 py-2">
                                        <option value="">-- Tanpa Lokasi --</option>
                                        @foreach($locations as $loc)
                                            <option value="{{ $loc->id }}" {{ $user->location_id === $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3"><input form="edit-user-{{ $user->id }}" type="password" name="password" autocomplete="new-password" placeholder="Kosongkan bila tetap" class="w-full min-w-48 border border-slate-300 rounded px-2 py-2"></td>
                                <td class="px-4 py-3"><input form="edit-user-{{ $user->id }}" type="password" name="password_confirmation" autocomplete="new-password" class="w-full min-w-48 border border-slate-300 rounded px-2 py-2"></td>
                                <td class="px-4 py-3"><button form="edit-user-{{ $user->id }}" type="submit" class="text-blue-600 hover:text-blue-700 font-medium">Simpan</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layout>
