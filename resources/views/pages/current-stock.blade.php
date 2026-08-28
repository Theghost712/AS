@extends('layouts.app', ['title' => 'Current stock | Migastl', 'heading' => 'Current stock & ownership', 'subtitle' => 'See every item and its current holder.'])
@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Inventory register</h2>
                <p>Search by asset name or tag and filter by category.</p>
            </div>
            <div class="tools"><input id="asset-search" type="search" placeholder="Search assets..."
                    aria-label="Search assets"><select id="category-filter" aria-label="Filter category">
                    <option value="">All categories</option>@foreach($categories as $category)
                    <option value="{{ strtolower($category->name) }}">{{ $category->name }}</option>@endforeach
                </select></div>
        </div>
        <div class="table-wrap">@if($assets->isEmpty())
        <div class="empty">No assets registered yet.</div>@else<table id="stock-table">
                <thead>
                    <tr>
                        <th>Asset</th>
                        <th>Category</th>
                        <th>State</th>
                        <th>Holder</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>@foreach($assets as $asset)
                    <tr data-asset="{{ strtolower($asset->name . ' ' . $asset->asset_tag) }}"
                        data-category="{{ strtolower($asset->category->name) }}">
                        <td><span class="asset-name">{{ $asset->name }}</span><span class="sub">{{ $asset->asset_tag }} Â·
                                {{ $asset->available_quantity }}/{{ $asset->quantity }} qty</span></td>
                        <td><span class="badge" style="background:#f1f5f9;color:#475569">{{ $asset->category->name }}</span>
                        </td>
                        <td><span
                                class="badge {{ $asset->status === 'assigned' ? 'assigned' : ($asset->status === 'available' ? 'available' : $asset->status) }}">â—
                                {{ ucfirst($asset->status) }}</span></td>
                        <td>@if($asset->employee)<span class="holder"><span
                        class="avatar">{{ strtoupper(substr($asset->employee->name, 0, 1)) }}</span>{{ $asset->employee->name }}</span>@else<span
                                    class="holder" style="color:#94a3b8">Unassigned</span>@endif</td>
                        <td>
                            <div style="display:flex;gap:6px;align-items:center">@if($asset->status === 'assigned')
                                <form method="POST" action="{{ route('assets.return', $asset) }}">@csrf<button
                                        class="button secondary" title="Return asset"><i data-lucide="corner-down-left"></i>
                            Return</button></form>@else<button class="button" type="button"
                                            onclick="openIssue({{ $asset->id }}, '{{ addslashes($asset->name) }}')"><i
                                        data-lucide="send"></i> Issue</button>@endif<form method="POST"
                                    action="{{ route('assets.status', $asset) }}">@csrf<input type="hidden" name="status"
                                        value="{{ $asset->status === 'lost' ? 'available' : 'lost' }}"><button
                                        class="icon-button" type="submit"
                                        title="{{ $asset->status === 'lost' ? 'Restore' : 'Mark lost' }}"><i
                                            data-lucide="more-horizontal"></i></button></form>
                            </div>
                        </td>
                </tr>@endforeach
                </tbody>
            </table>@endif
        </div>
    </section>
    +<div class="modal-backdrop" id="issue-modal">
        <div class="modal">
            <div class="panel-head">
                <div>
                    <h2>Issue asset</h2>
                    <p id="issue-subtitle">Assign this item to an employee.</p>
                </div><button class="close" type="button" onclick="closeIssue()">Ã—</button>
            </div>
            <div class="panel-body">
                <form method="POST" id="issue-form" action="">@csrf<label>Employee</label><select name="employee_id"
                        required>
                        <option value="">Choose a holder</option>@foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>@endforeach
                    </select><label>Quantity</label><input type="number" name="quantity" value="1" min="1"
                        required><label>Notes</label><textarea name="notes"></textarea><button
                        class="button form-submit">Confirm issue</button></form>
            </div>
        </div>
    </div>
    <script>function openIssue(id, name) { document.getElementById('issue-modal').classList.add('open'); document.getElementById('issue-subtitle').textContent = 'Assign ' + name + ' to an employee.'; document.getElementById('issue-form').action = '/assets/' + id + '/issue' } function closeIssue() { document.getElementById('issue-modal').classList.remove('open') } const search = document.getElementById('asset-search'), category = document.getElementById('category-filter'); function filterAssets() { const q = search.value.toLowerCase(), c = category.value; document.querySelectorAll('#stock-table tbody tr').forEach(row => row.hidden = (q && !row.dataset.asset.includes(q)) || (c && row.dataset.category !== c)) } search.addEventListener('input', filterAssets); category.addEventListener('change', filterAssets); lucide.createIcons();</script>
@endsection
