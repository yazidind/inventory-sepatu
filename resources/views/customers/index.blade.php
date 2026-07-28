@extends('layouts.app')

@section('title', 'Database Customer (Min.io) Cloud Object Store')

@section('content')
    <div style="background: linear-gradient(135deg, #475569 0%, #1e293b 100%); color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
            <span style="background: rgba(255,255,255,0.25); padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">DIAGRAM NODE: MIN.IO OBJECT STORE</span>
            <span style="background: #e2e8f0; color: #0f172a; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">S3 Object Storage Driver</span>
        </div>
        <h2 style="margin: 0 0 4px; color: white; font-size: 20px;">Database Customer &amp; MinIO Cloud Object Store</h2>
        <p style="margin: 0; opacity: 0.9; font-size: 13px;">
            Penyimpanan terpusat dokumen pelanggan, bukti transfer, dan foto profil pada **Min.io Cloud Object Store** yang terhubung langsung dengan **E-Commerce (User)**.
        </p>
    </div>

    <section class="panel">
        <div class="panel-head" style="margin-bottom: 16px;">
            <div>
                <h2 style="margin: 0;">Daftar Data &amp; Dokumen Pelanggan (MinIO)</h2>
                <p class="muted" style="margin: 4px 0 0; font-size: 13px;">Pelanggan dapat mengunggah berkas ke MinIO Bucket <code>customer-store</code></p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Kontak &amp; Email</th>
                    <th>Alamat</th>
                    <th>Dokumen MinIO Cloud Store</th>
                    <th>Aksi Unggah MinIO</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td><strong>#{{ $customer->id }}</strong></td>
                        <td>
                            <strong>{{ $customer->name }}</strong>
                            @if ($customer->external_id)
                                <div style="font-size: 11px; color: #64748b;">Ext ID: {{ $customer->external_id }}</div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $customer->email }}</div>
                            <div style="font-size: 12px; color: #64748b;">{{ $customer->phone ?? 'No HP: -' }}</div>
                        </td>
                        <td style="font-size: 13px; color: #475467; max-width: 200px;">
                            {{ $customer->address ?? '-' }}
                        </td>
                        <td>
                            @if ($customer->minio_object_url)
                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                    <span class="badge" style="background: #f1f5f9; color: #0f172a; font-weight: 700;">
                                        📁 {{ $customer->document_name ?? 'Dokumen MinIO' }}
                                    </span>
                                    <a href="{{ $customer->minio_object_url }}" target="_blank" style="font-size: 12px; color: #2563eb; text-decoration: underline;">
                                        Lihat File MinIO
                                    </a>
                                </div>
                            @else
                                <span class="muted">Belum ada file di MinIO</span>
                            @endif
                        </td>
                        <td>
                            <form method="post" action="{{ route('customers.minio', $customer->id) }}" enctype="multipart/form-data" style="display: flex; gap: 6px; align-items: center;">
                                @csrf
                                <input type="file" name="document" required style="font-size: 11px; max-width: 170px;">
                                <button type="submit" style="background: #475569; font-size: 11px; padding: 4px 8px; font-weight: 600;">
                                    Upload MinIO
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align: center; padding: 24px; color: #64748b;">Belum ada data pelanggan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">
            {{ $customers->links() }}
        </div>
    </section>
@endsection
