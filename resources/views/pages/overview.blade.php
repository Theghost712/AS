@extends('layouts.app', ['title' => 'Overview | Migastl'])
@section('content')
    <div class="kpis">
        <div class="kpi">
            <div class="kpi-top">Total asset records <span class="kpi-icon"><i data-lucide="box"></i></span></div>
            <strong>{{ number_format($stats['assets']) }} <span class="trend">+12%</span></strong>
        </div>
        <div class="kpi">
            <div class="kpi-top">Available stock <span class="kpi-icon green"><i data-lucide="check-circle-2"></i></span>
            </div><strong>{{ number_format($stats['available']) }} <span class="trend">+8%</span></strong>
        </div>
        <div class="kpi">
            <div class="kpi-top">Assigned items <span class="kpi-icon amber"><i data-lucide="user-check"></i></span></div>
            <strong>{{ number_format($stats['assigned']) }}</strong>
        </div>
        <div class="kpi">
            <div class="kpi-top">Lost / damaged <span class="kpi-icon rose"><i data-lucide="triangle-alert"></i></span>
            </div><strong>{{ number_format($stats['attention']) }}</strong>
        </div>
    </div>
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Welcome to your asset workspace</h2>
                <p>Use the navigation to register, assign, return and audit inventory.</p>
            </div><a class="button" href="{{ route('register-asset') }}"><i data-lucide="plus"></i> Register asset</a>
        </div>
        <div class="panel-body">
            <div class="two-col">
                <div class="span-4">
                    <h3>Quick actions</h3>
                    <p><a class="button secondary" href="{{ route('current-stock') }}"><i data-lucide="package-search"></i>
                            View current stock</a></p>
                    <p><a class="button secondary" href="{{ route('movement-history') }}"><i data-lucide="history"></i>
                            Review movement history</a></p>
                </div>
                <div class="span-8">
                    <h3>Recent activity</h3>@if($recentMovements->isEmpty())
                    <div class="empty">No movements recorded yet.</div>@else<table>
                        <thead>
                            <tr>
                                <th>Asset</th>
                                <th>Action</th>
                                <th>When</th>
                            </tr>
                        </thead>
                        <tbody>@foreach($recentMovements as $movement)
                            <tr>
                                <td class="asset-name">{{ $movement->asset->name }}</td>
                                <td><span class="badge assigned">{{ ucfirst($movement->type) }}</span></td>
                                <td>{{ $movement->moved_at->format('d M Y, H:i') }}</td>
                        </tr>@endforeach
                        </tbody>
                    </table>@endif
                </div>
            </div>
        </div>
    </section>
@endsection