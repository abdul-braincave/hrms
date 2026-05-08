<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManufacturingOrder;
use Illuminate\Support\Facades\DB;

class ManufacturingOrderController extends Controller
{
    public function index()
    {
        $orders = ManufacturingOrder::orderBy('id', 'desc')->get();
        $product = DB::table('product')->pluck('product_name','product_id');
        $clients = DB::table('clients')
            ->select('client_id', 'client_company_name', 'f_name', 'last_name')
            ->get();

        $companyList = [];
        // dd($clients->toArray());

        foreach ($clients as $c) {
            $name = $c->client_company_name ==null ? ($c->f_name . ' ' . $c->last_name): $c->client_company_name;

            // $name = $c->client_company_name ?: ($c->f_name . ' ' . $c->last_name);
            $companyList[$c->client_id] = $name;
        }
        // dd($companyList);

        $status = DB::table('quotation')->pluck('status');

        $companies = DB::table('xin_companies')->pluck('name','company_id')->toArray();

        // dd($status->toArray());
        return view('manufacturing.mo.index', compact('orders','product','status','companyList','companies'));
    }

    public function create()
    {
        return view('manufacturing.mo.index', ['mode' => 'create']);
    }

    public function store(Request $request)
    {
        // dd($request->toArray());
        $validated = $request->validate([
            'name' => 'required',
            'quantity' => 'required|numeric|min:1',
            'uom' => 'required',
            'company' => 'required',
            'start_date' => 'required|date',
            'status' => 'required',
            'component_status' => 'required',
        ]);

        // Auto-generate MO number
        $mo_no = 'MO-' . str_pad(ManufacturingOrder::count() + 1, 4, '0', STR_PAD_LEFT);

        $order = new ManufacturingOrder();
        $order->mo_no = $mo_no;
        $order->name = $request->name;
        $order->uom = $request->uom;
        $order->qty = $request->quantity;
        $order->company_id = $request->company;
        $order->date = $request->start_date;
        $order->status = $request->status;
        $order->com_status = $request->component_status;
        $order->save();
        // ManufacturingOrder::create($validated);

        // return redirect()->route('mo.index')->with('success', 'Manufacturing Order Created');
        return response()->json('Manufacturing Order create Successfully');
    }

    public function edit($id)
    {
        $order = ManufacturingOrder::findOrFail($id);
        return view('manufacturing.mo.index', ['mode' => 'edit', 'order' => $order]);
    }




    public function update(Request $request, $id)
    {
        $order = ManufacturingOrder::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'quantity' => 'required|numeric',
            'uom' => 'required|string',
            'company' => 'required|string',
            'start_date' => 'required|date',
            'status' => 'required|string',
            'component_status' => 'required|string'
        ]);

        // MAP form fields → DB columns
        $order->name = $validated['name'];
        $order->qty = $validated['quantity'];
        $order->uom = $validated['uom'];
        $order->company_id = $validated['company'];
        $order->date = $validated['start_date'];
        $order->status = $validated['status'];
        $order->com_status = $validated['component_status'];

        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Manufacturing Order Updated',
            'data' => $order
        ]);
    }






    public function produce($id)
    {
        return view('manufacturing.mo.produce');
    }

    public function getOrders()
    {
        // dd('hello');
        $orders = ManufacturingOrder::select(
            'manufacturing_order.id',
            'manufacturing_order.mo_no',
            'manufacturing_order.date',
            'manufacturing_order.name',
            'manufacturing_order.com_status',
            'manufacturing_order.qty',
            'manufacturing_order.uom',
            'manufacturing_order.company_id',
            'manufacturing_order.status',
            'clients.client_company_name',
            'clients.f_name',
            'clients.last_name',
        )->join('clients','clients.client_id','=','manufacturing_order.company_id')->get();

        // dd($orders->toArray());

        return response()->json(["data" => $orders]);
    }

    public function destroy($id)
    {
        try {
            $mo = ManufacturingOrder::findOrFail($id);
            $mo->delete();

            return response()->json([
                'success' => true,
                'message' => 'Manufacturing Order deleted'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Manufacturing Order not found'
            ], 404);
        } catch (\Exception $e) {
            // optional: log error
            \Log::error('MO delete error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unable to delete - server error'
            ], 500);
        }
    }

    public function changeStatus(Request $request, $id)
    {
        $order = ManufacturingOrder::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true]);
    }

}
