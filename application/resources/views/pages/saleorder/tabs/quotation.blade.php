<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body p-t-0 p-b-0">
                <table class="table table-borderless">
                    <tbody>
                        <!-- helper row generator -->
                        @php
                            $showField = function (
                                $label,
                                $field,
                                $value,
                                $excludeEditIcon = false,
                                $originalValue = null,
                            ) use ($quotation) {
                                // Escape displayed value
                                if (
                                    in_array($field, ['saleorder_amount', 'total_item_amount', 'gst']) &&
                                    is_numeric($value)
                                ) {
                                    $display = '₹' . number_format((float) $value, 2);
                                } elseif ($field === 'q_notes') {
                                    $display = nl2br(e($value));
                                } else {
                                    $display = e($value);
                                }

                                // Edit icon (only if not excluded)
                                $editIcon = !$excludeEditIcon
                                    ? "
            <a href='javascript:void(0)'
                class='ml-2 sale-inline-edit-trigger'
                data-field='{$field}'
                data-id='{$quotation->quotation_id}'
                title='Edit'>
                <i class=\"sl-icon-note\"></i>
            </a>
        "
                                    : '';

                                // CKEditor Original Content
                                $originalContent = $originalValue
                                    ? "data-original='" . htmlspecialchars($originalValue) . "'"
                                    : '';

                                return "
        <tr>
            <th style='width:220px'>{$label}</th>
            <td>
                <span id='sale_field_{$field}' class='quo-field-display' {$originalContent}>
                    {$display}
                </span>
                {$editIcon}
            </td>
        </tr>
    ";
                            };
                        @endphp

                        {{-- inline-edit-trigger<i class='ti-pencil'></i> --}}
                        {{-- {!! $showField('Saleorder Amount', 'saleorder_amount', $quotation->saleorder_amount ?? '') !!}
                        {!! $showField('Project Name', 'project_name', $quotation->project_name ?? '') !!}
                        {!! $showField('Project Site Address', 'project_s_add', $quotation->project_s_add ?? '') !!}
                        {!! $showField('PIC Name', 'pic_name', $quotation->pic_name ?? '') !!}
                        {!! $showField('PIC Email', 'pic_email', $quotation->pic_email ?? '') !!}
                        {!! $showField('PIC Phone', 'pic_phone', $quotation->pic_phone ?? '') !!}
                        {!! $showField('Saleorder Title', 'q_title', $quotation->q_title ?? '') !!}
                        {!! $showField('Saleorder Notes', 'q_notes', $quotation->q_notes ?? '') !!}
                        {!! $showField('Total Item Amount', 'total_item_amount', $quotation->total_item_amount ?? '') !!}
                        {!! $showField('GST Inclusive', 'is_gst_inclusive', $quotation->is_gst_inclusive ?? '') !!}
                        {!! $showField('GST', 'gst', $quotation->gst ?? '') !!} --}}
                        @can('permission', '3008')
                            {!! $showField('Saleorder Amount', 'saleorder_amount', $quotation->saleorder_amount ?? '', true) !!}
                            {!! $showField('Project Name', 'project_name', $quotation->project_name ?? '') !!}
                            {!! $showField('Project Site Address', 'project_s_add', $quotation->project_s_add ?? '') !!}
                            {!! $showField('PIC Name', 'pic_name', $quotation->pic_name ?? '') !!}
                            {!! $showField('PIC Email', 'pic_email', $quotation->pic_email ?? '') !!}
                            {!! $showField('PIC Phone', 'pic_phone', $quotation->pic_phone ?? '') !!}
                            {!! $showField('Saleorder Title', 'q_title', $quotation->q_title ?? '') !!}


                            {!! $showField('Total Item Amount', 'total_item_amount', $quotation->subtotal_amount ?? '', true) !!}
                            {!! $showField('GST Inclusive', 'is_gst_inclusive', $quotation->saleorder_amount ?? '', true) !!}
                            {!! $showField('GST', 'gst', $quotation->gst_value ?? '', true) !!}

                            {!! $showField(
                                'Brief  of company',
                                'q_notes',
                                strip_tags($quotation->q_notes) ?? '',
                                false,
                                $quotation->q_notes ?? '',
                            ) !!}
                            {!! $showField('Scope', 'scoop', strip_tags($quotation->scoop) ?? '', false, $quotation->scoop ?? '') !!}
                            {!! $showField(
                                'Quotation Terms',
                                'term_condition',
                                strip_tags($quotation->term_condition) ?? '',
                                false,
                                $quotation->term_condition ?? '',
                            ) !!}
                            {!! $showField('Paras', 'paras', strip_tags($quotation->paras) ?? '', false, $quotation->paras ?? '') !!}
                        @else
                            {!! $showField('Saleorder Amount', 'saleorder_amount', $quotation->saleorder_amount ?? '', true) !!}
                            {!! $showField('Project Name', 'project_name', $quotation->project_name ?? '', true) !!}
                            {!! $showField('Project Site Address', 'project_s_add', $quotation->project_s_add ?? '', true) !!}
                            {!! $showField('PIC Name', 'pic_name', $quotation->pic_name ?? '', true) !!}
                            {!! $showField('PIC Email', 'pic_email', $quotation->pic_email ?? '', true) !!}
                            {!! $showField('PIC Phone', 'pic_phone', $quotation->pic_phone ?? '', true) !!}
                            {!! $showField('Saleorder Title', 'q_title', $quotation->q_title ?? '', true) !!}


                            {!! $showField('Total Item Amount', 'total_item_amount', $quotation->subtotal_amount ?? '', true) !!}
                            {!! $showField('GST Inclusive', 'is_gst_inclusive', $quotation->saleorder_amount ?? '', true) !!}
                            {!! $showField('GST', 'gst', $quotation->gst_value ?? '', true) !!}

                            {!! $showField(
                                'Brief  of company',
                                'q_notes',
                                strip_tags($quotation->q_notes) ?? '',
                                true,
                                $quotation->q_notes ?? '',
                            ) !!}
                            {!! $showField('Scope', 'scoop', strip_tags($quotation->scoop) ?? '', true, $quotation->scoop ?? '') !!}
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
