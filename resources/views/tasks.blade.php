@extends('layout.app')

@section('content')
<div class="container">
    
    <div class="row min-vh-75 align-items-center mb-5">
        <div class="col-md-7">
            <h1 class="display-3 fw-bold">Manage Your Tasks <span style="color: #01FFD4;">Easily.</span></h1>
            <p class="lead opacity-75">Tetap produktif dan teratur dengan aplikasi ToDo minimalis bertema Midnight. Pantau semua tugasmu dalam satu genggaman.</p>
        </div>
        <div class="col-md-5 text-center d-none d-md-block">
            <div style="font-size: 12rem; color: #7A00FF; filter: drop-shadow(0 0 25px #7A00FF);">
                <i class="bi bi-check2-all"></i>
            </div>
        </div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div class="card todo-card p-4 shadow-lg border-0">
                <h3 class="fw-bold mb-3 text-center">Manage Your <span style="color: #01FFD4;">Daily Tasks</span></h3>
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-5">
                            <input type="text" name="title" class="form-control bg-dark text-white border-secondary" placeholder="Nama Tugas..." required>
                        </div>
                        <div class="col-md-4">
                            <input type="datetime-local" name="deadline" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-neon-cyan w-100 fw-bold">TAMBAH</button>
                        </div>
                        <div class="col-12 mt-2">
                            <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="1" placeholder="Deskripsi singkat (opsional)..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show bg-dark text-success border-success mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12 mb-3">
            <h4 class="fw-bold"><i class="bi bi-list-task me-2 text-info"></i> Daftar <span style="color: #01FFD4;">Tugas</span></h4>
            <hr class="opacity-10">
        </div>

        @forelse($todos as $todo)
            <div class="col-md-4 mb-4">
                <div class="card todo-card h-100 p-3 shadow-sm {{ $todo->is_completed ? 'opacity-50' : '' }}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold {{ $todo->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
                            {{ $todo->title }}
                        </h5>
                        <span class="badge rounded-pill {{ $todo->is_completed ? 'bg-success' : 'bg-warning' }} text-dark">
                            {{ $todo->is_completed ? 'Done' : 'Pending' }}
                        </span>
                    </div>
                    
                    <p class="small opacity-75 mb-3">{{ $todo->description ?? '-' }}</p>

                    <div class="mt-auto">
                        <hr class="opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="{{ \Carbon\Carbon::parse($todo->deadline)->isPast() && !$todo->is_completed ? 'text-danger fw-bold' : 'text-info' }}">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $todo->deadline ? \Carbon\Carbon::parse($todo->deadline)->format('d M, H:i') : 'No Limit' }}
                            </small>
                            
                            <div class="d-flex gap-1">
                                <form action="{{ route('tasks.complete', $todo->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success border-0"><i class="bi bi-check-lg"></i></button>
                                </form>

                                <button class="btn btn-sm btn-outline-light border-0" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal{{ $todo->id }}" 
                                        title="Edit Task">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('tasks.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editModal{{ $todo->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-dark border-secondary">
                        <div class="modal-header border-secondary text-white">
                            <h5 class="modal-title fw-bold">Edit Tugas</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('tasks.update', $todo->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body text-start">
                                <div class="mb-3">
                                    <label class="text-white-50 small">Judul Tugas</label>
                                    <input type="text" name="title" class="form-control bg-dark text-white border-secondary" value="{{ $todo->title }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="text-white-50 small">Deskripsi</label>
                                    <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3">{{ $todo->description }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="text-white-50 small">Deadline</label>
                                    <input type="datetime-local" name="deadline" class="form-control bg-dark text-white border-secondary" 
                                    value="{{ $todo->deadline ? \Carbon\Carbon::parse($todo->deadline)->format('Y-m-d\TH:i') : '' }}">
                                </div>
                            </div> <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-neon-cyan px-4 text-dark fw-bold">Update Sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 opacity-25">
                <i class="bi bi-clipboard-plus display-1"></i>
                <h4 class="mt-3">Belum ada rencana hari ini?</h4>
                <p>Tambah tugas pertamamu di atas!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection