@extends('layouts.admin')

@section('title', $apparatus->exists ? 'Edit Aparatur Desa' : 'Tambah Aparatur Desa')
@section('page_heading', 'Formulir Aparatur')
@section('page_subheading', $apparatus->exists ? 'Perbarui informasi data aparatur desa.' : 'Formulir pendaftaran aparatur desa baru.')

@section('content')
    <div class="panel-card" style="max-width: 800px; margin: 0 auto;">
        <div class="panel-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 24px;">
            <h2 class="panel-title">
                <i class="fa-solid {{ $apparatus->exists ? 'fa-user-pen' : 'fa-user-plus' }}" style="margin-right: 8px; color: var(--accent-color);"></i>
                {{ $apparatus->exists ? 'Edit Data Aparatur' : 'Tambah Data Aparatur Baru' }}
            </h2>
        </div>

        <form action="{{ $apparatus->exists ? route('admin.apparatus.update', $apparatus->id) : route('admin.apparatus.store') }}" 
              method="POST"
              enctype="multipart/form-data">
              
            @csrf

            @if($apparatus->exists)
                @method('PUT')
            @endif

            <!-- Name -->
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap & Gelar</label>

                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    class="form-control @error('name') is-invalid @enderror" 
                    placeholder="Contoh: Drs. Bambang Wijaya, M.Si" 
                    value="{{ old('name', $apparatus->name) }}" 
                    required
                >

                @error('name')
                    <span class="form-error">
                        <i class="fa-solid fa-triangle-exclamation"></i> 
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Role -->
            <div class="form-group">
                <label for="role" class="form-label">Jabatan Struktural</label>

                <input 
                    type="text" 
                    name="role" 
                    id="role" 
                    class="form-control @error('role') is-invalid @enderror" 
                    placeholder="Contoh: Kepala Desa / Sekretaris Desa / Kasi Pelayanan" 
                    value="{{ old('role', $apparatus->role) }}" 
                    required
                >

                @error('role')
                    <span class="form-error">
                        <i class="fa-solid fa-triangle-exclamation"></i> 
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- FontAwesome Icon -->
            <div class="form-group">
                <label for="icon" class="form-label">
                    Ikon Perwakilan (FontAwesome class)
                </label>

                <div style="display: flex; gap: 10px; align-items: center;">
                    <input 
                        type="text" 
                        name="icon" 
                        id="icon" 
                        class="form-control @error('icon') is-invalid @enderror" 
                        placeholder="Contoh: fa-user-tie, fa-building-user, fa-user-shield" 
                        value="{{ old('icon', $apparatus->icon ?? 'fa-user') }}" 
                        required
                    >

                    <span style="font-size: 1.5rem; color: var(--accent-color); min-width: 40px; text-align: center;">
                        <i class="fa-solid {{ old('icon', $apparatus->icon ?? 'fa-user') }}" id="iconPreview"></i>
                    </span>
                </div>

                <small style="color: var(--text-muted); display: block; margin-top: 6px;">
                    Gunakan class dari FontAwesome 6 (solid).
                </small>

                @error('icon')
                    <span class="form-error">
                        <i class="fa-solid fa-triangle-exclamation"></i> 
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Upload Photo -->
            <div class="form-group">
                <label for="photo" class="form-label">
                    Foto Aparatur
                </label>

                <input 
                    type="file" 
                    name="photo" 
                    id="photo" 
                    class="form-control @error('photo') is-invalid @enderror"
                    accept="image/*"
                >

                @error('photo')
                    <span class="form-error">
                        <i class="fa-solid fa-triangle-exclamation"></i> 
                        {{ $message }}
                    </span>
                @enderror

                <div style="margin-top: 15px;">
                    <img 
                        id="photoPreview"
                        src="{{ $apparatus->photo ? asset('storage/' . $apparatus->photo) : '#' }}"
                        alt="Preview"
                        style="
                            width: 120px;
                            border-radius: 12px;
                            display: {{ $apparatus->photo ? 'block' : 'none' }};
                            object-fit: cover;
                        "
                    >
                </div>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="desc" class="form-label">
                    Tugas / Deskripsi Singkat
                </label>

                <textarea 
                    name="desc" 
                    id="desc" 
                    rows="4" 
                    class="form-control @error('desc') is-invalid @enderror" 
                    placeholder="Deskripsikan secara singkat fungsi jabatan atau profil dinas yang bersangkutan..." 
                    required
                >{{ old('desc', $apparatus->desc) }}</textarea>

                @error('desc')
                    <span class="form-error">
                        <i class="fa-solid fa-triangle-exclamation"></i> 
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email" class="form-label">
                    Alamat Email Kontak (Opsional)
                </label>

                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    placeholder="Contoh: bambang@desa.go.id" 
                    value="{{ old('email', $apparatus->email) }}"
                >

                @error('email')
                    <span class="form-error">
                        <i class="fa-solid fa-triangle-exclamation"></i> 
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                
                <a href="{{ route('admin.apparatus.index') }}" class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> 
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ICON PREVIEW
    const iconInput = document.getElementById('icon');
    const iconPreview = document.getElementById('iconPreview');

    if (iconInput && iconPreview) {
        iconInput.addEventListener('input', function () {

            const iconName = iconInput.value.trim();

            if (iconName === '') {
                iconPreview.className = 'fa-solid fa-user';
            } else {
                iconPreview.className = 'fa-solid ' + iconName;
            }
        });
    }

    // PHOTO PREVIEW
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');

    if (photoInput && photoPreview) {

        photoInput.addEventListener('change', function (e) {

            const file = e.target.files[0];

            if (file) {
                photoPreview.src = URL.createObjectURL(file);
                photoPreview.style.display = 'block';
            }
        });
    }

});
</script>
@endsection