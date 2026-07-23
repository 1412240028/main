<x-app-layout>
    <div class="p-4 md:p-8">
        <h2 class="font-bold text-2xl mb-4">Tambah User</h2>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block font-bold mb-1">Nama</label>
                    <input type="text" name="name" class="w-full border rounded p-2" required>
                    @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="mb-4">
                    <label class="block font-bold mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded p-2" required>
                    @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="mb-4">
                    <label class="block font-bold mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded p-2" required minlength="8">
                    @error('password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="mb-6">
                    <label class="block font-bold mb-1">Role</label>
                    <select name="role" class="w-full border rounded p-2" required>
                        <option value="admin">Admin</option>
                        <option value="dosen">Dosen</option>
                        <option value="mahasiswa">Mahasiswa</option>
                    </select>
                    @error('role')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded">Simpan</button>
                    <a href="{{ route('admin.users.index') }}" class="bg-slate-200 px-4 py-2 rounded">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
