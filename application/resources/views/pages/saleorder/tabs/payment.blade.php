{{-- <div class="card">
    <div class="card-body">

        @if ($paymentSchedules->count())

            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Percentage (%)</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp

                        @foreach ($paymentSchedules as $row)
                            @php $total += $row->amount; @endphp
                            <tr>
                                <td>{{ $row->sr_no }}</td>
                                <td>{{ number_format($row->amount_percentage, 2) }}</td>
                                <td>₹ {{ number_format($row->amount, 2) }}</td>
                                <td>
                                    {{ $row->payment_date
                                        ? \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y')
                                        : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-right">Total</th>
                            <th colspan="2">₹ {{ number_format($total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        @else
            <div class="alert alert-info mb-0">
                No payment schedule found for this sale order.
            </div>
        @endif

    </div>
</div> --}}
{{-- <div class="card">
    <div class="card-body">

        <!-- ADD BUTTON -->
        <div class="mb-3 text-right">
            <button class="btn btn-primary btn-sm" id="openAddScheduleModalSale">
                + Add Payment Schedule
            </button>
        </div>

        @if ($paymentSchedules->count())
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Percentage (%)</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                            <th style="width:90px">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($paymentSchedules as $row)
                            <tr data-id="{{ $row->id }}" data-sr="{{ $row->sr_no }}"
                                data-per="{{ $row->amount_percentage }}" data-amt="{{ $row->amount }}"
                                data-date="{{ $row->payment_date }}" data-saleid="{{ $row->saleorder_id }}">

                                <td>{{ $row->sr_no }}</td>
                                <td>{{ number_format($row->amount_percentage, 2) }}</td>
                                <td>₹ {{ number_format($row->amount, 2) }}</td>
                                <td>
                                    {{ $row->payment_date ? \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-info btn-sm openEditSalePS">
                                        <i class="sl-icon-note"></i>
                                    </button>

                                    <button class="btn btn-danger btn-sm openDeleteSalePS">
                                        <i class="sl-icon-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-right">Total</th>
                            <th colspan="2">₹ {{ number_format($paymentSchedules->sum('amount'), 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                No payment schedule found for this sale order.
            </div>
        @endif

    </div>
</div>


<!-- SALE ORDER PAYMENT MODAL -->
<div class="modal fade" id="salePaymentScheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="salePSModalTitle">Payment Schedule</h5>
                <button type="button" class="close closeSalePsModal">×</button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="sale_ps_id">

                <div class="form-group">
                    <label>Percentage (%)</label>
                    <input type="number" class="form-control" id="sale_ps_percentage">
                </div>

                <div class="form-group">
                    <label>Amount</label>
                    <input type="text" class="form-control" id="sale_ps_amount" readonly>
                </div>

                <div class="form-group">
                    <label>Payment Date</label>
                    <input type="text" class="form-control pickadate" id="sale_ps_date">
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-danger d-none" id="sale_ps_delete_btn">Delete</button>
                <button class="btn btn-success" id="sale_ps_save_btn">Save</button>
            </div>

        </div>
    </div>
</div>


<script>
    /* --------------------------------------------------
    CLOSE MODAL
    -------------------------------------------------- */
    function closeSalePsModal() {
        $("#salePaymentScheduleModal").modal("hide");
        $(".modal-backdrop").remove();
        $("body").removeClass("modal-open");
    }
    $(".closeSalePsModal").on("click", closeSalePsModal);


    /* --------------------------------------------------
    CALCULATE AMOUNT
    -------------------------------------------------- */
    function calculateSaleAmount(percentage) {
        let saleAmount = {{ $saleorder->saleorder_amount ?? 0 }};
        return (saleAmount * (percentage / 100)).toFixed(2);
    }


    /* --------------------------------------------------
    OPEN ADD
    -------------------------------------------------- */
    $("#openAddScheduleModalSale").on("click", function() {

        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};

        if (totalUsed >= 100) {
            alert("Cannot add more. Total percentage reached 100%.");
            return;
        }

        $("#salePSModalTitle").text("Add Payment Schedule");
        $("#sale_ps_id").val("");
        $("#sale_ps_percentage").val("");
        $("#sale_ps_amount").val("");
        $("#sale_ps_date").val("");

        $("#sale_ps_delete_btn").addClass("d-none");

        $("#salePaymentScheduleModal").modal("show");
    });

    $("#sale_ps_percentage").on("input", function() {
        let percentage = parseFloat($(this).val()) || 0;
        $("#sale_ps_amount").val(calculateSaleAmount(percentage));
    });

    /* --------------------------------------------------
    OPEN EDIT
    -------------------------------------------------- */
    $(".openEditSalePS").on("click", function() {
        let row = $(this).closest("tr");

        $("#salePSModalTitle").text("Edit Payment Schedule");

        $("#sale_ps_id").val(row.data("id"));
        $("#sale_ps_percentage").val(row.data("per"));
        $("#sale_ps_amount").val(row.data("amt"));
        $("#sale_ps_date").val(row.data("date"));

        $("#sale_ps_delete_btn").removeClass("d-none");

        $("#salePaymentScheduleModal").modal("show");
    });


    /* --------------------------------------------------
    SAVE ADD/UPDATE
    -------------------------------------------------- */
    $("#sale_ps_save_btn").on("click", function() {

        let id = $("#sale_ps_id").val();
        let percentage = parseFloat($("#sale_ps_percentage").val()) || 0;
        let date = $("#sale_ps_date").val();

        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};

        if (id !== "") {
            let oldPercent = parseFloat($("tr[data-id='" + id + "']").data("per"));
            totalUsed -= oldPercent;
        }

        if ((totalUsed + percentage) > 100) {
            alert("Total percentage cannot exceed 100%");
            return;
        }

        let url = (id === "") ?
            "{{ route('sales.payment-schedule.store') }}" :
            "{{ route('sales.payment-schedule.update') }}";

        $.post(url, {
                id: id,
                saleorder_id: "{{ $saleorder->saleorder_id }}",
                percentage: percentage,
                date: date,
                _token: "{{ csrf_token() }}"
            },
            function(res) {
                if (res.status === "error") {
                    alert(res.message);
                    return;
                }

                alert("Saved Successfully!");
                closeSalePsModal();
                location.reload();
            });
    });


    /* --------------------------------------------------
    DELETE
    -------------------------------------------------- */
    $("#sale_ps_delete_btn").on("click", function() {

        let id = $("#sale_ps_id").val();

        if (!confirm("Are you sure?")) return;

        $.post("{{ route('sales.payment-schedule.delete') }}", {
                id: id,
                _token: "{{ csrf_token() }}"
            },
            function(res) {
                alert("Deleted Successfully!");
                closeSalePsModal();
                location.reload();
            });
    });
</script> --}}
<div class="card">
    <div class="card-body">
        @can('permission', '3007')
            <!-- ADD BUTTON -->
            <div class="mb-3 text-right">
                <button class="btn btn-primary btn-sm" id="openAddScheduleModalSale">
                    + Add Payment Schedule
                </button>
            </div>
        @endcan
        @if ($paymentSchedules->count())
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Percentage (%)</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Milestone</th>
                            <th class="d-none">Payment Date</th>
                            <th style="width:90px">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($paymentSchedules as $row)
                            <tr data-id="{{ $row->id }}" data-sr="{{ $row->sr_no }}"
                                data-per="{{ $row->amount_percentage }}" data-amt="{{ $row->amount }}"
                                data-date="{{ $row->payment_date }}" data-desc="{{ $row->description }}"
                                data-mile="{{ $row->milestone }}" data-saleid="{{ $row->saleorder_id }}">

                                <td>{{ $row->sr_no }}</td>
                                <td>{{ number_format($row->amount_percentage, 2) }}</td>
                                <td>₹ {{ number_format($row->amount, 2) }}</td>
                                <td>{{ $row->description ?? '-' }}</td>
                                <td>{{ $row->milestone ?? '-' }}</td>

                                <td class="d-none">
                                    {{ $row->payment_date ? \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="text-center">
                                    @can('permission', '3008')
                                        <button class="btn btn-info btn-sm openEditSalePS">
                                            <i class="sl-icon-note"></i>
                                        </button>
                                    @endcan
                                    @can('permission', '3009')
                                        <button class="btn btn-danger btn-sm openDeleteSalePS">
                                            <i class="sl-icon-trash"></i>
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total</th>
                            <th colspan="3">₹ {{ number_format($paymentSchedules->sum('amount'), 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                No payment schedule found for this sale order.
            </div>
        @endif

    </div>
</div>


<!-- SALE ORDER PAYMENT MODAL -->
<div class="modal fade" id="salePaymentScheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="salePSModalTitle">Payment Schedule</h5>
                <button type="button" class="close closeSalePsModal">×</button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="sale_ps_id">

                <div class="form-group">
                    <label>Percentage (%)</label>
                    <input type="number" class="form-control" id="sale_ps_percentage" min="0" max="100">
                </div>

                <div class="form-group">
                    <label>Amount</label>
                    <input type="text" class="form-control" id="sale_ps_amount" readonly>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <input type="text" class="form-control" id="sale_ps_description">
                </div>

                <div class="form-group">
                    <label>Milestone</label>
                    <input type="text" class="form-control" id="sale_ps_milestone">
                </div>

                <!-- DATE KEPT BUT HIDDEN -->
                <div class="form-group d-none">
                    <label>Payment Date</label>
                    <input type="text" class="form-control pickadate" id="sale_ps_date">
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-danger d-none" id="sale_ps_delete_btn">Delete</button>
                <button class="btn btn-success" id="sale_ps_save_btn">Save</button>
            </div>

        </div>
    </div>
</div>


<script>
    /* --------------------------------------------------
   CLOSE MODAL
-------------------------------------------------- */
    function closeSalePsModal() {
        $("#salePaymentScheduleModal").modal("hide");
        $(".modal-backdrop").remove();
        $("body").removeClass("modal-open");
    }
    $(".closeSalePsModal").on("click", closeSalePsModal);


    /* --------------------------------------------------
       CALCULATE AMOUNT
    -------------------------------------------------- */
    function calculateSaleAmount(percentage) {
        let saleAmount = {{ $saleorder->saleorder_amount ?? 0 }};
        return (saleAmount * (percentage / 100)).toFixed(2);
    }

    $("#sale_ps_percentage").on("input", function() {
        let percentage = parseFloat($(this).val()) || 0;
        $("#sale_ps_amount").val(calculateSaleAmount(percentage));
    });



    /* --------------------------------------------------
       OPEN ADD
    -------------------------------------------------- */
    $("#openAddScheduleModalSale").on("click", function() {

        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};

        if (totalUsed >= 100) {
            alert("Cannot add more. Total percentage reached 100%.");
            return;
        }

        $("#salePSModalTitle").text("Add Payment Schedule");
        $("#sale_ps_id").val("");
        $("#sale_ps_percentage").val("");
        $("#sale_ps_amount").val("");
        $("#sale_ps_date").val("");
        $("#sale_ps_description").val("");
        $("#sale_ps_milestone").val("");

        $("#sale_ps_delete_btn").addClass("d-none");

        $("#salePaymentScheduleModal").modal("show");
    });


    /* --------------------------------------------------
       OPEN EDIT
    -------------------------------------------------- */
    $(".openEditSalePS").on("click", function() {

        let row = $(this).closest("tr");

        $("#salePSModalTitle").text("Edit Payment Schedule");

        $("#sale_ps_id").val(row.data("id"));
        $("#sale_ps_percentage").val(row.data("per"));
        $("#sale_ps_amount").val(row.data("amt"));
        $("#sale_ps_date").val(row.data("date"));
        $("#sale_ps_description").val(row.data("desc"));
        $("#sale_ps_milestone").val(row.data("mile"));

        $("#sale_ps_delete_btn").removeClass("d-none");

        $("#salePaymentScheduleModal").modal("show");
    });


    /* --------------------------------------------------
       SAVE ADD/UPDATE
    -------------------------------------------------- */
    $("#sale_ps_save_btn").on("click", function() {

        let id = $("#sale_ps_id").val();
        let percentage = parseFloat($("#sale_ps_percentage").val()) || 0;
        let date = $("#sale_ps_date").val();
        let description = $("#sale_ps_description").val();
        let milestone = $("#sale_ps_milestone").val();

        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};

        if (id !== "") {
            let oldPercent = parseFloat($("tr[data-id='" + id + "']").data("per"));
            totalUsed -= oldPercent;
        }

        if ((totalUsed + percentage) > 100) {
            alert("Total percentage cannot exceed 100%");
            return;
        }

        let url = (id === "") ?
            "{{ route('sales.payment-schedule.store') }}" :
            "{{ route('sales.payment-schedule.update') }}";

        $.post(url, {
                id: id,
                saleorder_id: "{{ $saleorder->saleorder_id }}",
                percentage: percentage,
                date: date,
                description: description,
                milestone: milestone,
                _token: "{{ csrf_token() }}"
            },
            function(res) {
                if (res.status === "error") {
                    alert(res.message);
                    return;
                }

                alert("Saved Successfully!");
                closeSalePsModal();
                location.reload();
            });
    });


    /* --------------------------------------------------
       DELETE
    -------------------------------------------------- */
    $("#sale_ps_delete_btn").on("click", function() {

        let id = $("#sale_ps_id").val();

        if (!confirm("Are you sure?")) return;

        $.post("{{ route('sales.payment-schedule.delete') }}", {
                id: id,
                _token: "{{ csrf_token() }}"
            },
            function(res) {
                alert("Deleted Successfully!");
                closeSalePsModal();
                location.reload();
            });
    });
    $(document).on("click", ".openDeleteSalePS", function() {

        let row = $(this).closest("tr");
        let id = row.data("id");

        if (!confirm("Are you sure you want to delete this record?")) return;

        $.post("{{ route('sales.payment-schedule.delete') }}", {
                id: id,
                _token: "{{ csrf_token() }}"
            },
            function(res) {
                if (res.status === "error") {
                    alert(res.message);
                    return;
                }

                alert("Deleted Successfully!");
                location.reload();
            });
    });
    $("#sale_ps_percentage").on("input", function() {
        let percentage = parseFloat($(this).val()) || 0;

        // clamp to 0–100
        if (percentage > 100) percentage = 100;
        if (percentage < 0) percentage = 0;

        $(this).val(percentage);

        $("#sale_ps_amount").val(calculateSaleAmount(percentage));
    });
</script>
