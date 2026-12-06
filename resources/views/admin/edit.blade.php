@extends('layouts.portfolio')

@section('title', 'Dashboard Admin')

@section('content')
<header class="navbar">
    <div class="container navbar__inner">
        <span class="brand">DASHBOARD ADMIN</span>
        <nav class="nav">
            <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button class="btn-link">Logout</button>
            </form>
        </nav>
    </div>
</header>

<main class="container admin">
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    {{-- Edit profil --}}
    <h2 class="section-title">Profil</h2>
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="card form-card">
        @csrf
        @method('PUT')

        <label>Nama
            <input type="text" name="name" value="{{ old('name', $profile->name) }}" required>
        </label>
        <label>Fakultas
            <input type="text" name="faculty" value="{{ old('faculty', $profile->faculty) }}" required>
        </label>
        <label>Lokasi
            <input type="text" name="location" value="{{ old('location', $profile->location) }}" required>
        </label>
        <label>Instagram (tombol navbar)
            <input type="text" name="instagram" value="{{ old('instagram', $profile->instagram) }}" placeholder="@username">
        </label>
        <label>Contact (tampil di kartu Contact)
            <input type="text" name="contact" value="{{ old('contact', $profile->contact) }}" placeholder="@username">
        </label>
        <label>Tentang saya
            <textarea name="about" rows="6" required>{{ old('about', $profile->about) }}</textarea>
        </label>
        <label>Foto (maks 2 MB)
            <input type="file" name="photo" accept="image/*">
        </label>
        <img src="{{ $profile->photo_url }}" alt="" class="thumb">

        @if($errors->any())
            <ul class="error">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        @endif

        <button type="submit" class="btn">Simpan Profil</button>
    </form>

    {{-- Projects --}}
    <h2 class="section-title" style="margin-top:56px">Projects</h2>

    @foreach($projects as $project)
        <div class="card item between">
            <span>{{ $project->title }}</span>
            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Hapus project ini?')">
                @csrf
                @method('DELETE')
                <button class="btn-link danger">Hapus</button>
            </form>
        </div>
    @endforeach

    <form method="POST" action="{{ route('admin.projects.store') }}" class="card form-card" style="margin-top:20px">
        @csrf
        <label>Judul project
            <input type="text" name="title" required>
        </label>
        <label>Link (opsional)
            <input type="url" name="url" placeholder="https://...">
        </label>
        <button type="submit" class="btn">Tambah Project</button>
    </form>
</main>
@endsection
