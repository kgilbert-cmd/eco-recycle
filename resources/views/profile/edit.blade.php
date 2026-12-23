<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-[#2F4232] leading-tight">
                    Profil Saya
                </h2>
                <p class="text-xs sm:text-sm text-[#5C665E] mt-0.5">
                    Kelola informasi akun, keamanan kata sandi, dan preferensi akun Eco-Recycle Anda.
                </p>
            </div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-[#E2E4DC] bg-white text-[#2F4232] text-xs font-semibold hover:bg-[#E3F5EA] hover:border-[#C6E8D3] transition self-start sm:self-auto">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F3F2EC] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Kartu 1: Informasi Profil -->
            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-[#E2E4DC]">
                <div class="bg-[#F5F4EE] p-5 sm:p-6 rounded-2xl border border-[#E2E4DC]">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Kartu 2: Ubah Kata Sandi -->
            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-[#E2E4DC]">
                <div class="bg-[#F5F4EE] p-5 sm:p-6 rounded-2xl border border-[#E2E4DC]">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Kartu 3: Hapus Akun -->
            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-[#E2E4DC]">
                <div class="bg-[#FAF5F5] p-5 sm:p-6 rounded-2xl border border-[#EEDCDC]">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>