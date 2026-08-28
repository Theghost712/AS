<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AssetManagementController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'assets' => Asset::with(['category', 'employee', 'department'])->latest()->get(),
            'movements' => AssetMovement::with(['asset', 'fromEmployee', 'toEmployee'])->latest('moved_at')->limit(12)->get(),
            'categories' => Category::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'employees' => Employee::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'stats' => [
                'assets' => Asset::count(),
                'available' => Asset::where('status', 'available')->sum('available_quantity'),
                'assigned' => Asset::whereNotNull('employee_id')->count(),
                'attention' => Asset::whereIn('status', ['lost', 'damaged'])->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'asset_tag' => ['required', 'string', 'max:80', 'unique:assets,asset_tag'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        $data['available_quantity'] = $data['quantity'];
        $data['received_at'] = now();
        $asset = Asset::create($data);
        $asset->movements()->create(['type' => 'received', 'quantity' => $asset->quantity, 'moved_at' => now(), 'notes' => 'Initial stock registration']);
        return back()->with('success', 'Asset imehifadhiwa na movement ya receive imeandikwa.');
    }

    public function issue(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate(['employee_id' => ['required', 'exists:employees,id'], 'quantity' => ['required', 'integer', 'min:1'], 'notes' => ['nullable', 'string']]);
        abort_if($asset->available_quantity < $data['quantity'], 422, 'Stock iliyopo haitoshi.');
        DB::transaction(function () use ($asset, $data) {
            $asset->update(['available_quantity' => $asset->available_quantity - $data['quantity'], 'employee_id' => $data['employee_id'], 'status' => 'assigned']);
            $asset->movements()->create(['type' => 'issued', 'to_employee_id' => $data['employee_id'], 'quantity' => $data['quantity'], 'notes' => $data['notes'] ?? null, 'moved_at' => now()]);
        });
        return back()->with('success', 'Asset imetolewa kwa employee.');
    }

    public function return(Asset $asset): RedirectResponse
    {
        $employeeId = $asset->employee_id;
        DB::transaction(function () use ($asset, $employeeId) {
            $asset->update(['available_quantity' => $asset->available_quantity + 1, 'employee_id' => null, 'status' => 'available']);
            $asset->movements()->create(['type' => 'returned', 'from_employee_id' => $employeeId, 'quantity' => 1, 'moved_at' => now()]);
        });
        return back()->with('success', 'Asset imerudishwa store.');
    }

    public function transfer(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate(['employee_id' => ['required', 'exists:employees,id'], 'notes' => ['nullable', 'string']]);
        $fromEmployeeId = $asset->employee_id;
        $asset->update(['employee_id' => $data['employee_id'], 'status' => 'assigned']);
        $asset->movements()->create(['type' => 'transferred', 'from_employee_id' => $fromEmployeeId, 'to_employee_id' => $data['employee_id'], 'quantity' => 1, 'notes' => $data['notes'] ?? null, 'moved_at' => now()]);
        return back()->with('success', 'Asset imehamishwa kwa employee mwingine.');
    }

    public function status(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:lost,damaged,available'], 'notes' => ['nullable', 'string']]);
        $asset->update(['status' => $data['status']]);
        $asset->movements()->create(['type' => $data['status'], 'quantity' => 1, 'notes' => $data['notes'] ?? null, 'moved_at' => now()]);
        return back()->with('success', 'Status na history vimesasishwa.');
    }
}
