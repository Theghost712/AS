@extends('layouts.app', ['title' => 'Register asset | Migastl', 'heading' => 'Register asset / stock', 'subtitle' => 'Add a new hardware item or stock allocation.'])
@section('content')
    <section class="panel" style="max-width:760px">
        <div class="panel-head">
            <div>
                <h2>New inventory item</h2>
                <p>Every registration creates a received movement automatically.</p>
            </div><i data-lucide="clipboard-plus" style="color:#94a3b8"></i>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('assets.store') }}">@csrf<div class="field-grid">
                    <div><label for="name">Asset name</label><input id="name" name="name" required
                            placeholder="e.g. Dell Latitude 5440"></div>
                    <div><label for="asset_tag">Asset tag</label><input id="asset_tag" class="mono" name="asset_tag"
                            required placeholder="AST-0001"></div>
                    <div><label for="category_id">Category</label><select id="category_id" name="category_id" required>
                            <option value="">Choose category</option>@foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }} · {{ ucfirst($category->type) }}
                            </option>@endforeach
                        </select></div>
                    <div><label for="quantity">Quantity</label><input id="quantity" type="number" name="quantity" value="1"
                            min="1" required></div>
                    <div><label for="location_id">Location</label><select id="location_id" name="location_id">
                            <option value="">Choose location</option>@foreach($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>@endforeach
                        </select></div>
                    <div><label for="unit_cost">Unit cost</label><input id="unit_cost" type="number" step="0.01" min="0"
                            name="unit_cost" placeholder="0.00"></div>
                </div><label for="description">Notes</label><textarea id="description" name="description"
                    placeholder="Condition, supplier or allocation notes..."></textarea><button class="button form-submit"
                    type="submit"><i data-lucide="plus"></i> Register asset</button></form>
        </div>
    </section>
@endsection