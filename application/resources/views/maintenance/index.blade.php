<!-- resources/views/maintenance/assets/index.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Asset & Equipments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a2e0ad9d4f.js" crossorigin="anonymous"></script>
</head>
<body class="p-4">

    <div class="container">
        <h2 class="mb-4"><i class="fa-solid fa-screwdriver-wrench"></i> Asset & Equipments Master</h2>

        <!-- Button trigger modal -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#assetModal">
            <i class="fa fa-plus"></i> Add Asset
        </button>

        <!-- Assets Table -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Equipment ID</th>
                    <th>Name & Type</th>
                    <th>Serial No / Barcode</th>
                    <th>Location</th>
                    <th>Purchase Date</th>
                    <th>Warranty</th>
                    <th>Last Maintenance</th>
                    <th>Next Scheduled</th>
                    <th>Criticality</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Sample Static Rows -->
                <tr>
                    <td>EQT-001</td>
                    <td>Hydraulic Press (Machine)</td>
                    <td>SN12345</td>
                    <td>Plant 1</td>
                    <td>2023-01-15</td>
                    <td>2 Years</td>
                    <td>2024-01-10</td>
                    <td>2024-07-10</td>
                    <td><span class="badge bg-danger">High</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#assetModal">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>EQT-002</td>
                    <td>Conveyor Belt (Equipment)</td>
                    <td>SN67890</td>
                    <td>Warehouse A</td>
                    <td>2022-09-05</td>
                    <td>1 Year</td>
                    <td>2023-09-01</td>
                    <td>2024-03-01</td>
                    <td><span class="badge bg-warning text-dark">Medium</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#assetModal">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Asset Modal -->
    <div class="modal fade" id="assetModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add / Edit Asset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Equipment ID / Code</label>
                            <input type="text" class="form-control" placeholder="EQT-001">
                        </div>
                        <div class="col">
                            <label class="form-label">Equipment Name & Type</label>
                            <input type="text" class="form-control" placeholder="Hydraulic Press (Machine)">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Serial No / Barcode</label>
                            <input type="text" class="form-control" placeholder="SN12345">
                        </div>
                        <div class="col">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" placeholder="Plant / Workcenter / Warehouse">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Purchase Date</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col">
                            <label class="form-label">Warranty Details</label>
                            <input type="text" class="form-control" placeholder="2 Years">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Last Maintenance Date</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col">
                            <label class="form-label">Next Scheduled Date</label>
                            <input type="date" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Criticality Level</label>
                        <select class="form-select">
                            <option>High</option>
                            <option>Medium</option>
                            <option>Low</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-success">Save</button>
                </form>
            </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
