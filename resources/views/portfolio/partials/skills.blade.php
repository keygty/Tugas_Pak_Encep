@php($skills = \App\Models\Skill::orderBy('id')->get())

@if($skills->isNotEmpty())
<style>
    .skills { margin-top: 90px; }
    .skills .section-title { font-size: 54px; margin-bottom: 14px; }
    .skills__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; }
    .skill { padding: 26px 28px; }
    .skill__head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; margin-bottom: 14px; font-size: 24px; }
    .skill__meta { font-size: 16px; color: var(--muted); font-style: italic; white-space: nowrap; }
    .skill__bar { height: 10px; border-radius: 999px; background: #ecd3d3; overflow: hidden; }
    .skill__fill { height: 100%; border-radius: 999px; background: var(--maroon); }
    @media (max-width: 900px) {
        .skills { margin-top: 60px; }
        .skills .section-title { font-size: 40px; }
    }
</style>

<section id="skills" class="skills">
    <h2 class="section-title">Skills</h2>
    <div class="skills__grid">
        @foreach($skills as $skill)
            <div class="card skill">
                <div class="skill__head">
                    <span>{{ $skill->name }}</span>
                    <span class="skill__meta">{{ $skill->level }}% {{ $skill->note }}</span>
                </div>
                <div class="skill__bar">
                    <div class="skill__fill" style="width: {{ $skill->level }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
