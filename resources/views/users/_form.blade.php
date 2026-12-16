@php
    $isEdit = isset($user);
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-input
            name="name"
            label="Nama Lengkap"
            :value="$user->name ?? ''"
            placeholder="Contoh: Dr. Rina Melati"
            :required="true"
        />

        <x-input
            name="email"
            type="email"
            label="Alamat Email"
            :value="$user->email ?? ''"
            placeholder="nama@alexamedika.com"
            :required="true"
        />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-input
            name="password"
            type="password"
            :label="$isEdit ? 'Password Baru (Kosongkan jika tidak diubah)' : 'Password'"
            placeholder="Minimal 8 karakter"
            :required="!$isEdit"
        />

        <x-input
            name="password_confirmation"
            type="password"
            label="Konfirmasi Password"
            placeholder="Ulangi password"
            :required="!$isEdit"
        />
    </div>

    <div>
        <label for="office_access" class="block text-sm font-medium text-slate-700 mb-1">
            Akses Kantor (PostgreSQL RLS) <span class="text-red-500">*</span>
        </label>
        <select id="office_access" name="office_access"
            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
            @php $selectedOffice = old('office_access', $user->office_access ?? 'Jakarta'); @endphp
            <option value="all" {{ $selectedOffice === 'all' ? 'selected' : '' }}>Semua Kantor (ALL)</option>
            <option value="Jakarta" {{ $selectedOffice === 'Jakarta' ? 'selected' : '' }}>Kantor Jakarta</option>
            <option value="Surabaya" {{ $selectedOffice === 'Surabaya' ? 'selected' : '' }}>Kantor Surabaya</option>
        </select>
        @error('office_access')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-2 border-t border-slate-200">
        <p class="text-sm font-medium text-slate-700 mb-3">Hak Akses Halaman & Fitur</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <label class="flex items-center gap-2.5 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50">
                <input type="checkbox" name="can_view_charts" value="1"
                    {{ old('can_view_charts', $user->can_view_charts ?? false) ? 'checked' : '' }}
                    class="rounded text-teal-600 focus:ring-teal-500">
                <span>Dashboard Charts</span>
            </label>

            <label class="flex items-center gap-2.5 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50">
                <input type="checkbox" name="can_view_table" value="1"
                    {{ old('can_view_table', $user->can_view_table ?? false) ? 'checked' : '' }}
                    class="rounded text-teal-600 focus:ring-teal-500">
                <span>Dashboard Data Table</span>
            </label>

            <label class="flex items-center gap-2.5 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50">
                <input type="checkbox" name="can_view_components" value="1"
                    {{ old('can_view_components', $user->can_view_components ?? false) ? 'checked' : '' }}
                    class="rounded text-teal-600 focus:ring-teal-500">
                <span>Component Library</span>
            </label>

            <label class="flex items-center gap-2.5 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50">
                <input type="checkbox" name="can_manage_users" value="1"
                    {{ old('can_manage_users', $user->can_manage_users ?? false) ? 'checked' : '' }}
                    class="rounded text-teal-600 focus:ring-teal-500">
                <span>User Management (Admin)</span>
            </label>
        </div>
    </div>

    <div class="pt-4 flex items-center gap-3">
        <x-button type="submit" variant="primary">
            {{ $isEdit ? 'Simpan Perubahan' : 'Buat User' }}
        </x-button>
        <a href="{{ route('users.index') }}">
            <x-button variant="secondary">Batal</x-button>
        </a>
    </div>
</div>
