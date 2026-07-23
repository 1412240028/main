<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        <div class="max-w-2xl mx-auto">
            {{-- Header --}}
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('admin.users.index') }}" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-xl transition-colors">
                    <span class="material-symbols-outlined text-[24px]">arrow_back</span>
                </a>
                <div>
                    <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Edit User</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Perbarui informasi akun pengguna {{ $user->name }}.</p>
                </div>
            </div>

            {{-- Form Card --}}
            <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-soft">
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ previewUrl: null, removeAvatar: false }">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="remove_avatar" :value="removeAvatar ? '1' : '0'">

                    {{-- Avatar Section --}}
                    <div>
                        <label class="block font-label-medium text-sm text-on-surface mb-2">Foto Profil (Avatar)</label>
                        <div class="flex items-center gap-4">
                            <div class="relative shrink-0">
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="Preview Avatar" class="w-16 h-16 rounded-full object-cover border-2 border-primary shadow-sm" />
                                </template>
                                <template x-if="!previewUrl && !removeAvatar">
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover border-2 border-slate-200 shadow-sm" />
                                </template>
                                <template x-if="!previewUrl && removeAvatar">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 font-bold flex items-center justify-center border-2 border-slate-200">
                                        <span class="material-symbols-outlined text-2xl">account_circle</span>
                                    </div>
                                </template>
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <label for="avatar" class="cursor-pointer bg-slate-100 hover:bg-slate-200 text-slate-700 font-label-medium text-xs px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1.5 border border-slate-200">
                                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                                        Ubah Foto
                                    </label>
                                    <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/jpg,image/webp" class="hidden" @change="
                                        const file = $event.target.files[0];
                                        if (file) {
                                            previewUrl = URL.createObjectURL(file);
                                            removeAvatar = false;
                                        }
                                    ">
                                    @if($user->avatar)
                                        <button type="button" @click="removeAvatar = true; previewUrl = null" x-show="!removeAvatar" class="bg-red-50 hover:bg-red-100 text-error font-label-medium text-xs px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1 border border-red-200">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-400">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                                <x-input-error :messages="$errors->get('avatar')" class="mt-1 text-xs text-error font-medium" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="name" class="block font-label-medium text-sm text-on-surface mb-2">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-error font-medium" />
                    </div>

                    <div>
                        <label for="email" class="block font-label-medium text-sm text-on-surface mb-2">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm font-numeric-token focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-error font-medium" />
                    </div>

                    <div>
                        <label for="password" class="block font-label-medium text-sm text-on-surface mb-2">
                            Kata Sandi (Password) <span class="text-xs text-slate-400 font-normal ml-1">(Kosongkan jika tidak ingin mengubah password)</span>
                        </label>
                        <input type="password" id="password" name="password" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all" placeholder="••••••••" minlength="8" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-error font-medium" />
                    </div>

                    <div>
                        <label for="role" class="block font-label-medium text-sm text-on-surface mb-2">Peran Pengguna (Role)</label>
                        <select id="role" name="role" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all" required>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="dosen" {{ old('role', $user->role) == 'dosen' ? 'selected' : '' }}>Dosen</option>
                            <option value="mahasiswa" {{ old('role', $user->role) == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-1.5 text-xs text-error font-medium" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-label-medium text-sm hover:bg-slate-50 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-white font-label-medium text-sm flex items-center gap-2 shadow-sm transition-all">
                            <span class="material-symbols-outlined text-[18px]">save</span> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
