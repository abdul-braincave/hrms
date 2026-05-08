<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Land Identification</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

  <h3>Create Land Identification Request</h3>
  <form action="{{ route('landidentification.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm bg-white">
    @csrf

    <div class="mb-3">
      <label>Project Reference</label>
      <input type="text" name="project_ref" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Location</label>
      <input type="text" name="location" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Survey Number(s)</label>
      <input type="text" name="survey_number" class="form-control">
    </div>

    <div class="mb-3">
      <label>Proposed Land Size</label>
      <input type="text" name="size" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Zoning Category</label>
      <input type="text" name="zoning" class="form-control">
    </div>

    <div class="mb-3">
      <label>Feasibility Report (Upload)</label>
      <input type="file" name="feasibility_report" class="form-control">
    </div>

    <div class="mb-3">
      <label>Site Survey Findings</label>
      <textarea name="site_survey" class="form-control"></textarea>
    </div>

    <div class="mb-3">
      <label>Environmental Impact Notes</label>
      <textarea name="environment_notes" class="form-control"></textarea>
    </div>

    <div class="mb-3">
      <label>Financial Feasibility Score (1-10)</label>
      <input type="number" name="financial_score" class="form-control" min="1" max="10">
    </div>

    <div class="mb-3">
      <label>Legal Risk Score (1-10)</label>
      <input type="number" name="legal_score" class="form-control" min="1" max="10">
    </div>

    <div class="mb-3">
      <label>Environmental Risk Score (1-10)</label>
      <input type="number" name="env_score" class="form-control" min="1" max="10">
    </div>

    <div class="mb-3">
      <label>Benefits</label>
      <textarea name="benefits" class="form-control"></textarea>
    </div>

    <div class="mb-3">
      <label>Challenges/Risks</label>
      <textarea name="challenges" class="form-control"></textarea>
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-select" required>
        <option value="Draft">Draft</option>
        <option value="Submitted">Submitted</option>
        <option value="Under Review">Under Review</option>
        <option value="Approved">Approved</option>
        <option value="Rejected">Rejected</option>
      </select>
    </div>

    <button class="btn btn-success">Save Request</button>
    <a href="{{ route('landidentification.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</body>
</html>