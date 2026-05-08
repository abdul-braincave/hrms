{{-- <div class="row">
    <div class="col-lg-12 p-t-30">

        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Code*
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" name="code" id="time_code"
                    placeholder="Enter Code" value="{{ $edit->code ?? '' }}">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Time*
            </label>

            <div class="col-sm-6 col-lg-4">
                <input type="datetime-local" class="form-control form-control-sm" name="start_time" id="start_time"
                    value="{{ isset($edit->start_time) ? \Carbon\Carbon::parse($edit->start_time)->format('Y-m-d\TH:i') : '' }}">
                <small class="text-muted">Start Date & Time</small>
            </div>

            <div class="col-sm-6 col-lg-4">
                <input type="datetime-local" class="form-control form-control-sm" name="end_time" id="end_time"
                    value="{{ isset($edit->end_time) ? \Carbon\Carbon::parse($edit->end_time)->format('Y-m-d\TH:i') : '' }}">
                <small class="text-muted">End Date & Time</small>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Total Hours*
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="number" step="0.1" class="form-control form-control-sm" name="total_hours"
                    id="total_hours" placeholder="e.g. 2.5" value="{{ $edit->total_hours ?? '' }}">
            </div>
        </div>


        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Activity*
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="activity_id" id="activity_id" class="form-control form-control-sm ">
                    <option value="">{{ __('Select Activity') }}</option>
                    @foreach ($activities as $activity)
                        <option value="{{ $activity->id }}"
                            {{ isset($edit->activity_id) && $edit->activity_id == $activity->id ? 'selected' : '' }}>
                            {{ $activity->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <!-- SUB ACTIVITY -->
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Sub Activity*
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="sub_activity_id" id="sub_activity_id" class="form-control form-control-sm ">
                    <option value="">{{ __('Select sub  Activity') }}</option>

                    @foreach ($subActivities as $sub)
                        <option value="{{ $sub->id }}" data-parent="{{ $sub->activity_id }}"
                            {{ isset($edit->sub_activity_id) && $edit->sub_activity_id == $sub->id ? 'selected' : '' }}>
                            {{ $sub->name }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Location
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" name="location" id="location"
                    placeholder="Work location" value="{{ $edit->location ?? '' }}">
            </div>
        </div>



        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Description
            </label>
            <div class="col-sm-12 col-lg-9">
                <textarea class="form-control form-control-sm tinymce-textarea" name="description" id="description" rows="4">
                    {{ $edit->discription ?? '' }}
                </textarea>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Next Work
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" name="next_work" id="next_work"
                    placeholder="Next Work" value="{{ $edit->next_work ?? '' }}">
            </div>
        </div>
        <input type="hidden" name="project_id" id="project_id" value="{{ $project_id }}">
        <input type="hidden" name="time_id" id="time_id" value="{{ $edit->id ?? '' }}">

        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Status
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="status" id="status" class="form-control form-control-sm select2-basic">
                    <option value="open"
                        {{ isset($edit->status) && $edit->status == 'open' ? 'selected' : 'selected' }}>open</option>
                    <option value="close" {{ isset($edit->status) && $edit->status == 'close' ? 'selected' : '' }}>
                        close</option>
                </select>
            </div>
        </div>

    </div>
</div>
<script>
    $(document).ready(function() {

        $('#activity_id').select2({
            placeholder: "Select Activity",
            allowClear: true,
            width: '100%'
        });

        $('#sub_activity_id').select2({
            placeholder: "Select Sub Activity",
            allowClear: true,
            width: '100%'
        });

    });


    function calculateTotalHours() {
        const start = document.getElementById("start_time").value;
        const end = document.getElementById("end_time").value;

        if (start && end) {
            const startDate = new Date(start);
            const endDate = new Date(end);

            // Difference in milliseconds
            const diffMs = endDate - startDate;

            if (diffMs > 0) {
                const hours = diffMs / 1000 / 60 / 60; // ms → seconds → minutes → hours
                document.getElementById("total_hours").value = hours.toFixed(2);
            } else {
                document.getElementById("total_hours").value = "";
            }
        }
    }

    // Trigger auto calculation on field change
    $("#start_time, #end_time").on("change", function() {
        calculateTotalHours();
    });
    // When Activity changes → filter Sub Activities
    // When Activity changes → filter Sub Activities
    document.getElementById("activity_id").addEventListener("change", function() {
        let activityId = this.value;
        let subSelect = document.getElementById("sub_activity_id");
        let selectedSub = subSelect.value;

        Array.from(subSelect.options).forEach(option => {
            let parent = option.dataset.parent;

            if (!parent) {
                option.hidden = false; // placeholder always visible
                return;
            }

            // IMPORTANT FIX:
            // If this option is the currently selected sub-activity → never hide it
            if (option.value === selectedSub) {
                option.hidden = false;
                return;
            }

            option.hidden = parent != activityId;
        });
    });


    // When Sub Activity changes → auto-select Activity (and show only valid options)
    document.getElementById("sub_activity_id").addEventListener("change", function() {
        let selected = this.options[this.selectedIndex];
        let parentId = selected.dataset.parent;

        if (!parentId) return;

        let activitySelect = document.getElementById("activity_id");

        // Set parent activity
        activitySelect.value = parentId;

        // Refilter but KEEP selected sub activity visible
        activitySelect.dispatchEvent(new Event("change"));
    });
</script> --}}
<div class="row">
    <div class="col-lg-12 p-t-30">
        {{-- TIME --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Time*
            </label>

            <div class="col-sm-6 col-lg-4">
                <input type="datetime-local" class="form-control form-control-sm" name="start_time" id="start_time"
                    value="{{ isset($edit->start_time) ? \Carbon\Carbon::parse($edit->start_time)->format('Y-m-d\TH:i') : '' }}">
                <small class="text-muted">Start Date & Time</small>
            </div>

            <div class="col-sm-6 col-lg-4">
                <input type="datetime-local" class="form-control form-control-sm" name="end_time" id="end_time"
                    value="{{ isset($edit->end_time) ? \Carbon\Carbon::parse($edit->end_time)->format('Y-m-d\TH:i') : '' }}">
                <small class="text-muted">End Date & Time</small>
            </div>
        </div>
        {{-- TOTAL HOURS --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Total Hours*
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="number" step="0.1" class="form-control form-control-sm" name="total_hours"
                    id="total_hours" placeholder="e.g. 2.5" value="{{ $edit->total_hours ?? '' }}">
            </div>
        </div>
        {{-- TIME CODE --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label required">
                Job Code*
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" name="code" id="time_code"
                    placeholder="Enter Code" value="{{ $edit->code ?? '' }}">
            </div>
        </div>





        {{-- LOCATION --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Location
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" name="location" id="location"
                    placeholder="Work location" value="{{ $edit->location ?? '' }}">
            </div>
        </div>
        {{-- <hr> --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Activities Breakdown
                *
            </label>
            <div class="col-sm-12 col-lg-9">
                <table class="table table-bordered" id="activities-table">
                    <thead>
                        <tr>
                            <th>Activity</th>
                            <th>Sub-Activity</th>
                            <th>Hours</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($activityRows) && count($activityRows))
                            @foreach ($activityRows as $index => $act)
                                <tr data-index="{{ $index }}">
                                    <td>
                                        <select name="activities[{{ $index }}][activity_id]"
                                            class="form-control activity-select">
                                            <option value="">Select Activity</option>
                                            @foreach ($activities as $activityOption)
                                                <option value="{{ $activityOption->id }}"
                                                    {{ $act->activity_id == $activityOption->id ? 'selected' : '' }}>
                                                    {{ $activityOption->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="activities[{{ $index }}][sub_activity_id]"
                                            class="form-control sub-activity-select">
                                            <option value="">Select Sub Activity</option>
                                            @foreach ($subActivities as $subOption)
                                                <option value="{{ $subOption->id }}"
                                                    data-parent="{{ $subOption->activity_id }}"
                                                    {{ $act->sub_activity_id == $subOption->id ? 'selected' : '' }}>
                                                    {{ $subOption->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.1"
                                            name="activities[{{ $index }}][hours]"
                                            class="form-control hours-input" value="{{ $act->hours }}">
                                    </td>

                                    <td>
                                        <button type="button"
                                            class="btn btn-sm btn-danger remove-activity-row">Remove</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                        <input type="text" name="activities[{{ $index }}][description]"
                                            class="form-control" value="{{ $act->description }}">
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                <button type="button" class="btn btn-sm btn-primary" id="add-activity-row">Add Activity</button>
            </div>
        </div>
        {{-- DESCRIPTION --}}
        {{-- <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Description
            </label>
            <div class="col-sm-12 col-lg-9">
                <textarea class="form-control form-control-sm tinymce-textarea" name="description" id="description" rows="4">
                    {{ $edit->discription ?? '' }}
                </textarea>
            </div>
        </div> --}}



        <input type="hidden" name="project_id" id="project_id" value="{{ $project_id }}">
        <input type="hidden" name="time_id" id="time_id" value="{{ $edit->id ?? '' }}">

        {{-- STATUS --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Status
            </label>
            <div class="col-sm-12 col-lg-9">
                <select name="status" id="status" class="form-control form-control-sm select2-basic">
                    <option value="open"
                        {{ isset($edit->status) && $edit->status == 'open' ? 'selected' : 'selected' }}>open</option>
                    <option value="close" {{ isset($edit->status) && $edit->status == 'close' ? 'selected' : '' }}>
                        close</option>
                </select>
            </div>
        </div>
        {{-- NEXT WORK --}}
        <div class="form-group row">
            <label class="col-sm-12 col-lg-3 text-left control-label col-form-label">
                Next Day Plan
            </label>
            <div class="col-sm-12 col-lg-9">
                <input type="text" class="form-control form-control-sm" name="next_work" id="next_work"
                    placeholder="Next Work" value="{{ $edit->next_work ?? '' }}">
            </div>
        </div>
        {{-- MULTIPLE ACTIVITIES TABLE --}}


    </div>
</div>


{{-- <script>
    $(document).ready(function() {
        // Existing select2 initialization for any single global selects
        $('#activity_id, #sub_activity_id').select2({
            placeholder: "Select",
            allowClear: true,
            width: '100%'
        });

        // Auto calculate total hours
        function calculateTotalHours() {
            const start = document.getElementById("start_time").value;
            const end = document.getElementById("end_time").value;
            if (start && end) {
                const diff = new Date(end) - new Date(start);
                document.getElementById("total_hours").value = diff > 0 ? (diff / 1000 / 60 / 60).toFixed(2) :
                    '';
            }
        }
        $("#start_time, #end_time").on("change", calculateTotalHours);

        // -------------------------------
        // MULTIPLE ACTIVITIES LOGIC
        // -------------------------------
        let activityRowIndex = 0;

        function addActivityRow(activity = '', sub = '', hours = '', desc = '') {
            const row = `<tr data-index="${activityRowIndex}">
            <td>
                <select name="activities[${activityRowIndex}][activity_id]" class="form-control activity-select">
                    <option value="">Select Activity</option>
                    @foreach ($activities as $activityOption)
                        <option value="{{ $activityOption->id }}" ${activity == "{{ $activityOption->id }}" ? 'selected' : ''}>{{ $activityOption->name }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="activities[${activityRowIndex}][sub_activity_id]" class="form-control sub-activity-select">
                    <option value="">Select Sub Activity</option>
                    @foreach ($subActivities as $subOption)
                        <option value="{{ $subOption->id }}" data-parent="{{ $subOption->activity_id }}" ${sub == "{{ $subOption->id }}" ? 'selected' : ''}>{{ $subOption->name }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" step="0.1" name="activities[${activityRowIndex}][hours]" class="form-control hours-input" value="${hours}">
            </td>
            <td>
                <input type="text" name="activities[${activityRowIndex}][description]" class="form-control" value="${desc}">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger remove-activity-row">Remove</button>
            </td>
        </tr>`;
            $("#activities-table tbody").append(row);

            // Initialize Select2 for newly added selects
            $(`#activities-table tr[data-index="${activityRowIndex}"] .activity-select`).select2({
                placeholder: "Select Activity",
                allowClear: true,
                width: '100%'
            });
            $(`#activities-table tr[data-index="${activityRowIndex}"] .sub-activity-select`).select2({
                placeholder: "Select Sub Activity",
                allowClear: true,
                width: '100%'
            });

            // Trigger filtering for newly added row
            $(`#activities-table tr[data-index="${activityRowIndex}"] .activity-select`).trigger("change");

            // Increment index
            activityRowIndex++;
        }

        // Add new row
        $("#add-activity-row").click(function() {
            addActivityRow();
        });

        // Remove row
        $(document).on('click', '.remove-activity-row', function() {
            $(this).closest('tr').remove();
        });

        // -------------------------------
        // FILTERING LOGIC PER ROW
        // -------------------------------

        // When Activity changes → filter sub-activity options
        // When Activity changes → show only relevant sub-activities
        $(document).on("change", ".activity-select", function() {
            let row = $(this).closest("tr");
            let activityId = $(this).val();
            let subSelect = row.find(".sub-activity-select");
            let selectedSub = subSelect.val();

            // Store all sub-options once (for rebuild)
            if (!subSelect.data('all-options')) {
                subSelect.data('all-options', subSelect.find('option').clone());
            }

            let allOptions = subSelect.data('all-options');

            // Clear current options
            subSelect.empty();

            // Add placeholder
            subSelect.append('<option value="">Select Sub Activity</option>');

            // Add only options that match the selected activity
            allOptions.each(function() {
                let parent = $(this).data('parent');
                if (!parent) return; // placeholder
                if (parent == activityId || $(this).val() === selectedSub) {
                    subSelect.append($(this));
                }
            });

            // Restore previous selection if valid
            if (selectedSub && subSelect.find(`option[value="${selectedSub}"]`).length) {
                subSelect.val(selectedSub);
            } else {
                subSelect.val('');
            }

            // Refresh select2
            subSelect.select2();
        });

        // When Sub Activity changes → auto-select Activity and filter
        $(document).on("change", ".sub-activity-select", function() {
            let row = $(this).closest("tr");
            let selectedOption = $(this).find(":selected");
            let parentId = selectedOption.data("parent");

            if (!parentId) return;

            let activitySelect = row.find(".activity-select");
            activitySelect.val(parentId).trigger("change");
        });

        // -------------------------------
        // Validate total hours do not exceed timesheet hours
        // -------------------------------
        $(document).on('input', '.hours-input', function() {
            let totalHours = parseFloat($("#total_hours").val()) || 0;
            let sum = 0;
            $(".hours-input").each(function() {
                sum += parseFloat($(this).val()) || 0;
            });
            if (sum > totalHours) {
                alert("Total activity hours exceed timesheet hours!");
                $(this).val('');
            }
        });

    });
</script> --}}
<script>
    $(document).ready(function() {

        // Initialize Select2 for any single selects (if present)
        $('#activity_id, #sub_activity_id').select2({
            placeholder: "Select",
            allowClear: true,
            width: '100%'
        });

        // -------------------------------
        // AUTO CALCULATE TOTAL HOURS
        // -------------------------------
        function calculateTotalHours() {
            const start = document.getElementById("start_time").value;
            const end = document.getElementById("end_time").value;
            if (start && end) {
                const diff = new Date(end) - new Date(start);
                document.getElementById("total_hours").value = diff > 0 ? (diff / 1000 / 60 / 60).toFixed(2) :
                    '';
            }
        }
        $("#start_time, #end_time").on("change", calculateTotalHours);

        // -------------------------------
        // MULTIPLE ACTIVITIES LOGIC
        // -------------------------------

        // Start index from existing rows (fix for edit)
        let activityRowIndex = $("#activities-table tbody tr").length;

        function addActivityRow(activity = '', sub = '', hours = '', desc = '') {
            const row = `<tr data-index="${activityRowIndex}">
            <td>
                <select name="activities[${activityRowIndex}][activity_id]" class="form-control activity-select">
                    <option value="">Select Activity</option>
                    @foreach ($activities as $activityOption)
                        <option value="{{ $activityOption->id }}" ${activity == "{{ $activityOption->id }}" ? 'selected' : ''}>
                            {{ $activityOption->name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="activities[${activityRowIndex}][sub_activity_id]" class="form-control sub-activity-select">
                    <option value="">Select Sub Activity</option>
                    @foreach ($subActivities as $subOption)
                        <option value="{{ $subOption->id }}" data-parent="{{ $subOption->activity_id }}" ${sub == "{{ $subOption->id }}" ? 'selected' : ''}>
                            {{ $subOption->name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" step="0.1" name="activities[${activityRowIndex}][hours]" class="form-control hours-input" value="${hours}">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger remove-activity-row">Remove</button>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <input type="text" name="activities[${activityRowIndex}][description]" class="form-control" placeholder="Description" value="${desc}">
            </td>
        </tr>`;

            $("#activities-table tbody").append(row);

            // Initialize Select2 for newly added selects
            $(`#activities-table tr[data-index="${activityRowIndex}"] .activity-select`).select2({
                placeholder: "Select Activity",
                allowClear: true,
                width: '100%'
            });
            $(`#activities-table tr[data-index="${activityRowIndex}"] .sub-activity-select`).select2({
                placeholder: "Select Sub Activity",
                allowClear: true,
                width: '100%'
            });

            // Trigger filtering for sub-activity
            $(`#activities-table tr[data-index="${activityRowIndex}"] .activity-select`).trigger("change");

            // Increment index for next row
            activityRowIndex++;
        }

        // Add new row button
        $("#add-activity-row").click(function() {
            addActivityRow();
        });

        // Remove row
        $(document).on('click', '.remove-activity-row', function() {
            $(this).closest('tr').remove();
        });

        // -------------------------------
        // SUB-ACTIVITY FILTER LOGIC
        // -------------------------------

        $(document).on("change", ".activity-select", function() {
            let row = $(this).closest("tr");
            let activityId = $(this).val();
            let subSelect = row.find(".sub-activity-select");
            let selectedSub = subSelect.val();

            // Store all sub-options once
            if (!subSelect.data('all-options')) {
                subSelect.data('all-options', subSelect.find('option').clone());
            }

            let allOptions = subSelect.data('all-options');
            subSelect.empty();
            subSelect.append('<option value="">Select Sub Activity</option>');

            allOptions.each(function() {
                let parent = $(this).data('parent');
                if (!parent) return;
                if (parent == activityId || $(this).val() === selectedSub) {
                    subSelect.append($(this));
                }
            });

            // Restore previous selection if valid
            if (selectedSub && subSelect.find(`option[value="${selectedSub}"]`).length) {
                subSelect.val(selectedSub);
            } else {
                subSelect.val('');
            }

            subSelect.select2();
        });

        // Auto-select Activity when Sub Activity changes
        $(document).on("change", ".sub-activity-select", function() {
            let row = $(this).closest("tr");
            let selectedOption = $(this).find(":selected");
            let parentId = selectedOption.data("parent");
            if (!parentId) return;

            let activitySelect = row.find(".activity-select");
            activitySelect.val(parentId).trigger("change");
        });

        // -------------------------------
        // VALIDATE TOTAL HOURS
        // -------------------------------
        $(document).on('input', '.hours-input', function() {
            let totalHours = parseFloat($("#total_hours").val()) || 0;
            let sum = 0;
            $(".hours-input").each(function() {
                sum += parseFloat($(this).val()) || 0;
            });
            if (sum > totalHours) {
                alert("Total activity hours exceed timesheet hours!");
                $(this).val('');
            }
        });

    });
</script>
