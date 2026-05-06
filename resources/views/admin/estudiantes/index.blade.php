@extends('adminlte::page')

@section('content_header')
    <h1><b>Listado de estudiantes</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary shadow">
                <div class="card-header">
                    <h3 class="card-title">Estudiantes registrados</h3>
                    <div class="card-tools">
                        <a href="{{ url('/admin/estudiantes/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Crear nuevo estudiante
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Nro</th>
                                <th>R.U.</th>
                                <th>Estudiante</th>
                                <th>C.I.</th>
                                <th>Género</th>
                                <th>Tutor (PPFF)</th>
                                <th>Foto</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($estudiantes as $estudiante)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-weight-bold">{{ $estudiante->registro_universitario }}</td>
                                    <td class="text-uppercase">
                                        {{ $estudiante->persona->ap_paterno }}
                                        {{ $estudiante->persona->ap_materno }}
                                        {{ $estudiante->persona->nombres }}
                                    </td>
                                    <td>{{ $estudiante->persona->ci }}</td>
                                    <td class="text-center">{{ $estudiante->persona->sexo == 'M' ? 'M' : 'F' }}</td>
                                    <td>
                                        @if ($estudiante->ppff)
                                            {{ $estudiante->ppff->persona->nombres }}
                                            <br><small
                                                class="badge badge-secondary">{{ $estudiante->ppff->parentesco }}</small>
                                        @else
                                            <span class="text-muted small">Independiente</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <img src="{{ $estudiante->persona->foto_path ? asset('storage/' . $estudiante->persona->foto_path) : asset('dist/img/avatar.png') }}"
                                            width="40px" height="40px" class="img-circle" style="object-fit: cover;">
                                    </td>
                                    <td class="text-center">
                                        <span class="badge"
                                            style="background-color: {{ $estudiante->estado->color_hex ?? '#6c757d' }}; color: white;">
                                            {{ $estudiante->estado->nombre }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ url('/admin/estudiantes/' . $estudiante->id) }}"
                                                class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                            <a href="{{ url('/admin/estudiantes/' . $estudiante->id . '/edit') }}"
                                                class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i></a>
                                            <form action="{{ url('/admin/estudiantes/' . $estudiante->id) }}"
                                                method="post" id="deleteForm{{ $estudiante->id }}"
                                                style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="confirmDelete({{ $estudiante->id }}, '{{ $estudiante->persona->nombres }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    {{-- Solo la inicialización, los plugins ya vienen del config/adminlte.php --}}
    <script>
        $(function() {
            // Notificación Toast de éxito si existe sesión (Store/Update)
            @if (session('info'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Operación Exitosa!',
                    text: '{{ session('info') }}',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif

            $("#example1").DataTable({
                "pageLength": 10,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
                },
                "responsive": true,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        });

        function confirmDelete(id, nombre) {
            Swal.fire({
                title: '¿Eliminar registro?',
                text: "Estudiante: " + nombre,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#a5161d',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm' + id).submit();
                }
            });
        }
    </script>
@stop

@section('css')
    <style>
        .dt-buttons {
            margin-bottom: 10px;
        }

        .text-uppercase {
            text-transform: uppercase;
        }
    </style>
@stop
