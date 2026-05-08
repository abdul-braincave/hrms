<input type="hidden" id="modal_type" value="files">
<input type="hidden" id="quotation_id_modal" value="{{ $quotation_id ?? 0 }}">
<input type="hidden" id="source" value="{{ $source ?? '' }}">

<div class="mb-2">
    <div id="dropzone-area"
        style="min-height:150px;border:2px dashed #cfcfcf;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-direction:column;padding:16px;cursor:pointer;">
        <div id="dropzone-instructions">
            <strong>Drag & drop files here</strong>
            <div class="small text-muted">PDF or images. Files will upload when you click Submit.</div>
            <div class="mt-2"><button type="button" id="pickFilesBtn" class="btn btn-sm btn-outline-primary">Choose
                    files</button></div>
        </div>
        <input type="file" id="files_input" multiple style="display:none" accept="image/*,application/pdf" />
    </div>
</div>

<div id="files-preview" class="d-flex flex-wrap" style="gap:10px;margin-top:12px;">
    <!-- previews inserted here -->
    @foreach ($filesList as $f)
        <div class="file-tile border p-2" data-id="{{ $f->id }}" style="width:140px;text-align:center;">
            @php $url = asset('storage/' . $f->file_path); @endphp
            @if (str_contains($f->mime_type, 'image'))
                <img src="{{ $url }}" style="width:100%;height:90px;object-fit:cover;border-radius:4px" />
            @else
                <div
                    style="width:100%;height:90px;display:flex;align-items:center;justify-content:center;background:#f5f5f5;border-radius:4px;">
                    <i class="ti-file" style="font-size:28px"></i>
                </div>
            @endif
            <div class="mt-1 small text-truncate" title="{{ $f->file_name }}">{{ $f->file_name }}</div>
            <div class="mt-1">
                <button type="button" class="btn btn-sm btn-danger fileDeleteBtn"
                    data-id="{{ $f->id }}">Delete</button>
                <a href="{{ asset('storage/' . $f->file_path) }}" target="_blank" class="btn btn-sm btn-info">View</a>
            </div>
        </div>
    @endforeach
</div>

<script>
    (function() {
        const dropzoneArea = document.getElementById('dropzone-area');
        const filesInput = document.getElementById('files_input');
        const pickFilesBtn = document.getElementById('pickFilesBtn');
        const preview = document.getElementById('files-preview');

        let filesBuffer = [];

        function renderBufferPreviews() {

            preview.querySelectorAll('[data-temp="true"]').forEach(el => el.remove());

            filesBuffer.forEach((file, idx) => {
                const tile = document.createElement('div');
                tile.className = 'file-tile border p-2';
                tile.style.width = '140px';
                tile.style.textAlign = 'center';
                tile.setAttribute('data-temp', 'true');

                const reader = new FileReader();
                const inner = document.createElement('div');

                reader.onload = function(e) {
                    if (file.type.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.style.width = '100%';
                        img.style.height = '90px';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '4px';
                        img.src = e.target.result;
                        inner.appendChild(img);
                    } else {
                        const holder = document.createElement('div');
                        holder.style.width = '100%';
                        holder.style.height = '90px';
                        holder.style.display = 'flex';
                        holder.style.alignItems = 'center';
                        holder.style.justifyContent = 'center';
                        holder.style.background = '#f5f5f5';
                        holder.style.borderRadius = '4px';
                        holder.innerHTML = '<i class="ti-file" style="font-size:28px"></i>';
                        inner.appendChild(holder);
                    }

                    const name = document.createElement('div');
                    name.className = 'mt-1 small text-truncate';
                    name.style.fontSize = '12px';
                    name.title = file.name;
                    name.textContent = file.name;

                    const btns = document.createElement('div');
                    btns.className = 'mt-1';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-sm btn-danger';
                    removeBtn.textContent = 'Remove';
                    removeBtn.onclick = function() {
                        filesBuffer.splice(idx, 1);
                        renderBufferPreviews();
                    };

                    btns.appendChild(removeBtn);

                    tile.appendChild(inner);
                    tile.appendChild(name);
                    tile.appendChild(btns);

                    preview.prepend(tile);
                };

                reader.readAsDataURL(file);
            });
        }

        pickFilesBtn.addEventListener('click', function() {
            filesInput.click();
        });

        filesInput.addEventListener('change', function(e) {
            const selected = Array.from(e.target.files);
            filesBuffer = filesBuffer.concat(selected);
            renderBufferPreviews();
            filesInput.value = '';
        });

        ['dragenter', 'dragover'].forEach(ev => {
            dropzoneArea.addEventListener(ev, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzoneArea.style.borderColor = '#20a8d8';
                dropzoneArea.style.background = '#f6fbfd';
            });
        });
        ['dragleave', 'drop'].forEach(ev => {
            dropzoneArea.addEventListener(ev, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzoneArea.style.borderColor = '#cfcfcf';
                dropzoneArea.style.background = 'transparent';
            });
        });

        dropzoneArea.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const dropped = Array.from(dt.files || []);
            if (dropped.length) {
                filesBuffer = filesBuffer.concat(dropped);
                renderBufferPreviews();
            }
        });

        window.__quo_files_buffer = filesBuffer;

        window.__quo_get_files_buffer = function() {
            return filesBuffer;
        };
    })();
</script>
