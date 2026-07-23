<x-app-layout>
    <div x-data="{ activeTab: 'profile' }" class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        {{-- Page Header --}}
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">manage_accounts</span>
                    Pengaturan Profil & Keamanan
                </h2>
                <p class="text-sm text-on-surface-variant mt-1">Kelola data diri, kata sandi, avatar, dan akses akun Anda.</p>
            </div>
        </div>

        <div class="max-w-4xl mx-auto space-y-6">
            {{-- Modern Tab Navigation --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-1.5 shadow-soft flex overflow-x-auto gap-2">
                <button type="button" @click="activeTab = 'profile'" :class="activeTab === 'profile' ? 'bg-primary text-white font-bold shadow-sm' : 'text-slate-600 hover:bg-slate-100'" class="px-5 py-3 rounded-xl text-sm font-label-medium flex items-center gap-2.5 transition-all whitespace-nowrap">
                    <span class="material-symbols-outlined text-[20px]">person</span>
                    Informasi Profil
                </button>
                <button type="button" @click="activeTab = 'security'" :class="activeTab === 'security' ? 'bg-primary text-white font-bold shadow-sm' : 'text-slate-600 hover:bg-slate-100'" class="px-5 py-3 rounded-xl text-sm font-label-medium flex items-center gap-2.5 transition-all whitespace-nowrap">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                    Keamanan & Password
                </button>
                <button type="button" @click="activeTab = 'danger'" :class="activeTab === 'danger' ? 'bg-error text-white font-bold shadow-sm' : 'text-slate-600 hover:bg-red-50 hover:text-error'" class="px-5 py-3 rounded-xl text-sm font-label-medium flex items-center gap-2.5 transition-all whitespace-nowrap ml-auto">
                    <span class="material-symbols-outlined text-[20px]">delete_forever</span>
                    Hapus Akun
                </button>
            </div>

            {{-- Tab 1: Profile Information --}}
            <div x-show="activeTab === 'profile'" class="bg-white rounded-2xl border border-slate-200 shadow-soft p-6 md:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- Tab 2: Update Password --}}
            <div x-show="activeTab === 'security'" style="display: none;" class="bg-white rounded-2xl border border-slate-200 shadow-soft p-6 md:p-8">
                @include('profile.partials.update-password-form')
            </div>

            {{-- Tab 3: Delete Account (Danger Zone) --}}
            <div x-show="activeTab === 'danger'" style="display: none;" class="bg-white rounded-2xl border border-red-200 shadow-soft p-6 md:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
