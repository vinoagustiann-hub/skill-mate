@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Keahlian Saya</h2>
            <p class="text-muted mb-0">Kelola keahlian yang kamu tawarkan kepada siswa lain.</p>
        </div>

        <a href="{{ route('student.my-skills.create') }}"
           class="btn btn-success">
            + Tambah Keahlian
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($userSkills->isEmpty())
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <h5 class="fw-bold">Belum Ada Keahlian</h5>
                <p class="text-muted">
                    Kamu belum menambahkan keahlian untuk ditawarkan.
                </p>
                <a href="{{ route('student.my-skills.create') }}"
                   class="btn btn-success">
                    Tambah Keahlian
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($userSkills as $userSkill)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="fw-bold mb-0">
                                    {{ $userSkill->skill->name }}
                                </h5>

                                <span class="badge rounded-pill
                                    {{ $userSkill->status === 'active'
                                        ? 'bg-success'
                                        : 'bg-secondary' }}">
                                    {{ $userSkill->status === 'active'
                                        ? 'Aktif'
                                        : 'Nonaktif' }}
                                </span>
                            </div>

                            <p class="text-muted">
                                {{ $userSkill->description }}
                            </p>

                            <p class="mb-3">
                                <strong>Tingkat Keahlian:</strong>
                                {{ ucfirst($userSkill->proficiency) }}
                            </p>

                            <form action="{{ route('student.my-skills.toggle-status', $userSkill->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="btn btn-sm w-100
                                    {{ $userSkill->status === 'active'
                                        ? 'btn-outline-danger'
                                        : 'btn-outline-success' }}">
                                    {{ $userSkill->status === 'active'
                                        ? 'Nonaktifkan'
                                        : 'Aktifkan Kembali' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
