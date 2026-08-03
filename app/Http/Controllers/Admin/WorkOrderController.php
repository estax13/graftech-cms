<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Models\Service;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with('service')->orderBy('created_at', 'desc')->get();
        return view('admin.work_orders.index', compact('workOrders'));
    }

    public function create()
    {
        $services = Service::all();
        return view('admin.work_orders.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_phone' => 'nullable|string|max:255',
            'client_address' => 'nullable|string',
            'description' => 'required|string',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'total_cost' => 'nullable|numeric',
            'service_id' => 'nullable|exists:services,id',
            'scheduled_date' => 'nullable|date',
        ]);

        WorkOrder::create($request->all());

        return redirect()->route('admin.work_orders.index')->with('success', 'Ordem de serviço criada com sucesso.');
    }

    public function edit(WorkOrder $workOrder)
    {
        $services = Service::all();
        return view('admin.work_orders.edit', compact('workOrder', 'services'));
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_phone' => 'nullable|string|max:255',
            'client_address' => 'nullable|string',
            'description' => 'required|string',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'total_cost' => 'nullable|numeric',
            'service_id' => 'nullable|exists:services,id',
            'scheduled_date' => 'nullable|date',
        ]);

        $workOrder->update($request->all());

        return redirect()->route('admin.work_orders.index')->with('success', 'Ordem de serviço atualizada com sucesso.');
    }

    public function destroy(WorkOrder $workOrder)
    {
        $workOrder->delete();
        return redirect()->route('admin.work_orders.index')->with('success', 'Ordem de serviço removida com sucesso.');
    }
}
