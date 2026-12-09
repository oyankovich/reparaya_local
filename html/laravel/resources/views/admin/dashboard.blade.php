@extends('layouts.app')
@section('title', 'Panel de administración - ReparaYa')
@section('content')
    <style>
        .dash-header { margin-bottom: 24px; }
        .dash-header h2 { margin: 0 0 6px 0; color: #0f172a; }
        .dash-header p { margin: 0; color: #64748b; font-size: 15px; }
        .dash-section-title { font-size: 13px; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; margin: 24px 0 12px 0; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; }
        .dash-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .dash-card { display: block; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; border-radius: 6px; padding: 16px; text-decoration: none; color: inherit; transition: transform 0.12s ease, box-shadow 0.12s ease, background-color 0.12s ease; }
        .dash-card:hover { background: #fff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08); border-color: #cbd5e1; }
        .dash-card.b2b { border-left-color: #0d9488; }
        .dash-card-title { display: block; font-weight: bold; font-size: 16px; color: #1e293b; margin-bottom: 6px; }
        .dash-card-desc { display: block; font-size: 13px; color: #64748b; line-height: 1.4; }
    </style>

    <div class="dash-header">
        <h2>Panel de administración</h2>
        <p>Hola, <strong>{{ Auth::user()->nombre }}</strong>. Selecciona un módulo de gestión:</p>
    </div>

    <h3 class="dash-section-title">Operativa diaria</h3>
    <div class="dash-grid">
        <a href="{{ route('admin.incidencias.index') }}" class="dash-card">
            <span class="dash-card-title">Incidencias</span>
            <span class="dash-card-desc">Filtrar avisos, asignar o reasignar técnicos y revisar historiales.</span>
        </a>
        <a href="{{ route('admin.calendario') }}" class="dash-card">
            <span class="dash-card-title">Calendario</span>
            <span class="dash-card-desc">Vista mensual, semanal y diaria por especialidad y técnico.</span>
        </a>
        <a href="{{ route('admin.tecnicos.index') }}" class="dash-card">
            <span class="dash-card-title">Técnicos</span>
            <span class="dash-card-desc">Alta, edición, disponibilidad y especialidad de cada profesional.</span>
        </a>
        <a href="{{ route('admin.especialidades.index') }}" class="dash-card">
            <span class="dash-card-title">Servicios</span>
            <span class="dash-card-desc">Catálogo de especialidades técnicas y tarifas base aplicadas.</span>
        </a>
    </div>

    <h3 class="dash-section-title">Territorio y facturación B2B</h3>
    <div class="dash-grid">
        <a href="{{ route('admin.zonas.index') }}" class="dash-card b2b">
            <span class="dash-card-title">Zonas</span>
            <span class="dash-card-desc">Áreas geográficas de cobertura para comunidades y métricas.</span>
        </a>
        <a href="{{ route('admin.comunidades.index') }}" class="dash-card b2b">
            <span class="dash-card-title">Comunidades</span>
            <span class="dash-card-desc">Fincas vinculadas a empresas gestoras y su zona asignada.</span>
        </a>
        <a href="{{ route('admin.gestoras.index') }}" class="dash-card b2b">
            <span class="dash-card-title">Empresas gestoras</span>
            <span class="dash-card-desc">Cuentas B2B, CIF y porcentaje de comisión pactado.</span>
        </a>
        <a href="{{ route('admin.liquidaciones.index') }}" class="dash-card b2b">
            <span class="dash-card-title">Liquidaciones</span>
            <span class="dash-card-desc">Consulta de comisiones B2B generadas al finalizar servicios.</span>
        </a>
    </div>
@endsection