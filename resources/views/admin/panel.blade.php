@extends('layouts.app')

@section('content')
<div class="admin-panel">
    <header class="admin-header">
        <h1>Panel de Administración</h1>
        <p>Gestión de bicicletas, reservas y usuarios</p>
    </header>

    <section class="admin-stats">
        <div class="stat-card">
            <h3>Bicicletas disponibles</h3>
            <p class="stat-number">12</p>
        </div>
        <div class="stat-card">
            <h3>Reservas activas</h3>
            <p class="stat-number">5</p>
        </div>
        <div class="stat-card">
            <h3>Usuarios registrados</h3>
            <p class="stat-number">48</p>
        </div>
    </section>

    <section class="admin-actions">
        <h2>Acciones rápidas</h2>
        <div class="actions-grid">
            <a href="{{ route('bikes.index') }}" class="btn">Ver catálogo de bicicletas</a>
            <a href="#" class="btn">Añadir nueva bicicleta</a>
            <a href="#" class="btn">Gestionar reservas</a>
            <a href="#" class="btn">Gestionar usuarios</a>
        </div>
    </section>

    <section class="admin-table-section">
        <h2>Últimas reservas</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Bicicleta</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#001</td>
                    <td>Juan Pérez</td>
                    <td>Mountain Bike Pro</td>
                    <td>15/12/2026</td>
                    <td>Activa</td>
                    <td>
                        <a href="#" class="link">Ver</a>
                        <a href="#" class="link">Cancelar</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </section>
</div>
@endsection