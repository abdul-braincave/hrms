<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Land Identification Requests</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Land Identification Requests</h3>
    <a href="{{ route('landidentification.create') }}" class="btn btn-primary">+ New Request</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Project Reference</th>
            <th>Location</th>
            <th>Size</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($records as $r)
            <tr>
              <td>{{ $r['request_id'] }}</td>
              <td>{{ $r['project_ref'] }}</td>
              <td>{{ $r['location'] }}</td>
              <td>{{ $r['size'] }}</td>
              <td>{{ $r['status'] }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center">No records</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>