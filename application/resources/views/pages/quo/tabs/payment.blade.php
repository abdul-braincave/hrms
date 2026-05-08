{{-- <div class="card">
    <div class="card-body">

        <!-- ADD BUTTON -->
        <div class="mb-3 text-right">
            <button class="btn btn-primary btn-sm" id="openAddScheduleModal">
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
                                data-date="{{ $row->payment_date }}" data-qamount="{{ $quotation->quotation_amount }}"
                                data-totalper="{{ $paymentSchedules->sum('amount_percentage') }}"
                                data-quotationid="{{ $row->quotation_id }}">

                                <td>{{ $row->sr_no }}</td>
                                <td>{{ number_format($row->amount_percentage, 2) }}</td>
                                <td>₹ {{ number_format($row->amount, 2) }}</td>

                                <td>
                                    {{ $row->payment_date ? \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-info btn-sm openEditModal">
                                        <i class="sl-icon-note"></i>
                                    </button>

                                    <button class="btn btn-danger btn-sm openDeleteModal">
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



<!-- Payment Schedule Modal -->
<div class="modal fade" id="paymentScheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title " id="psModalTitle" style="color: aliceblue">Edit Payment Schedule</h5>
                <!-- FIXED CLOSE BUTTON -->
                <button type="button" class="close closePsModal">×</button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="ps_id">

                <div class="form-group">
                    <label>Percentage (%)</label>
                    <input type="number" class="form-control" id="ps_percentage">
                </div>

                <div class="form-group">
                    <label>Amount</label>
                    <input type="text" class="form-control" id="ps_amount" readonly>
                </div>

                <div class="form-group">
                    <label>Payment Date</label>
                    <input type="text" class="form-control pickadate" id="ps_date">
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-danger d-none" id="ps_delete_btn">Delete</button>
                <button class="btn btn-success" id="ps_save_btn">Save</button>
            </div>

        </div>
    </div>
</div>



<script>
    /* ===================================================
   UNIVERSAL MODAL CLOSE
======================================================*/
    function closePsModal() {
        try {
            $("#paymentScheduleModal").modal("hide");
        } catch (e) {}
        if (typeof nxModalClose === "function") nxModalClose();
        $("#paymentScheduleModal").hide();
        $(".modal-backdrop").remove();
        $("body").removeClass("modal-open");
    }

    $(".closePsModal").on("click", closePsModal);


    function convertToDBDate(dateStr) {
        if (!dateStr) return null;

        let parts = dateStr.split('-'); // dd-mm-yyyy
        return parts[2] + "-" + parts[1] + "-" + parts[0]; // yyyy-mm-dd
    }

    /* ===================================================
       CALCULATE AMOUNT
    ======================================================*/

    function calculateAmount(percentage) {
        let quotationAmount = {{ $quotation->quotation_amount ?? 0 }};
        return (quotationAmount * (percentage / 100)).toFixed(2);
    }



    /* ===================================================
       OPEN ADD MODAL
    ======================================================*/
    $("#openAddScheduleModal").on("click", function() {

        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};

        if (totalUsed >= 100) {
            alert("Cannot add more. Total percentage already reached 100%.");
            return;
        }

        $("#psModalTitle").text("Add Payment Schedule");
        $("#ps_id").val("");
        $("#ps_percentage").val("");
        $("#ps_amount").val("");
        $("#ps_date").val("");

        $("#ps_delete_btn").addClass("d-none");

        $("#paymentScheduleModal").modal("show");
    });



    /* ===================================================
       OPEN EDIT MODAL
    ======================================================*/
    $(".openEditModal").on("click", function() {

        let row = $(this).closest("tr");

        $("#psModalTitle").text("Edit Payment Schedule");

        $("#ps_id").val(row.data("id"));
        $("#ps_percentage").val(row.data("per"));
        $("#ps_amount").val(row.data("amt"));
        $("#ps_date").val(row.data("date"));

        $("#ps_delete_btn").removeClass("d-none");

        $("#paymentScheduleModal").modal("show");
    });



    /* ===================================================
       OPEN DELETE MODAL
    ======================================================*/
    $(".openDeleteModal").on("click", function() {

        let row = $(this).closest("tr");

        $("#psModalTitle").text("Delete Payment Schedule?");
        $("#ps_id").val(row.data("id"));
        $("#ps_percentage").val(row.data("per"));
        $("#ps_amount").val(row.data("amt"));
        $("#ps_date").val(row.data("date"));

        $("#ps_delete_btn").removeClass("d-none");

        $("#paymentScheduleModal").modal("show");
    });



    /* ===================================================
       SAVE ACTION: ADD or UPDATE
    ======================================================*/
    $("#ps_save_btn").on("click", function() {

        let id = $("#ps_id").val();
        let percentage = parseFloat($("#ps_percentage").val()) || 0;
        let date = $("#ps_date").val();
        let amount = calculateAmount(percentage);

        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};

        // Subtract old percentage when updating
        if (id !== "") {
            let oldPercent = parseFloat($("tr[data-id='" + id + "']").data("per"));
            totalUsed -= oldPercent;
        }

        // Check limit
        if ((totalUsed + percentage) > 100) {
            alert("Total percentage cannot exceed 100%. Reduce values before adding.");
            return;
        }

        // ADD
        if (id === "") {

            $.ajax({
                url: "{{ route('quotation.payment-schedule.store') }}",
                type: "POST",
                data: {
                    quotation_id: "{{ $row->quotation_id }}",
                    percentage: percentage,
                    amount: amount,
                    date: date,
                    _token: "{{ csrf_token() }}"
                },

                success: function(res) {
                    if (res.status === "error") return alert(res.message);
                    alert("Payment Schedule Added.");
                    closePsModal();
                    location.reload();
                }
            });

        } else {

            // UPDATE
            $.ajax({
                url: "{{ route('quotation.payment-schedule.update') }}",
                type: "POST",
                data: {
                    id: id,
                    percentage: percentage,
                    amount: amount,
                    date: date,
                    _token: "{{ csrf_token() }}"
                },

                success: function(res) {
                    if (res.status === "error") return alert(res.message);
                    alert("Payment Schedule Updated.");
                    closePsModal();
                    location.reload();
                }
            });
        }
    });



    /* ===================================================
       DELETE ACTION
    ======================================================*/
    $("#ps_delete_btn").on("click", function() {

        let id = $("#ps_id").val();

        if (!confirm("Are you sure you want to delete this schedule?")) return;

        $.ajax({
            url: "{{ route('quotation.payment-schedule.delete') }}",
            type: "POST",
            data: {
                id: id,
                _token: "{{ csrf_token() }}"
            },
            success: function(res) {
                if (res.status === "error") return alert(res.message);
                alert("Deleted Successfully!");
                closePsModal();
                location.reload();
            }
        });
    });
    $('.edit-add-modal-button').addClass('d-none');
</script> --}}
<div class="card">
    <div class="card-body">
        @can('permission', '105.5.4.5')
            <!-- ADD BUTTON -->
            <div class="mb-3 text-right">
                <button class="btn btn-primary btn-sm" id="openAddScheduleModal">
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
                            <th class="d-none">Payment Date</th>
                            <th>Description</th>
                            <th>Milestone</th>
                            <th style="width:90px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($paymentSchedules as $row)
                            <tr data-id="{{ $row->id }}" data-sr="{{ $row->sr_no }}"
                                data-per="{{ $row->amount_percentage }}" data-amt="{{ $row->amount }}"
                                data-date="{{ $row->payment_date }}" data-desc="{{ $row->description ?? '' }}"
                                data-mile="{{ $row->milestone ?? '' }}"
                                data-qamount="{{ $quotation->quotation_amount }}"
                                data-totalper="{{ $paymentSchedules->sum('amount_percentage') }}"
                                data-quotationid="{{ $row->quotation_id }}">

                                <td>{{ $row->sr_no }}</td>
                                <td>{{ number_format($row->amount_percentage, 2) }}</td>
                                <td>₹ {{ number_format($row->amount, 2) }}</td>

                                <td class="d-none">
                                    {{ $row->payment_date ? \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y') : '-' }}
                                </td>

                                <td>{{ $row->description ?? '-' }}</td>
                                <td>{{ $row->milestone ?? '-' }}</td>

                                <td class="text-center">
                                    @can('permission', '3003')
                                        <button class="btn btn-info btn-sm openEditModal">
                                            <i class="sl-icon-note"></i>
                                        </button>
                                    @endcan
                                    @can('permission', '3004')
                                        <button class="btn btn-danger btn-sm openDeleteModal">
                                            <i class="sl-icon-trash"></i>
                                        </button>
                                    @endcan
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-right">Total</th>
                            <th colspan="5">₹ {{ number_format($paymentSchedules->sum('amount'), 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                No payment schedule found for this quotation.
            </div>
        @endif
    </div>
</div>

<!-- Payment Schedule Modal -->
<div class="modal fade" id="paymentScheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="psModalTitle">Payment Schedule</h5>
                <button type="button" class="close closePsModal">×</button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="ps_id">

                <div class="form-group">
                    <label>Percentage (%)</label>
                    <input type="number" class="form-control" id="ps_percentage" min="0" max="100">
                </div>

                <div class="form-group">
                    <label>Amount</label>
                    <input type="text" class="form-control" id="ps_amount" readonly>
                </div>

                <div class="form-group d-none">
                    <label>Payment Date</label>
                    <input type="text" class="form-control pickadate" id="ps_date">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <input type="text" class="form-control" id="ps_description">
                </div>

                <div class="form-group">
                    <label>Milestone</label>
                    <input type="text" class="form-control" id="ps_milestone">
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-danger d-none" id="ps_delete_btn">Delete</button>
                <button class="btn btn-success" id="ps_save_btn">Save</button>
            </div>

        </div>
    </div>
</div>

<script>
    /* ===================================================
       UNIVERSAL MODAL CLOSE
    ====================================================== */
    function closePsModal() {
        $("#paymentScheduleModal").modal("hide");
        $(".modal-backdrop").remove();
        $("body").removeClass("modal-open");
    }
    $(".closePsModal").on("click", closePsModal);

    function calculateAmount(percentage) {
        let quotationAmount = {{ $quotation->quotation_amount ?? 0 }};
        return (quotationAmount * (percentage / 100)).toFixed(2);
    }

    /* ===================================================
       OPEN ADD MODAL
    ====================================================== */
    $("#openAddScheduleModal").on("click", function() {
        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};
        if (totalUsed >= 100) {
            alert("Cannot add more. Total percentage already reached 100%.");
            return;
        }

        $("#psModalTitle").text("Add Payment Schedule");
        $("#ps_id").val("");
        $("#ps_percentage").val("");
        $("#ps_amount").val("");
        $("#ps_date").val("");
        $("#ps_description").val("");
        $("#ps_milestone").val("");
        $("#ps_delete_btn").addClass("d-none");
        $("#paymentScheduleModal").modal("show");
    });

    /* ===================================================
       OPEN EDIT MODAL
    ====================================================== */
    $(".openEditModal").on("click", function() {
        let row = $(this).closest("tr");

        $("#psModalTitle").text("Edit Payment Schedule");
        $("#ps_id").val(row.data("id"));
        $("#ps_percentage").val(row.data("per"));
        $("#ps_amount").val(row.data("amt"));
        $("#ps_date").val(row.data("date"));
        $("#ps_description").val(row.data("desc"));
        $("#ps_milestone").val(row.data("mile"));
        $("#ps_delete_btn").removeClass("d-none");

        $("#paymentScheduleModal").modal("show");
    });

    /* ===================================================
       DELETE ACTION
    ====================================================== */
    $(".openDeleteModal, #ps_delete_btn").on("click", function() {
        let id = $("#ps_id").val() || $(this).closest("tr").data("id");
        if (!confirm("Are you sure you want to delete this schedule?")) return;

        $.post("{{ route('quotation.payment-schedule.delete') }}", {
            id: id,
            _token: "{{ csrf_token() }}"
        }, function(res) {
            if (res.status === "error") return alert(res.message);
            alert("Deleted Successfully!");
            closePsModal();
            location.reload();
        });
    });

    /* ===================================================
       SAVE ACTION: ADD or UPDATE
    ====================================================== */
    $("#ps_save_btn").on("click", function() {
        let id = $("#ps_id").val();
        let percentage = parseFloat($("#ps_percentage").val()) || 0;
        let date = $("#ps_date").val();
        let amount = calculateAmount(percentage);
        let description = $("#ps_description").val();
        let milestone = $("#ps_milestone").val();

        let totalUsed = {{ $paymentSchedules->sum('amount_percentage') }};
        if (id !== "") {
            let oldPercent = parseFloat($("tr[data-id='" + id + "']").data("per"));
            totalUsed -= oldPercent;
        }

        if ((totalUsed + percentage) > 100) {
            alert("Total percentage cannot exceed 100%. Reduce values before adding.");
            return;
        }

        let url = (id === "") ?
            "{{ route('quotation.payment-schedule.store') }}" :
            "{{ route('quotation.payment-schedule.update') }}";

        $.post(url, {
            id: id,
            quotation_id: "{{ $quotation->quotation_id }}",
            percentage: percentage,
            amount: amount,
            date: date,
            description: description,
            milestone: milestone,
            _token: "{{ csrf_token() }}"
        }, function(res) {
            if (res.status === "error") return alert(res.message);
            alert(id === "" ? "Payment Schedule Added." : "Payment Schedule Updated.");
            closePsModal();
            location.reload();
        });
    });

    /* ===================================================
       AUTO-CALCULATE AMOUNT
    ====================================================== */
    $("#ps_percentage").on("input", function() {
        let pct = parseFloat($(this).val()) || 0;
        if (pct > 100) pct = 100;
        if (pct < 0) pct = 0;
        $(this).val(pct);
        $("#ps_amount").val(calculateAmount(pct));
    });
</script>
