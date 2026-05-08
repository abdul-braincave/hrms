<?php

namespace App\Http\Controllers\Manufacturing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BillOfMaterial;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BillOfMaterialController extends Controller
{
    /**
     * Show BOM List Page
     */
    public function index()
    {
        $product = DB::table('product')->get();
        $boms = $this->getBoms();
        return view('manufacturing.bom.index',compact('product','boms'));
    }

    /**
     * Fetch All BOM Records (DataTables)
     */
    public function getBoms()
    {
        $boms = BillOfMaterial::select(
            'id',
            'bom_id',
            'name',
            'version',
            'uom',
            'qty',
            'effective_from',
            'effective_to',
            'status'
        )->get();

        // return response()->json(["data" => $boms]);
        return $boms;
    }


    // Fetch UOM for Product
    function getUom($product_name)
    {
        $uom = DB::table('product')->where('product_name', $product_name)->value('std_uom');
        return response()->json(['uom' => $uom]);
    }

    /**
     * Store New BOM
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'bom_id'         => 'required|unique:bill_of_material,bom_id',
            'name'           => 'required',
            'version'        => 'required',
            'uom'            => 'required',
            'qty'            => 'required|numeric',
            'effective_from' => 'required|date',
            'effective_to'   => 'nullable|date',
            'status'         => 'required',
            'components' => 'required|array|min:1'
        ]);

        $lastBom = BillOfMaterial::orderBy('bom_id', 'desc')->first();
        $nextNumber = $lastBom ? intval(substr($lastBom->bom_id, -3)) + 1 : 1;
        $bomId = 'JKS/BOM/' . Carbon::now()->timestamp . '/' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        $request->merge(['bom_id' => $bomId]);

        $bom = BillOfMaterial::create($request->except('components'));

        foreach ($request->components as $key => $component) {
            DB::table('bom_components')->insert([
                'bom_id'     => $bom->id,
                'components'  => $component['component'],
                'qty'        => $component['qty'],
                'unit'       => $component['unit'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'BOM created successfully'
        ]);
    }

    public function edit($id)
    {
        $bom = BillOfMaterial::find($id);

        $bom_components = DB::table('bom_components')
            ->where('bom_id', $id)
            ->select('components', 'qty', 'unit')
            ->get();

        if (!$bom) {
            return response()->json(['success' => false, 'message' => 'Record not found']);
        }

        return response()->json([
            'success' => true,
            'data'    => $bom,
            'components' => $bom_components
        ]);
    }

    /**
     * Update Existing BOM
     */
    public function update(Request $req, $id)
    {
        $req->validate([
            // 'bom_id'         => "required|unique:bill_of_materials,bom_id,$id",
            'name'           => 'required',
            'version'        => 'required',
            'uom'            => 'required',
            'qty'            => 'required|numeric',
            'effective_from' => 'required|date',
            'effective_to'   => 'nullable|date',
            'status'         => 'required',
            'components' => 'required|array|min:1',
            'components.*.component' => 'required|string',
            'components.*.qty'       => 'required|numeric|min:1',
            'components.*.unit'      => 'required|string',
        ]);

        $bom = BillOfMaterial::find($id);

        if (!$bom) {
            return response()->json(['success' => false, 'message' => 'Record not found']);
        }

        $bom->update($req->except('components'));

        // Delete all existing components of this BOM
        DB::table('bom_components')->where('bom_id', $id)->delete();

        foreach ($req->components as $key => $component) {
            DB::table('bom_components')->insert([
                'bom_id'     => $id,
                'components'  => $component['component'],
                'qty'        => $component['qty'],
                'unit'       => $component['unit'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'BOM updated successfully'
        ]);
    }

    /**
     * Delete BOM
     */
    public function destroy($id)
    {
        $bom = BillOfMaterial::find($id);

        if (!$bom) {
            return response()->json(['success' => false, 'message' => 'Record not found']);
        }

        // Delete all existing components of this BOM
        DB::table('bom_components')->where('bom_id', $id)->delete();

        $bom->delete();

        return response()->json([
            'success' => true,
            'message' => 'BOM deleted successfully'
        ]);
    }
}
