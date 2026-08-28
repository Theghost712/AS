@extends('layouts.app', ['title' => 'Movement history | Migastl', 'heading' => 'Movement history', 'subtitle' => 'A complete audit trail of inventory activity.'])
@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>All movements</h2>
                <p>Every receive, issue, return, transfer and status change.</p>
            </div><i data-lucide="history" style="color:#94a3b8"></i>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Asset</th>
                        <th>Action taken</th>
                        <th>Performed by</th>
                        <th>Date / time</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>@forelse($movements as $movement)
                    <tr>
                        <td><span class="asset-name">{{ $movement->asset->name }}</span><span
                                class="sub">{{ $movement->asset->asset_tag }}</span></td>
                        <td><span class="badge assigned">{{ ucfirst($movement->type) }}</span></td>
                        <td>{{ $movement->user?->name ?? 'System' }}</td>
                        <td>{{ $movement->moved_at->format('d M Y, H:i') }}</td>
                        <td>{{ $movement->notes ?: '—' }}</td>
                </tr>@empty<tr>
                        <td colspan="5" class="empty">No movements recorded yet.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
</section>@endsection