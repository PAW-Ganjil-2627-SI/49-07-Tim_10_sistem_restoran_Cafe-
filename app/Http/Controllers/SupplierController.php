<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return SupplierResource::collection(Supplier::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new SupplierResource(Supplier::create($data));
    }

    public function show(Supplier $supplier)
    {
        return new SupplierResource($supplier);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate($this->aturan());
        $supplier->update($data);

        return new SupplierResource($supplier);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return response()->noContent();
    }

    private function aturan(): array
    {
        return [
            'nama_supplier'  => 'required|string|max:100',
            'jenis_pasokan'  => 'required|in:Segar,Kering',
            'barang_pasokan' => 'required|string|max:150',
            'alamat_toko'    => 'required|string',
            'no_telepon'     => 'required|string|max:20',
        ];
    }
}
