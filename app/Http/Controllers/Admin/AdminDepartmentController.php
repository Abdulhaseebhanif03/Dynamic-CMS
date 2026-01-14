<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DepartmentSyncService;
use App\Services\DepartmentVariableService;
use Illuminate\Http\Request;

class AdminDepartmentController extends Controller
{
    protected DepartmentSyncService $syncService;
    protected DepartmentVariableService $variableService;

    public function __construct(
        DepartmentSyncService $syncService,
        DepartmentVariableService $variableService
    ) {
        $this->syncService = $syncService;
        $this->variableService = $variableService;
    }

    /**
     * Display all departments
     */
    public function index()
    {
        $departments = $this->syncService->getAllDepartments();
        $variables = $this->variableService->getAllVariables();

        return view('admin.departments.index', [
            'departments' => $departments,
            'variables' => $variables,
            'page_title' => 'Department Management'
        ]);
    }

    /**
     * Update department visibility
     */
    public function updateVisibility(Request $request)
    {
        $validated = $request->validate([
            'endpoint' => 'required|string',
            'visible' => 'required|boolean'
        ]);

        $success = $this->syncService->updateVisibility(
            $validated['endpoint'],
            $validated['visible']
        );

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Visibility updated successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to update visibility'
        ], 500);
    }

    /**
     * Update menu order
     */
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'required|string'
        ]);

        $success = $this->syncService->updateMenuOrder($validated['order']);

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to update order'
        ], 500);
    }

    /**
     * Resync all departments
     */
    public function resync()
    {
        try {
            $result = $this->syncService->syncAll();

            if ($result['success']) {
                return redirect()
                    ->route('admin.departments.index')
                    ->with('success', "Synced {$result['total_synced']} departments from {$result['apis_synced']} APIs!");
            } else {
                return redirect()
                    ->route('admin.departments.index')
                    ->with('error', 'Sync failed. Check API configuration.');
            }
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', 'Sync error: ' . $e->getMessage());
        }
    }

    /**
     * Show variable management page
     */
    public function variables()
    {
        $variables = $this->variableService->getAllVariables();

        return view('admin.departments.variables', [
            'variables' => $variables,
            'page_title' => 'Department Variables'
        ]);
    }

    /**
     * Update variables
     */
    public function updateVariables(Request $request)
    {
        $validated = $request->validate([
            'variables' => 'required|array',
            'variables.*' => 'required|string'
        ]);

        $success = $this->variableService->updateVariables($validated['variables']);

        if ($success) {
            return redirect()
                ->route('admin.departments.variables')
                ->with('success', 'Variables updated successfully!');
        }

        return redirect()
            ->route('admin.departments.variables')
            ->with('error', 'Failed to update variables');
    }

    /**
     * Add new variable
     */
    public function addVariable(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|regex:/^\[Var_[A-Za-z0-9_]+\]$/',
            'value' => 'required|string'
        ]);

        $success = $this->variableService->setVariable(
            $validated['name'],
            $validated['value']
        );

        if ($success) {
            return redirect()
                ->route('admin.departments.variables')
                ->with('success', 'Variable added successfully!');
        }

        return redirect()
            ->route('admin.departments.variables')
            ->with('error', 'Failed to add variable');
    }
}
