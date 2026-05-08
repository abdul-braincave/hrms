@extends('layout.wrapper')

@section('content')
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Logo section -->
            <div class="logo">
                <a class="navbar-brand" href="{{ url('/hrms/admin/dashboard') }}">
                    <img src="{{ runtimeLogoSmall() }}" alt="homepage" class="logo-small" />
                    <img src="{{ runtimeLogoLarge() }}" alt="homepage" class="logo-large" />
                </a>
            </div>

            <!-- Quality Control Menus -->
            <nav>
                <a href="javascript:void(0)" id="menu-quality-teams" class="active">
                    <i class="bi bi-people-fill me-1"></i> Quality Teams
                </a>
                <a href="javascript:void(0)" id="menu-control-points">
                    <i class="bi bi-geo-alt-fill me-1"></i> Control Points
                </a>
                <a href="javascript:void(0)" id="menu-quality-checks">
                    <i class="bi bi-check2-circle me-1"></i> Quality Checks
                </a>
                <a href="javascript:void(0)" id="menu-quality-alerts">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Quality Alerts
                </a>
                <a href="javascript:void(0)" id="menu-product-checks">
                    <i class="bi bi-tools me-1"></i> Product Checks
                </a>

            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 p-3">

            <!-- Quality Teams Section -->
            <div id="section-quality-teams">
                <div class="card shadow">
                    <div class="card-header d-flex justify-content-end">
                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addTeamModal">
                            New
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-light text-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Team Name</th>
                                    <th>Responsible</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>QT01</td>
                                    <td>Incoming Inspection</td>
                                    <td>John</td>
                                </tr>
                                <tr>
                                    <td>QT02</td>
                                    <td>Production Quality</td>
                                    <td>Sara</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Control Points Section -->
            <div id="section-control-points" class="d-none">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="h2">Control Points</h2>
                    </div>
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <p>Define checkpoints in manufacturing process.</p>
                    </div>
                </div>
            </div>

            <!-- Quality Checks Section -->
            <div id="section-quality-checks" class="d-none">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="h2">Quality Checks</h2>
                    </div>
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <p>Log inspections/tests performed on products.</p>
                    </div>
                </div>
            </div>

            <!-- Quality Alerts Section -->
            <div id="section-quality-alerts" class="d-none">
                <div class="card shadow">
                    <div class="card-body">
                        <h2>Quality Alerts</h2>
                    </div>
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <p>Track issues and alerts raised during QC.</p>
                    </div>
                </div>
            </div>

            <!-- Product Checks Section -->
            <div id="section-product-checks" class="d-none">
                <div class="card shadow">
                    <div class="card-body">
                        <h2>Product Checks</h2>
                    </div>
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <p>Maintain product-specific quality checklists.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Team Modal -->
    <div class="modal fade" id="addTeamModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Quality Team</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-12">
                            <label class="form-label">Team Name</label>
                            <input type="text" name="team_name" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Responsible Person</label>
                            <input type="text" name="responsible" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add Team</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const menus = {
            "menu-quality-teams": "section-quality-teams",
            "menu-control-points": "section-control-points",
            "menu-quality-checks": "section-quality-checks",
            "menu-quality-alerts": "section-quality-alerts",
            "menu-product-checks": "section-product-checks",
        };

        const menuHeadings = {
            "menu-quality-teams": "Quality Teams",
            "menu-control-points": "Control Points",
            "menu-quality-checks": "Quality Checks",
            "menu-quality-alerts": "Quality Alerts",
            "menu-product-checks": "Product Checks",
        };

        $.each(menus, function(menuId, sectionId) {
            $("#" + menuId).on("click", function() {

                $.each(menus, function(_, secId) {
                    $("#" + secId).addClass("d-none");
                });

                $.each(menus, function(id) {
                    $("#" + id).removeClass("active");
                });

                $("#" + sectionId).removeClass("d-none");
                $(this).addClass("active");

                // Set the header-heading's HTML
                $(".header-heading").html(menuHeadings[menuId]);

            });
        });
        $('<h3 class="h3 header-heading">Quality Teams</h3>')
            .css({
                'white-space': 'nowrap',
                'overflow': 'hidden',
                'text-overflow': 'ellipsis',
                'max-width': '100%'
            })
            .insertBefore('#header_action');
    </script>

    <style>
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #f8f9fa;
            border-right: 1px solid #ddd;
            padding: 15px;
        }

        .sidebar .logo {
            margin-bottom: 20px;
        }

        .sidebar nav a {
            display: block;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
        }

        .sidebar nav a.active,
        .sidebar nav a:hover {
            background: #561c24;
            color: #fff;
        }

        table th {
            font-size: 0.75;
            font-weight: bold !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
        }

        .table th {
            padding: 0.2rem !important;
        }

        .table td {
            font-size: 0.75rem;
            padding: 0.2rem !important;
        }
    </style>
@endsection
