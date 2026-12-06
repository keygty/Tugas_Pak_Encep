@extends('layouts.portfolio')

@section('title', 'Kelola Skills')

@section('content')
<style>
    .skill-row { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .skill-row input[type=text], .skill-row input[type=number] {
        padding: 10px 12px; border: 1px solid var(--border); border-radius: 12px; background: #fff; font: inherit; color: var(--text);
    }
    .skill-row .w-name { flex: 2; min-width: 140px; }
    .skill-row .w-level { width: 90px; }
    .skill-row .w-note { flex: 1; min-width: 110px; }
</style>

<header class="navbar">
    <div class="container navbar__inner">
        <span class="brand">KELOLA SKILLS</span>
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

    <h2 class="section-title">Skills</h2>

    @foreach($skills as $skill)
        <div class="card item" style="display:block; padding:18px 22px; margin-bottom:12px; font-size:16px">
            <div class="skill-row">
                <form method="POST" action="{{ route('admin.skills.update', $skill) }}" class="skill-row" style="flex:1">
                    @csrf
                    @method('PUT')
                    <input class="w-name" type="text" name="name" value="{{ $skill->name }}" required>
                    <input class="w-level" type="number" name="level" min="0" max="100" value="{{ $skill->level }}" required>
                    <span>%</span>
                    <input class="w-note" type="text" name="note" value="{{ $skill->note }}" placeholder="learning">
                    <button class="btn" type="submit">Simpan</button>
                </form>
                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Hapus skill ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn-link danger" type="submit">Hapus</button>
                </form>
            </div>
        </div>
    @endforeach

    <h2 class="section-title" style="font-size:36px; margin:36px 0 14px">Tambah skill</h2>
    <form method="POST" action="{{ route('admin.skills.store') }}" class="card form-card">
        @csrf
        <div class="skill-row">
            <input class="w-name" type="text" name="name" placeholder="Nama (mis. Laravel)" required>
            <input class="w-level" type="number" name="level" min="0" max="100" placeholder="10" required>
            <span>%</span>
            <input class="w-note" type="text" name="note" placeholder="learning">
        </div>
        <button type="submit" class="btn">Tambah Skill</button>
    </form>
</main>
@endsection
