{{-- <div class="p-3">
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Code:</label>
        <div class="col-sm-8">{{ $sheet->code }}</div>
    </div>
    @if ($sheet->project_id !== null)
        <div class="form-group row">
            <label class="col-sm-4 font-weight-bold">Project ID:</label>
            <div class="col-sm-8">{{ $sheet->project_id }}</div>
        </div>
    @endif
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Activity:</label>
        <div class="col-sm-8">{{ $sheet->activity_name }}</div>
    </div>

    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Sub Activity:</label>
        <div class="col-sm-8">{{ $sheet->sub_activity_name }}</div>
    </div>

    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Start Time:</label>
        <div class="col-sm-8">{{ \Carbon\Carbon::parse($sheet->start_time)->format('d M Y, H:i') }}</div>
    </div>

    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">End Time:</label>
        <div class="col-sm-8">{{ \Carbon\Carbon::parse($sheet->end_time)->format('d M Y, H:i') }}</div>
    </div>

    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Total Hours:</label>
        <div class="col-sm-8">{{ $sheet->total_hours }}</div>
    </div>

    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Status:</label>
        <div class="col-sm-8">{{ $sheet->status }}</div>
    </div>
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Next work:</label>
        <div class="col-sm-8">{{ $sheet->next_work }}</div>
    </div>
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Description:</label>
        <div class="col-sm-8">{!! $sheet->discription !!}</div>
    </div>
</div> --}}
<div class="p-3">
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Code:</label>
        <div class="col-sm-8">{{ $sheet->code }}</div>
    </div>
    @if ($sheet->project_id !== null)
        <div class="form-group row">
            <label class="col-sm-4 font-weight-bold">Project ID:</label>
            <div class="col-sm-8">{{ $sheet->project_id }}</div>
        </div>
    @endif
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Start Time:</label>
        <div class="col-sm-8">{{ \Carbon\Carbon::parse($sheet->start_time)->format('d M Y, H:i') }}</div>
    </div>
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">End Time:</label>
        <div class="col-sm-8">{{ \Carbon\Carbon::parse($sheet->end_time)->format('d M Y, H:i') }}</div>
    </div>
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Total Hours:</label>
        <div class="col-sm-8">{{ $sheet->total_hours }}</div>
    </div>
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Status:</label>
        <div class="col-sm-8">{{ $sheet->status }}</div>
    </div>
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Next work:</label>
        <div class="col-sm-8">{{ $sheet->next_work }}</div>
    </div>
    <div class="form-group row">
        <label class="col-sm-4 font-weight-bold">Description:</label>
        <div class="col-sm-8">{!! $sheet->discription !!}</div>
    </div>

    {{-- Activities Table --}}
    <div class="form-group row mt-3">
        <label class="col-sm-12 font-weight-bold">Activities Breakdown:</label>
        <div class="col-sm-12">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Sub-Activity</th>
                        <th>Hours</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $act)
                        <tr>
                            <td>{{ $act->activity_name }}</td>
                            <td>{{ $act->sub_activity_name }}</td>
                            <td>{{ $act->hours }}</td>
                            <td>{{ $act->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No activities added.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
