<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\MinioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        return view('customers.index', [
            'customers' => Customer::query()->latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'external_id' => ['nullable', 'string', 'max:120'],
        ]);

        Customer::updateOrCreate(
            ['email' => $data['email']],
            $data,
        );

        return back()->with('status', 'Data pelanggan berhasil disimpan.');
    }

    public function uploadMinio(Request $request, Customer $customer, MinioService $minioService): RedirectResponse
    {
        $request->validate([
            'document' => ['required', 'file', 'max:10240'], // 10MB max
        ]);

        $uploaded = $minioService->uploadCustomerFile($request->file('document'));

        $customer->update([
            'minio_object_url' => $uploaded['url'],
            'minio_object_key' => $uploaded['object_key'],
            'document_name' => $uploaded['original_name'],
        ]);

        return back()->with('status', "File {$uploaded['original_name']} berhasil diunggah ke Database customer (Min.io) Cloud Object Store!");
    }
}
