<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">

                <div class="table-responsive list-table-wrapper">
                    <table class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10">

                        <thead>
                            <tr>
                                {{-- <th></th> --}}
                                {{-- <th>PO No</th> --}}
                                <th>Project</th>
                                <th>Client</th>
                                <th>Start</th>
                                <th>End</th>
                                {{-- <th>Tags</th> --}}
                                <th>Progress</th>
                                <th>Status</th>
                                <th>SN</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($projects as $project)
                                {{-- @php
                                    $p = DB::table('purchase_order')
                                        ->where('project_id', $project->project_id)
                                        ->first();
                                @endphp --}}

                                <tr id="project_{{ $project->project_id }}">
                                    <!-- checkbox -->
                                    {{-- <td>
                                        <span class="list-checkboxes display-inline-block w-px-20">
                                            <input type="checkbox" id="listcheckbox-projects-{{ $project->project_id }}"
                                                class="listcheckbox filled-in chk-col-light-blue"
                                                data-id="{{ $project->project_id }}">

                                            <label for="listcheckbox-projects-{{ $project->project_id }}"></label>
                                        </span>
                                    </td> --}}

                                    <!-- PO -->
                                    {{-- <td><a href="{{ url('/projects/' . $project->project_id) }}">
                                            {{ $p->porder_id ?? '' }}
                                        </a></td> --}}

                                    <!-- title -->
                                    <td>
                                        <a href="{{ url('/projects/' . $project->project_id) }}">
                                            {{ str_limit($project->project_title ?? '---', 20) }}
                                        </a>
                                    </td>

                                    <!-- client -->
                                    <td>
                                        <a href="{{ url('/clients/' . $project->project_clientid) }}">
                                            {{ str_limit($project->f_name ?? '---', 12) }}
                                        </a>
                                    </td>

                                    <!-- start -->
                                    <td>{{ runtimeDate($project->project_date_start) }}</td>

                                    <!-- end -->
                                    <td>{{ runtimeDate($project->project_date_due) }}</td>

                                    <!-- tags -->
                                    {{-- <td>
                                        @if (count($project->tags))
                                            <span class="label label-outline-default">
                                                {{ str_limit($project->tags->first()->tag_title, 15) }}
                                            </span>

                                            @if (count($project->tags) > 1)
                                                @include('misc.more-tags', ['tags' => $project->tags])
                                            @endif
                                        @else
                                            ---
                                        @endif
                                    </td> --}}

                                    <!-- progress -->
                                    <td class="p-r-20">
                                        <div class="progress" data-toggle="tooltip"
                                            title="{{ $project->project_progress }}%">
                                            <div class="progress-bar {{ $project->project_progress == 100 ? 'bg-success w-100' : 'bg-info w-' . $project->project_progress }}"
                                                style="height:10px;"></div>
                                        </div>
                                    </td>

                                    <!-- status -->
                                    <td>
                                        <span
                                            class="label {{ runtimeProjectStatusColors($project->project_status, 'label') }}">
                                            {{ runtimeLang($project->project_status) }}
                                        </span>
                                    </td>

                                    <!-- SN -->
                                    <td>
                                        {{ $project->project_sn ?? '---' }}
                                    </td>

                                    <!-- action buttons -->
                                    <td>
                                        <span class="list-table-action dropdown font-size-inherit">

                                            <!-- edit -->
                                            {{-- <button type="button" title="Edit"
                                                class="btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request"
                                                data-toggle="modal" data-target="#commonModal"
                                                data-url="{{ url('/projects/' . $project->project_id . '/edit') }}"
                                                data-loading-target="commonModalBody"
                                                data-action-url="{{ url('/projects/' . $project->project_id) }}"
                                                data-action-method="PUT">
                                                <i class="sl-icon-note"></i>
                                            </button> --}}
                                            @can('permission', '3009')
                                                <!-- delete -->
                                                <button type="button" title="Delete"
                                                    class="btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                                                    data-confirm-title="Delete Project" data-confirm-text="Are you sure?"
                                                    data-ajax-type="DELETE"
                                                    data-url="{{ url('/projects/' . $project->project_id) }}">
                                                    <i class="sl-icon-trash"></i>
                                                </button>
                                            @endcan
                                            @can('permission', '3006')
                                                <!-- view -->
                                                <a href="{{ url('/projects/' . $project->project_id) }}"
                                                    class="btn btn-outline-info btn-circle btn-sm">
                                                    <i class="ti-new-window"></i>
                                                </a>
                                            @endcan
                                        </span>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">
                                        No projects found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
