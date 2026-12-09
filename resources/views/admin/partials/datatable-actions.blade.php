<div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
    <a href="{{ $showUrl }}" style="
        display:inline-block;
        padding:7px 12px;
        background:#e8f5f2;
        color:#087f70;
        border-radius:6px;
        text-decoration:none;
        font-size:12px;
        font-weight:600;
    ">Detail</a>

    @isset($editUrl)
        <a href="{{ $editUrl }}" style="
            display:inline-block;
            padding:7px 12px;
            background:#eaf2ff;
            color:#2563eb;
            border-radius:6px;
            text-decoration:none;
            font-size:12px;
            font-weight:600;
        ">Edit</a>
    @endisset

    @isset($deleteUrl)
        <form action="{{ $deleteUrl }}" method="POST"
            style="display:inline-block; margin:0;"
            onsubmit="return confirm('{{ $confirmMessage ?? 'Yakin ingin menghapus data ini?' }}')">
            @csrf
            @method('DELETE')
            <button type="submit" style="
                padding:7px 12px;
                background:#fff0f0;
                color:#dc2626;
                border:none;
                border-radius:6px;
                font-size:12px;
                font-weight:600;
                cursor:pointer;
            ">Hapus</button>
        </form>
    @endisset
</div>
