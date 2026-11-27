@extends('layouts.app')

@section('title', 'Panel de control')

@section('content')

@php
    $productos = \Illuminate\Support\Facades\DB::table('producto')
        ->where('activo', 1);

    $total = (clone $productos)->count();

    $disponibles = (clone $productos)
        ->where('cantidad_disponible', '>', 0)->count();

    $bajo = (clone $productos)
        ->whereBetween('cantidad_disponible', [1, 5])->count();

    $agotados = (clone $productos)
        ->where('cantidad_disponible', 0)->count();

    $inventario = (clone $productos)
        ->orderBy('sku')->get();
@endphp

<div class="page-heading">
    <div>
        <span class="eyebrow">Resumen de inventario</span>
        <h1>Panel de control</h1>
        <p class="subtitle">
            Vista general de las existencias y el estado del almacén.
        </p>
    </div>

    <a href="{{ route('stock.index') }}" class="btn">
        Explorar inventario
    </a>
</div>

<div class="dashboard-welcome">
    <span class="dashboard-mascot" data-hegia-mascot aria-hidden="true"></span>
    <div>
        <strong>¡Hola! Soy HegiaBot</strong>
        <p>Pregúntame por productos, existencias o ubicaciones.</p>
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-label">Productos activos</div>
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3 9 5-9 5-9-5 9-5z"/>
                    <path d="M3 8v9l9 5 9-5V8M12 13v9"/>
                </svg>
            </span>
        </div>
        <div class="stat-number blue">{{ $total }}</div>
        <p class="stat-caption">En el catálogo del almacén</p>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-label">Con existencias</div>
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12 4 4L19 6"/>
                    <circle cx="12" cy="12" r="9"/>
                </svg>
            </span>
        </div>
        <div class="stat-number green">{{ $disponibles }}</div>
        <p class="stat-caption">Productos disponibles</p>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-label">Stock bajo</div>
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="m10.3 3.9-8 14a2 2 0 0 0 1.7 3h16a2 2 0 0 0 1.7-3l-8-14a2 2 0 0 0-3.4 0z"/>
                    <path d="M12 9v4m0 4h.01"/>
                </svg>
            </span>
        </div>
        <div class="stat-number orange">{{ $bajo }}</div>
        <p class="stat-caption">Requieren reposición</p>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-label">Agotados</div>
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m9 9 6 6m0-6-6 6"/>
                </svg>
            </span>
        </div>
        <div class="stat-number red">{{ $agotados }}</div>
        <p class="stat-caption">Sin existencias</p>
    </div>

</div>

<div class="dashboard-sections">
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Accesos rápidos</h2>
                <p class="panel-description">
                    Tareas frecuentes del almacén.
                </p>
            </div>
        </div>

        <div class="quick-links">
            <a href="{{ route('stock.index') }}" class="quick-link">
                Consultar stock
            </a>
            <a href="{{ url('/ubicacion') }}" class="quick-link">
                Buscar ubicación
            </a>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Inventario general</h2>
                <p class="panel-description">
                    Existencias actuales registradas en el sistema.
                </p>
            </div>
            <span class="count-chip">{{ $total }} productos</span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Producto</th>
                        <th>Cantidad disponible</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($inventario as $producto)
                        <tr>
                            <td class="sku">{{ $producto->sku }}</td>
                            <td>
                                <div class="product-cell">
                                    @include('components.product-illustration', ['sku' => $producto->sku])
                                    <span class="product-name">
                                        {{ $producto->nombre_comercial }}
                                    </span>
                                </div>
                            </td>
                            <td>{{ $producto->cantidad_disponible }}</td>
                            <td>
                                @if($producto->cantidad_disponible == 0)
                                    <span class="status status-empty">Agotado</span>
                                @elseif($producto->cantidad_disponible <= 5)
                                    <span class="status status-low">Stock bajo</span>
                                @else
                                    <span class="status status-ok">Disponible</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <strong>No hay productos registrados</strong>
                                    El inventario aparecerá aquí cuando tenga datos.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

@endsection