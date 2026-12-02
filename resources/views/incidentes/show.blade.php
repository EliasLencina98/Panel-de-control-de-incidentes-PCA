@extends('layouts.panel')

@section('titulo', 'Detalle del incidente')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gestion.css') }}">
@endpush

@php
    $gravedad = strtolower(trim($incidente->gravedad));

    $claseGravedad = match ($gravedad) {
        'leve' => 'gravedad-leve',
        'moderado' => 'gravedad-moderado',
        'grave' => 'gravedad-grave',
        'fatal' => 'gravedad-fatal',
        default => 'gravedad-desconocida',
    };
@endphp

@section('contenido')
    <section class="gestion">

        <div class="panel-tarjeta gestion-encabezado">
            <div>
                <h1>Incidente #{{ $incidente->id }}</h1>

                <p class="panel-texto-secundario">
                    {{ ucfirst($incidente->tipo) }}
                </p>
            </div>

            <div class="gestion-acciones">
                <a href="{{ route('incidentes.index') }}" class="panel-boton gestion-boton-secundario">
                    Volver al listado
                </a>

                <a href="{{ route('incidentes.edit', $incidente->id) }}" class="panel-boton panel-boton-verde">
                    Modificar
                </a>
            </div>
        </div>


        <div class="detalle-superior-grid">

            {{-- Columna izquierda: Captura del incidente --}}
            <div class="panel-tarjeta gestion-detalle detalle-captura-card">
                <div class="detalle-subtitulo-barra">
                    <h2>Captura del incidente</h2>
                </div>

                @if ($incidente->imagen)
                    @php
                        $urlImagen = Str::startsWith($incidente->imagen, ['http://', 'https://'])
                            ? $incidente->imagen
                            : asset('storage/' . $incidente->imagen);
                    @endphp

                    <figure class="detalle-captura-marco">
                        <img
                            src="{{ $urlImagen }}"
                            alt="Captura del incidente #{{ $incidente->id }}"
                            class="detalle-captura-img"
                            loading="lazy"
                        >
                        <button
                            type="button"
                            class="detalle-captura-zoom"
                            data-abrir-modal-imagen="{{ $urlImagen }}"
                        >
                            Ampliar imagen
                        </button>
                    </figure>
                @else
                    <div class="detalle-captura-vacia">
                        <p>Sin captura adjunta</p>
                        <span>Podrás cargar una imagen desde el botón <strong>Modificar</strong>.</span>
                    </div>
                @endif
            </div>

            {{-- Columna derecha: Datos generales con lectura limpia --}}
            <div class="panel-tarjeta gestion-detalle detalle-general-card">
                <h2>Datos generales</h2>

                {{-- Franja resumen de indicadores clave --}}
                <div class="detalle-resumen-franja">
                    <div class="detalle-resumen-item">
                        <span class="detalle-etiqueta">Gravedad</span>
                        <strong @class(['detalle-valor-destacado', $claseGravedad])>{{ ucfirst($incidente->gravedad) }}</strong>
                    </div>

                    <div class="detalle-resumen-item">
                        <span class="detalle-etiqueta">Estado</span>
                        <strong class="detalle-valor-destacado">{{ ucfirst($incidente->estado) }}</strong>
                    </div>

                    <div class="detalle-resumen-item">
                        <span class="detalle-etiqueta">Afectados</span>
                        <strong class="detalle-valor-destacado">
                            {{ $incidente->heridos }} {{ $incidente->heridos === 1 ? 'herido' : 'heridos' }}
                            ·
                            {{ $incidente->fatalidad }} {{ $incidente->fatalidad === 1 ? 'fallecido' : 'fallecidos' }}
                        </strong>
                    </div>
                </div>

                {{-- Grupo 1: Registro y entorno --}}
                <div class="detalle-bloque-datos">
                    <h3 class="detalle-grupo-titulo">Registro y entorno</h3>

                    <dl class="detalle-lista-limpia">
                        <div>
                            <dt>Fecha</dt>
                            <dd>{{ $incidente->fecha }}</dd>
                        </div>
                        <div>
                            <dt>Hora</dt>
                            <dd>{{ $incidente->hora ? substr($incidente->hora, 0, 5) : 'Sin informar' }}</dd>
                        </div>
                        <div>
                            <dt>Clima</dt>
                            <dd>{{ $incidente->clima ? ucfirst($incidente->clima) : 'Sin informar' }}</dd>
                        </div>
                        <div>
                            <dt>Estado de calzada</dt>
                            <dd>{{ $incidente->estado_calzada ? ucfirst($incidente->estado_calzada) : 'Sin informar' }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Grupo 2: Unidad y geolocalización --}}
                <div class="detalle-bloque-datos">
                    <h3 class="detalle-grupo-titulo">Unidad y geolocalización</h3>

                    <dl class="detalle-lista-limpia detalle-lista-unidad">
                        <div>
                            <dt>Chofer</dt>
                            <dd>{{ $incidente->chofer?->nombre ?? 'Sin asignar' }}</dd>
                        </div>
                        <div>
                            <dt>Vehículo</dt>
                            <dd>{{ $incidente->vehiculo?->patente ?? 'Sin asignar' }}</dd>
                        </div>
                        <div class="detalle-coordenadas">
                            <dt>Coordenadas (Lat, Lon)</dt>
                            <dd>{{ $incidente->latitud }}, {{ $incidente->longitud }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="panel-tarjeta gestion-detalle">
            <h2>Ubicación y seguimiento</h2>

            <dl class="detalle-datos detalle-datos-completos">
                <div>
                    <dt>Ubicación</dt>
                    <dd>{{ $incidente->ubicacion }}</dd>
                </div>

                <div>
                    <dt>Descripción</dt>
                    <dd>{{ $incidente->descripcion }}</dd>
                </div>

                <div>
                    <dt>Causa raíz</dt>
                    <dd>
                        {{ $incidente->causa_raiz ?? 'Pendiente de investigación' }}
                    </dd>
                </div>

                <div>
                    <dt>Acción correlativa</dt>
                    <dd>
                        {{ $incidente->accion_correlativa ?? 'Sin informar' }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="panel-tarjeta gestion-detalle">
            <h2>Responsables de investigación</h2>

            <div class="responsables-listado">
                @forelse ($incidente->responsables as $responsable)
                    <article class="gestion-registro">

                        <div class="gestion-registro-contenido">

                            <h3>{{ $responsable->name }}</h3>
                            <p>DNI: {{ $responsable->dni }}</p>
                            <p>Asignado el: {{ $responsable->pivot->fecha_asignacion }} </p>

                        </div>

                        <!-- Solo administrador -->
                        @can("gestionar-responsables")
                            <form
                                action="{{ route('incidentes.responsables.destroy', [$incidente->id, $responsable->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="panel-boton gestion-boton-rojo">Quitar asignación</button>
                            </form>
                        @endcan

                    </article>

                @empty
                    <p class="panel-texto-secundario">Este incidente todavía no tiene responsables asignados.</p>

                @endforelse
            </div>

            <!--Solo administrador-->
            @can("gestionar-responsables")

                <div class="responsables-asignacion">
                    <h3>Asignar responsable</h3>

                    @error('usuario_id')
                        <p class="gestion-errores">{{ $message }}</p>
                    @enderror

                    @if ($usuariosDisponibles->isNotEmpty())
                        <form action="{{ route('incidentes.responsables.store', $incidente->id) }}" method="POST">
                            @csrf

                            <div class="gestion-campos">
                                <div>
                                    <label for="usuario_id">Usuario</label>
                                    <select id="usuario_id" name="usuario_id" required>
                                        <option value="">Seleccionar usuario</option>
                                        @foreach ($usuariosDisponibles as $usuario)
                                            <option value="{{ $usuario->id }}" @selected(old('usuario_id') == $usuario->id)>
                                                {{ $usuario->name }} - DNI {{ $usuario->dni }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>

                            <div class="gestion-formulario-acciones">
                                <button type="submit" class="panel-boton gestion-boton-azul">
                                    Asignar responsable
                                </button>
                            </div>
                        </form>
                    @else
                        <p class="panel-texto-secundario">Todos los usuarios están asignados a este incidente.</p>
                    @endif
                </div>

            @endcan
        </div>

    </section>

    {{-- Modal para ampliar captura --}}
    <dialog id="modal-captura-incidente" class="detalle-modal-imagen">
        <div class="detalle-modal-contenido">
            <div class="detalle-modal-barra">
                <span>Captura — Incidente #{{ $incidente->id }}</span>
                <button type="button" id="cerrar-modal-imagen" class="panel-boton gestion-boton-secundario">
                    Cerrar
                </button>
            </div>
            <img id="modal-captura-src" src="" alt="Captura ampliada del incidente">
        </div>
    </dialog>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('modal-captura-incidente');
            const imgModal = document.getElementById('modal-captura-src');
            const btnAbrir = document.querySelector('[data-abrir-modal-imagen]');
            const btnCerrar = document.getElementById('cerrar-modal-imagen');

            if (modal && btnAbrir && imgModal) {
                btnAbrir.addEventListener('click', () => {
                    imgModal.src = btnAbrir.dataset.abrirModalImagen;
                    modal.showModal();
                });

                btnCerrar?.addEventListener('click', () => modal.close());

                modal.addEventListener('click', (e) => {
                    if (e.target === modal) modal.close();
                });
            }
        });
    </script>
@endpush