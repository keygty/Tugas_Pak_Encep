@extends('layouts.portfolio')

@section('title', 'Kelola Project')

@section('content')
<style>
    .proj-form { display: flex; flex-direction: column; gap: 12px; }
    .proj-form input[type=text], .proj-form input[type=url], .proj-form input[type=file] {
        padding: 10px 12px; border: 1px solid var(--border); border-radius: 12px; background: #fff; font: inherit; color: var(--text);
    }
    .proj-thumb { width: 100%; max-width: 320px; aspect-ratio: 16 / 10; object-fit: cover; object-position: top; border-radius: 14px; border: 1px solid var(--border); }
    .proj-actions { display: flex; gap: 16px; align-items: center; }
</style>

<header class="navbar">
    <div class="container navbar__inner">
        <span class="brand">KELOLA PROJECT</span>
        <nav class="nav">
            <a href="{{ route('admin.edit') }}">&larr; Kembali ke Dashboard</a>
            <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
        </nav>
    </div>
</header>

<main class="container admin">
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <ul class="error" style="margin-bottom:16px">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    @endif

    <h2 class="section-title">Projects</h2>

    @foreach($projects as $project)
        <div class="card form-card" style="max-width:none; margin-bottom:16px">
            <form method="POST" action="{{ route('kelola.update', $project) }}" enctype="multipart/form-data" class="proj-form">
                @csrf
                @method('PUT')

                <label>Judul
                    <input type="text" name="title" value="{{ $project->title }}" required>
                </label>
                <label>Link web (opsional)
                    <input type="url" name="url" value="{{ $project->url }}" placeholder="https://...">
                </label>

                @if($project->image)
                    <img class="proj-thumb" src="{{ asset('storage/' . $project->image) }}" alt="">
                    <label class="check"><input type="checkbox" name="remove_image" value="1"> Hapus gambar ini</label>
                @endif

                <label>{{ $project->image ? 'Ganti gambar' : 'Gambar tampilan web' }} (maks 3 MB)
                    <input type="file" name="image" accept="image/*">
                </label>

                <div class="proj-actions">
                    <button class="btn" type="submit">Simpan</button>
                </div>
            </form>

            <form method="POST" action="{{ route('kelola.destroy', $project) }}" onsubmit="return confirm('Hapus project ini?')">
                @csrf
                @method('DELETE')
                <button class="btn-link danger" type="submit">Hapus project</button>
            </form>
        </div>
    @endforeach

    <h2 class="section-title" style="font-size:36px; margin:36px 0 14px">Tambah project</h2>
    <form method="POST" action="{{ route('kelola.store') }}" enctype="multipart/form-data" class="card form-card proj-form" style="max-width:none">
        @csrf
        <label>Judul
            <input type="text" name="title" required>
        </label>
        <label>Link web (opsional)
            <input type="url" name="url" placeholder="https://...">
        </label>
        <label>Gambar tampilan web (maks 3 MB)
            <input type="file" name="image" accept="image/*">
        </label>
        <button type="submit" class="btn">Tambah Project</button>
    </form>
</main>
@endsection
