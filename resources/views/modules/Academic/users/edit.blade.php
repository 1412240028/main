<x-app-layout>
    <div class="p-4 md:p-8">
        <h2 class="font-bold text-2xl mb-4">Edit User</h2>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block font-bold mb-1">Nama</label>
                    <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $user->name) }}" required>
                    @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="mb-4">
                    <label class="block font-bold mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded p-2" value="{{ old('email', $user->email) }}" required>
                    @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="mb-4">
                    <label class="block font-bold mb-1">Password <span class="text-xs text-slate-500 font-normal">(Kosongkan jika tidak ingin diubah)</span></label>
                    <input type="password" name="password" class="w-full border rounded p-2" minlength="8">
                    @error('password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="mb-6">
                    <label class="block font-bold mb-1">Role</label>
                    <select name="role" class="w-full border rounded p-2" required>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="dosen" {{ $user->role == 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="mahasiswa" {{ $user->role == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    </select>
                    @error('role')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded">Perbarui</button>
                    <a href="{{ route('admin.users.index') }}" class="bg-slate-200 px-4 py-2 rounded">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
