<?php

namespace App\Http\Controllers;

use App\Models\GatePass;
use Illuminate\Http\Request;
use App\Models\GatePassData;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class GatePassController extends Controller
{ 
    protected $isApi;
    protected $page;
    public function __construct(Request $request)
    {
        // Check if the request is for API
        $this->isApi = $request->is('api/*');
        // Define the base view path for web views
        $this->page = 'gate-pass.';
    }

    /**
     * Display a listing of the resource.
     */

      public function index(Request $request)
        {
            if ($request->ajax() || $this->isApi) {
                $status = $request->input('filterStatus');
                $fromDate = $request->input('from_date');
                $toDate = $request->input('to_date');
                $companyId = Session::get('company_id');
                $companyLocationId = Session::get('company_location_id');

                // Use Query Builder to select data
                $gatePasses = DB::table('gate_passes as gt')
                    ->select(
                        'gt.id',
                        'gt.company_id',
                        'gt.location_id',
                        'gt.gate_pass_no',
                        'gt.gate_pass_date',
                        'gt.description',
                        'gt.driver_name',
                        'gt.status',
                        'gt.gate_pass_status'
                    )
                    ->whereBetween('gt.gate_pass_date', [$fromDate, $toDate])
                    ->where('gt.company_id', $companyId)
                    ->where('gt.location_id', $companyLocationId);
                    if ($status) {
                    $gatePasses = $gatePasses->where('gt.status', $status);
                }
                $gatePasses = $gatePasses->get();

                // If rendering in a web view (for non-API requests)
                if (!$this->isApi) {
                    return webResponse($this->page, 'indexAjax', compact('gatePasses'));
                }
                // Return JSON response for API requests
                return jsonResponse($gatePasses, ' Gate Pass Retrieved Successfully', 'success', 200);
            }

            if (!$this->isApi) {
                return view($this->page . 'index');
            }
        }
    
    /**
     * Show the form for creating a new resource.
     */
        public function create()
        {
            if ($this->isApi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid endpoint for API.',
                ], 400);
            }
            $purchaseOrders = DB::table('purchase_orders as po')
                ->select(
                    'po.id',
                    'po.po_no',
                    'po.supplier_id',
                    'po.status',
                )
                ->where('po.status', '!=', 2) 
                ->orderBy('po.id', 'desc')
                ->get();
            $purchaseOrders = $purchaseOrders->toArray();
            $departmentsFile = storage_path('app/json_files/departments.json');
            if (!file_exists($departmentsFile)) {
                generate_json('departments');
            }
            $departments = json_decode(file_get_contents($departmentsFile), true);
            return view($this->page . 'create', compact('purchaseOrders', 'departments'));
        }


    /**
     * Store a newly created resource in storage.
     */
      public function store(Request $request){

        try {
            $validatedData = $request->validate([
                'gate_pass_date' => 'required|date',
                'main_description' => 'nullable|string|max:255',
                'type' => 'required|string',
                'vehicle_no' => 'required|string',
                'driver_name' => 'required|string',
                'driver_cnic' => 'required|string',
                'po_ids' => 'required|array',
                'po_ids.*' => 'required|integer',
            ]);

            // Proceed with your logic if validation passes.
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
 
        try {
            $gatePass = new GatePass();
            $gatePass->gate_pass_no = GatePass::VoucherNo();
            $gatePass->gate_pass_date = $request->gate_pass_date;
            $gatePass->type = $request->type;
            $gatePass->vehicle_no = $request->vehicle_no;
            $gatePass->driver_name = $request->driver_name;
            $gatePass->driver_cnic = $request->driver_cnic;
            $gatePass->gate_in_time = $request->gate_in_time;
            $gatePass->gate_out_time = $request->gate_out_time;
            $gatePass->description = $request->remarks;
            $gatePass->save();
           

            // Insert data into gatePassData
           foreach ($request->po_ids as $poId) {
                $gatePassData = new GatePassData();
                $gatePassData->gate_pass_id = $gatePass->id;
                $gatePassData->po_id = $poId;
                $gatePassData->save();
         }
            //Commit transaction

            return redirect()
                ->route($this->page . 'index')
                ->with('success',  ' Gate Pass Created Successfully');
        } catch (Exception $e) {
            // Rollback transaction
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again.']);
        }
    
      }
    /**
     * Display the specified resource.
     */
    public function show(GatePass $gatePass)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit($id)
        {
            $gatePass = DB::table('gate_passes as gp')
                ->select(
                    'gp.id',
                    'gp.company_id',
                    'gp.location_id',
                    'gp.gate_pass_no',
                    'gp.gate_pass_date',
                    'gp.gate_in_time',
                    'gp.gate_out_time',
                    'gp.type',
                    'gp.vehicle_no',
                    'gp.driver_name',
                    'gp.driver_cnic',
                    'gp.description',
                    'gp.status'
                )
                ->where('gp.id', $id)
                ->first();

            if (!$gatePass) {
                return redirect()->back()->with('error', 'Gate Pass not found.');
            }

            // ✅ Fetch purchase orders (same as create)
            $purchaseOrders = DB::table('purchase_orders as po')
                ->select(
                    'po.id',
                    'po.po_no',
                    'po.supplier_id',
                    'po.status'
                )
                ->where('po.status', '!=', 2)
                ->orderBy('po.id', 'desc')
                ->get();

            // ✅ Fetch already-linked PO IDs from gate_pass_data
          $selectedPoIds = DB::table('gate_pass_datas')
            ->where('gate_pass_id', $id)
            ->pluck('po_id')
            ->toArray();


            // ✅ Load departments JSON (same as create)
            $departmentsFile = storage_path('app/json_files/departments.json');
            if (!file_exists($departmentsFile)) {
                generate_json('departments');
            }
            $departments = json_decode(file_get_contents($departmentsFile), true);
            // ✅ Return the edit view
            return view($this->page . 'edit', compact('gatePass', 'purchaseOrders', 'selectedPoIds', 'departments'));
        }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Start transaction
        // DB::beginTransaction();
        try {
            $gatePass = GatePass::findOrFail($id);
            $gatePass->gate_pass_date = $request->gate_pass_date;
            $gatePass->type = $request->type;
            $gatePass->vehicle_no = $request->vehicle_no;
            $gatePass->driver_name = $request->driver_name;
            $gatePass->driver_cnic = $request->driver_cnic;
            $gatePass->description = $request->remarks;
            $gatePass->gate_in_time = $request->gate_in_time;
            $gatePass->gate_out_time = $request->gate_out_time;
            $gatePass->save();
      

            GatePassData::where('gate_pass_id', $gatePass->id)->delete();
            foreach ($request->po_ids as $poId) {
                $gatePassData = new GatePassData();
                $gatePassData->gate_pass_id = $gatePass->id;
                $gatePassData->po_id = $poId;
                $gatePassData->save();
            }
            // DB::commit();

            return redirect()
                ->route($this->page . 'index')
                ->with('success', 'Gate Pass Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again.']);
        }
    }
    public function status($id)
    {
        $gatePass = GatePass::find($id);
        $gatePass->status = 1;
        $gatePass->save();
        return response()->json(['success' => 'Gate Pass marked as active successfully!']);
    }
    public function destroy($id)
    {
        $gatePass = GatePass::find($id);
        $gatePass->status = 2;
        $gatePass->save();
        return response()->json(['success' => 'Gate Pass marked as inactive successfully!']);
    }
}
