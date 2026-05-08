<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">

                <div id="files-grid" class="d-flex flex-wrap" style="gap:12px;">
                    @forelse($files as $f)
                        <div class="file-tile border p-2" data-id="{{ $f->id }}" style="width:160px;text-align:center;">
                            @php $url = asset('storage/' . $f->file_path); @endphp
                            @if(str_contains($f->mime_type, 'image'))
                                <img src="{{ $url }}" style="width:100%;height:110px;object-fit:cover;border-radius:4px" />
                            @else
                                <div style="width:100%;height:110px;display:flex;align-items:center;justify-content:center;background:#f5f5f5;border-radius:4px;">
                                    <i class="ti-file" style="font-size:28px"></i>
                                </div>
                            @endif
                            <div class="mt-2 small text-truncate" title="{{ $f->file_name }}">{{ $f->file_name }}</div>
                            <div class="mt-1">
                                <a href="{{ asset('storage/' . $f->file_path) }}" target="_blank" class="btn btn-sm btn-info">View</a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted p-4">No files uploaded</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
