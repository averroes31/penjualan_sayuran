@extends('layouts.app')

@section('content')
<div class="container">
    <h3>📦 Pesanan Saya</h3>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div style="color:red">{{ session('error') }}</div>
    @endif

    <table border="1" cellpadding="10" width="100%">
        <tr>
            <th>Total</th>
            <th>Status</th>
            <th>Alamat</th>
            <th>Maps</th>
            <th>Aksi</th>
        </tr>

        @foreach($orders as $o)
        <tr>
            <td>Rp {{ number_format($o->total) }}</td>
            <td>
                @if($o->status == 'pending')
                    ⏳ Pending
                @elseif($o->status == 'process')
                    🚚 Diproses
                @elseif($o->status == 'done')
                    ✅ Selesai
                @elseif($o->status == 'cancel')
                    ❌ Dibatalkan
                @endif
            </td>
            <td>{{ $o->address }}</td>
            <td>
                <iframe 
                    width="250" 
                    height="150" 
                    style="border:0" 
                    loading="lazy" 
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps?q={{ urlencode($o->address) }}&output=embed">
                </iframe>
            </td>
            <td>
                {{-- TOMBOL BATALKAN --}}
                @if($o->status == 'pending' || $o->status == 'process')
                    <form action="{{ route('orders.cancel', $o->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button type="submit" style="background:orange;color:white;border:none;padding:6px 12px;border-radius:5px;">
                            ❌ Batalkan
                        </button>
                    </form>
                @endif

                {{-- TOMBOL HAPUS --}}
                <form action="{{ route('orders.destroy', $o->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus pesanan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:red;color:white;border:none;padding:6px 12px;border-radius:5px;">
                        🗑️ Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <br>

    <a href="{{ route('shop.index') }}">
        ⬅️ Kembali Belanja
    </a>
</div>
@endsection