<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body p-t-0 p-b-0">
                <table class="table table-borderless">
                    <tbody>

                        @php
                            $showField = function (
                                $label,
                                $field,
                                $value,
                                $excludeEditIcon = false,
                                $originalValue = null,
                            ) use ($quotation) {
                                // escape displayed value for safety
                                $display = $value;
                                if (
                                    in_array($field, ['quotation_amount', 'total_item_amount', 'gst']) &&
                                    is_numeric($value)
                                ) {
                                    $display = '₹' . number_format((float) $value, 2);
                                } elseif ($field === 'q_notes') {
                                    $display = nl2br(e($value)); // Display with line breaks
                                } else {
                                    $display = e($value);
                                }

                                // If the field is not excluded, show the edit icon
                                $editIcon = !$excludeEditIcon
                                    ? "
        <a href='javascript:void(0)'
           class='ml-2 inline-edit-trigger'
           data-field='{$field}'
           data-id='{$quotation->quotation_id}'
           title='Edit'><i class='sl-icon-note'></i></a>
    "
                                    : '';

                                // Store the original HTML content in a data-original attribute
                                $originalContent = $originalValue
                                    ? "data-original='" . htmlspecialchars($originalValue) . "'"
                                    : '';

                                return "
    <tr>
        <th style='width:220px'>{$label}</th>
        <td>
            <span id='quo_field_{$field}' class='quo-field-display' {$originalContent}>{$display}</span>
            {$editIcon}
        </td>
    </tr>
    ";
                            };

                        @endphp
                        @can('permission', '3003')
                            <!-- Use the showField function, specifying whether or not to show the edit icon for certain fields -->

                            {!! $showField('Quotation Amount', 'quotation_amount', $quotation->quotation_amount ?? '', true) !!}
                            {!! $showField('Project Name', 'project_name', $quotation->project_name ?? '') !!}
                            {!! $showField('Project Site Address', 'project_s_add', $quotation->project_s_add ?? '') !!}
                            {!! $showField('PIC Name', 'pic_name', $quotation->pic_name ?? '') !!}
                            {!! $showField('PIC Email', 'pic_email', $quotation->pic_email ?? '') !!}
                            {!! $showField('PIC Phone', 'pic_phone', $quotation->pic_phone ?? '') !!}
                            {!! $showField('Quotation Title', 'q_title', $quotation->q_title ?? '') !!}
                            {!! $showField('Total Item Amount', 'total_item_amount', $quotation->subtotal_amount ?? '', true) !!}
                            {!! $showField('GST Inclusive', 'is_gst_inclusive', $quotation->quotation_amount ?? '', true) !!}
                            {!! $showField('GST', 'gst', $quotation->gst_value ?? '', true) !!}
                            {{-- {!! $showField('Quotation Notes', 'q_notes', strip_tags($quotation->q_notes) ?? '') !!} --}}
                            {!! $showField(
                                'Quotation Notes',
                                'q_notes',
                                strip_tags($quotation->q_notes) ?? '',
                                false,
                                $quotation->q_notes ?? '',
                            ) !!}

                            {!! $showField(
                                'Quotation Company Scope',
                                'scoop',
                                strip_tags($quotation->scoop) ?? '',
                                false,
                                $quotation->scoop ?? '',
                            ) !!}
                            {!! $showField(
                                'Quotation Terms',
                                'term_condition',
                                strip_tags($quotation->term_condition) ?? '',
                                false,
                                $quotation->term_condition ?? '',
                            ) !!}

                            {!! $showField('Paras', 'paras', strip_tags($quotation->paras) ?? '', false, $quotation->paras ?? '') !!}
                        @else
                            {!! $showField('Quotation Amount', 'quotation_amount', $quotation->quotation_amount ?? '', true) !!}
                            {!! $showField('Project Name', 'project_name', $quotation->project_name ?? '', true) !!}
                            {!! $showField('Project Site Address', 'project_s_add', $quotation->project_s_add ?? '', true) !!}
                            {!! $showField('PIC Name', 'pic_name', $quotation->pic_name ?? '', true) !!}
                            {!! $showField('PIC Email', 'pic_email', $quotation->pic_email ?? '', true) !!}
                            {!! $showField('PIC Phone', 'pic_phone', $quotation->pic_phone ?? '', true) !!}
                            {!! $showField('Quotation Title', 'q_title', $quotation->q_title ?? '', true) !!}
                            {!! $showField('Total Item Amount', 'total_item_amount', $quotation->subtotal_amount ?? '', true) !!}
                            {!! $showField('GST Inclusive', 'is_gst_inclusive', $quotation->quotation_amount ?? '', true) !!}
                            {!! $showField('GST', 'gst', $quotation->gst_value ?? '', true) !!}
                            {{-- {!! $showField('Quotation Notes', 'q_notes', strip_tags($quotation->q_notes) ?? '') !!} --}}
                            {!! $showField(
                                'Quotation Notes',
                                'q_notes',
                                strip_tags($quotation->q_notes) ?? '',
                                true,
                                $quotation->q_notes ?? '',
                            ) !!}

                            {!! $showField(
                                'Quotation Company Scope',
                                'scoop',
                                strip_tags($quotation->scoop) ?? '',
                                true,
                                $quotation->scoop ?? '',
                            ) !!}
                            {!! $showField(
                                'Quotation Terms',
                                'term_condition',
                                strip_tags($quotation->term_condition) ?? '',
                                true,
                                $quotation->term_condition ?? '',
                            ) !!}

                            {!! $showField('Paras', 'paras', strip_tags($quotation->paras) ?? '', true, $quotation->paras ?? '') !!}
                        @endcan

                    </tbody>
                </table>

            </div>
            <div class="last-line">
                <hr>
            </div>
        </div>
    </div>
</div>
<script>
    $('.edit-add-modal-button').addClass('d-none');
</script>
