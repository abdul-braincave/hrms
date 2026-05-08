<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Land and Data Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { background:#f8fafc; }
    .section-title{background:#f8f9fa;padding:8px 12px;font-weight:700;border-left:5px solid #0d6efd;margin:20px 0 12px}
    .card-soft{background:#fff;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,.05);padding:16px}
    .dropzone{border:2px dashed #d1d5db;border-radius:8px;background:#fafafa;padding:18px;text-align:center;transition:.2s}
    .dropzone.dragover{background:#eef2ff;border-color:#0d6efd}
    .doc-list .list-group-item{display:flex;align-items:center;gap:8px}
  </style>
</head>
<body class="p-4">

  <h3 class="mb-3">Land and Data Management</h3>

  <form method="POST" action="{{ route('landdata.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-3">
      <!-- Land Parcel -->
      <div class="col-lg-6">
        <div class="card-soft">
          <div class="section-title">Land Parcel</div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Parcel ID</label>
              <input type="text" name="parcel_id" class="form-control" placeholder="LP-001" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Survey Number</label>
              <input type="text" name="survey_number" class="form-control" placeholder="1234">
            </div>

            <div class="col-md-6">
              <label class="form-label">Location</label>
              <select name="location" class="form-select">
                <option>Village A</option>
                <option>Village B</option>
                <option>Greenfield</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">State</label>
              <select name="state" class="form-select">
                <option>State X</option>
                <option>State Y</option>
                <option>State Z</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Land Type</label>
              <select name="land_type" class="form-select">
                <option>Agricultural</option>
                <option>Residential</option>
                <option>Commercial</option>
                <option>Industrial</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Zoning</label>
              <select name="zoning" class="form-select">
                <option>Residential</option>
                <option>Commercial</option>
                <option>Industrial</option>
                <option>Mixed Use</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                <option>Identified</option>
                <option>Under Negotiation</option>
                <option>Acquired</option>
                <option>On Hold</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Area / Size (sq.m)</label>
              <input type="number" name="area" class="form-control" min="0" step="0.01">
            </div>

            <div class="col-12">
              <label class="form-label">Boundaries / Coordinates</label>
              <input type="text" name="boundaries" class="form-control" placeholder="40.7128° N, 74.0060° W">
            </div>
          </div>
        </div>
      </div>

      <!-- Owner -->
      <div class="col-lg-6">
        <div class="card-soft">
          <div class="section-title">Owner</div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Owner ID</label>
              <input type="text" name="owner_id" class="form-control" placeholder="O-001">
            </div>
            <div class="col-md-6">
              <label class="form-label">Full Name / Organization</label>
              <input type="text" name="owner_name" class="form-control" placeholder="John Doe">
            </div>

            <div class="col-md-6">
              <label class="form-label">Contact Information</label>
              <input type="text" name="contact" class="form-control" placeholder="(855) 123-4567">
            </div>
            <div class="col-md-6">
              <label class="form-label">Ownership Percentage</label>
              <input type="number" name="ownership_percentage" class="form-control" min="0" max="100" value="100">
            </div>

            <div class="col-12">
              <label class="form-label">Documents</label>
              <div id="dropzone" class="dropzone">
                <p class="mb-2">Drop files or upload</p>
                <input id="docsInput" type="file" name="documents[]" multiple class="form-control" style="display:none">
                <button type="button" id="btnUpload" class="btn btn-primary btn-sm">
                  <i class="fa-solid fa-upload"></i> Upload Document
                </button>
              </div>

              <ul id="docList" class="list-group list-group-flush doc-list mt-2"></ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="section-title">Actions</div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success">Save</button>
      <a href="{{ route('landdata.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>

<script>
  const dz = document.getElementById('dropzone');
  const input = document.getElementById('docsInput');
  const btn = document.getElementById('btnUpload');
  const list = document.getElementById('docList');
  btn.addEventListener('click', () => input.click());
  input.addEventListener('change', () => renderList(input.files));
  ['dragenter','dragover'].forEach(evt => dz.addEventListener(evt, e => {
    e.preventDefault(); e.stopPropagation(); dz.classList.add('dragover');
  }));
  ['dragleave','drop'].forEach(evt => dz.addEventListener(evt, e => {
    e.preventDefault(); e.stopPropagation(); dz.classList.remove('dragover');
  }));
  dz.addEventListener('drop', e => {
    input.files = e.dataTransfer.files; 
    renderList(input.files);
  });
  function renderList(files) {
    list.innerHTML = '';
    Array.from(files).forEach(f => {
      const li = document.createElement('li');
      li.className = 'list-group-item';
      li.innerHTML = `<i class="fa-regular fa-file"></i> ${f.name}`;
      list.appendChild(li);
    });
  }
</script>
</body>
</html>