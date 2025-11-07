@extends('layouts.admin')

@section('title', 'Dashboard — Barcino Atelier')

@section('active-dashboard', 'active')

@section('content')
<main class="py-4">
        <div class="container">

            <!-- Header -->
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between mb-4 gap-3">
                <div>
                    <h1 class="custom-h1 mb-1">Panel de Ventas</h1>
                    <p class="text-muted mb-0">Resumen general de ingresos, clientes y actividad</p>
                </div>
            </div>

            <!-- KPIs -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
                <div class="col">
                    <div class="card card-bg h-100 kpi-card">
                        <div class="card-body">
                            <div class="kpi-title">Total Productos</div>
                            <div class="kpi-value">{{ $totalProducts }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card card-bg h-100 kpi-card">
                        <div class="card-body">
                            <div class="kpi-title">Total Categorías</div>
                            <div class="kpi-value">{{ $totalCategories }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card card-bg h-100 kpi-card">
                        <div class="card-body">
                            <div class="kpi-title">Total Pedidos</div>
                            <div class="kpi-value">{{ $totalOrders }}</div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card card-bg h-100 kpi-card">
                        <div class="card-body">
                            <div class="kpi-title">Total Clientes</div>
                            <div class="kpi-value">{{ $totalUsers }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts + Country -->
            <div class="row g-3">
                <!-- Ingresos con filtros -->
                <div class="col-12 col-lg-8">
                    <div class="card card-bg h-100">
                        <div class="dashboard-card-header">
                            <h2 class="custom-h2">Ingresos</h2>
                            <ul class="custom-nav custom-nav-pills nav-sm">
                                <li class="custom-nav-item"><a class="custom-nav-link active" data-bs-toggle="tab"
                                        href="#tab-dia">Día</a></li>
                                <li class="custom-nav-item"><a class="custom-nav-link" data-bs-toggle="tab"
                                        href="#tab-semana">Semana</a></li>
                                <li class="custom-nav-item"><a class="custom-nav-link" data-bs-toggle="tab"
                                        href="#tab-mes">Mes</a>
                                </li>
                                <li class="custom-nav-item"><a class="custom-nav-link" data-bs-toggle="tab"
                                        href="#tab-anio">Año</a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <div class="tab-content">
                                <!-- Día -->
                                <div class="tab-pane fade show active" id="tab-dia">
                                    <div class="bar-chart">
                                        <div class="bar bar-30"><span>Dom</span></div>
                                        <div class="bar bar-55"><span>Lun</span></div>
                                        <div class="bar bar-40"><span>Mar</span></div>
                                        <div class="bar bar-70"><span>Mié</span></div>
                                        <div class="bar bar-45"><span>Jue</span></div>
                                        <div class="bar bar-80"><span>Vie</span></div>
                                        <div class="bar bar-50"><span>Sáb</span></div>
                                    </div>
                                    <div class="d-flex gap-3 flex-wrap mt-3 small text-muted">
                                        <div><i class="bi bi-square-fill legend-income"></i> Ingresos</div>
                                        <div><i class="bi bi-square legend-faded"></i> Objetivo</div>
                                    </div>
                                </div>

                                <!-- Semana -->
                                <div class="tab-pane fade" id="tab-semana">
                                    <div class="line-placeholder">
                                        <div class="line-wave"></div>
                                    </div>
                                    <p class="text-muted small mt-2 mb-0">Total semanal: <span
                                            class="fw-semibold">€45.055</span></p>
                                </div>

                                <!-- Mes -->
                                <div class="tab-pane fade" id="tab-mes">
                                    <div class="progress-stacked">
                                        <div class="progress">
                                            <div class="progress-bar progress-income progress-width-62"></div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted mt-2">
                                        <span>Alcance mensual</span><span class="fw-semibold">62%</span>
                                    </div>
                                </div>

                                <!-- Año -->
                                <div class="tab-pane fade" id="tab-anio">
                                    <div class="d-flex flex-column gap-2">
                                        <div class="d-flex justify-content-between small">
                                            <span>Q1</span><span>€120.500</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar progress-income progress-width-55"></div>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span>Q2</span><span>€150.200</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar progress-income progress-width-68"></div>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span>Q3</span><span>€172.340</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar progress-income progress-width-74"></div>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span>Q4</span><span>€198.910</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar progress-income progress-width-82"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ventas por comunidad autónoma -->
                <div class="col-12 col-lg-4">
                    <div class="card card-bg h-100">
                        <div class="dashboard-card-header">
                            <h3>Ventas por comunidad autónoma</h3>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled country-list mb-3">
                                <li class="d-flex align-items-center justify-content-between">
                                    <span class="d-flex align-items-center gap-2"><span
                                            class="dot dot-es"></span>Cataluña</span>
                                    <span class="fw-semibold">32%</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between">
                                    <span class="d-flex align-items-center gap-2"><span
                                            class="dot dot-fr"></span>Madrid</span>
                                    <span class="fw-semibold">28%</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between">
                                    <span class="d-flex align-items-center gap-2"><span
                                            class="dot dot-it"></span>Andalucía</span>
                                    <span class="fw-semibold">15%</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between">
                                    <span class="d-flex align-items-center gap-2"><span class="dot dot-us"></span>Valencia</span>
                                    <span class="fw-semibold">12%</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between">
                                    <span class="d-flex align-items-center gap-2"><span class="dot dot-other"></span>Otras</span>
                                    <span class="fw-semibold">13%</span>
                                </li>
                            </ul>

                            <div class="progress" role="progressbar" aria-label="Distribución por comunidad autónoma">
                                <div class="progress-bar progress-es progress-width-32"></div>
                                <div class="progress-bar progress-fr progress-width-28"></div>
                                <div class="progress-bar progress-it progress-width-15"></div>
                                <div class="progress-bar progress-us progress-width-12"></div>
                                <div class="progress-bar progress-other progress-width-13"></div>
                            </div>

                            <p class="small text-muted mt-2 mb-0">Periodo: Agosto 2025</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transacciones + Social -->
            <div class="row g-3 mt-1">
                <!-- Transacciones -->
                <div class="col-12 col-xl-8">
                    <div class="card card-bg h-100">
                        <div class="dashboard-card-header">
                            <h2 class="custom-h2">Órdenes Recientes</h2>
                            <a class="custom-btn btn-secondary-custom btn-small" href="{{ route('admin.orders.index') }}">Ver todo</a>
                        </div>
                        <div class="dashboard-card-body table-container">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 orders-table">
                                    <thead>
                                        <tr>
                                            <th>Orden</th>
                                            <th class="mobile-hidden">Cliente</th>
                                            <th class="mobile-hidden">Fecha</th>
                                            <th class="mobile-hidden">Total</th>
                                            <th class="mobile-hidden">Estado</th>
                                            <th class="actions-cell">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td class="mobile-hidden">{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                                            <td class="mobile-hidden">{{ $order->created_at->format('d M Y') }}</td>
                                            <td class="mobile-hidden">€{{ number_format($order->total, 2, ',', '.') }}</td>
                                            <td class="mobile-hidden">
                                                <x-admin.status-badge :status="$order->status" />
                                            </td>
                                            <td class="actions-cell">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-light-custom"
                                                       title="Ver orden"><i class="bi bi-eye"></i></a>
                                                    <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-light-custom"
                                                       title="Editar orden"><i class="bi bi-pencil"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No hay pedidos recientes</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fuentes de tráfico -->
                <div class="col-12 col-xl-4">
                    <div class="card card-bg h-100">
                        <div class="dashboard-card-header">
                            <h2 class="custom-h2">Fuentes de tráfico</h2>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2 small">
                                <span class="d-flex align-items-center gap-2"><span
                                        class="dot dot-web"></span>Website</span>
                                <span class="fw-semibold">2.300</span>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar progress-web progress-width-55"></div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-2 small">
                                <span class="d-flex align-items-center gap-2"><span
                                        class="dot dot-shop"></span>E-Commerce</span>
                                <span class="fw-semibold">3.304</span>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar progress-shop progress-width-70"></div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-2 small">
                                <span class="d-flex align-items-center gap-2"><span
                                        class="dot dot-ig"></span>Instagram</span>
                                <span class="fw-semibold">443</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-ig progress-width-30"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Productos con Stock Bajo -->
            <div class="row g-3 mt-1">
                <div class="col-12">
                    <div class="card card-bg h-100">
                        <div class="dashboard-card-header">
                            <h2 class="custom-h2">Productos con Stock Bajo</h2>
                            <a class="custom-btn btn-secondary-custom btn-small" href="{{ route('admin.products.index') }}">Ver todos</a>
                        </div>
                        <div class="dashboard-card-body table-container">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>SKU</th>
                                            <th>Stock</th>
                                            <th class="actions-cell">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($lowStockProducts as $product)
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->sku }}</td>
                                            <td><span class="status-badge status-cancel">{{ $product->stock_quantity }}</span></td>
                                            <td class="actions-cell">
                                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-light-custom btn-sm" title="Editar producto"><i class="bi bi-pencil"></i> Editar</a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No hay productos con stock bajo</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <x-footer />
@endsection
