<div class="form-group row">
    <label for="example-month-input" class="col-12 col-form-label text-left">{{ cleanLang(__('lang.status')) }}</label>
    <div class="col-sm-12">
        <select class="select2-basic form-control form-control-sm" id="bill_status" name="bill_status">
            <option value="draft" {{ runtimePreselected('draft', $estimate->task_status) }}>{{ cleanLang(__('lang.draft')) }}</option>
            <option value="new" {{ runtimePreselected('new', $estimate->task_status)}}>Waiting for Customer Approval</option>
            <option value="waiting_for_approval" {{ runtimePreselected('waiting_for_approval', $estimate->task_status)}}>Waiting for Management Approval</option>
            <option value="accepted" {{ runtimePreselected('accepted', $estimate->task_status) }}>{{ "Approved" }}</option>
            <option value="declined" {{ runtimePreselected('declined', $estimate->task_status) }}>{{ cleanLang(__('lang.declined')) }}</option>
            <option value="revised" {{ runtimePreselected('revised', $estimate->task_status) }}>{{ cleanLang(__('lang.revised')) }}</option>
            <option value="expired" {{ runtimePreselected('expired', $estimate->task_status) }}>{{ cleanLang(__('lang.expired')) }}</option>
        </select>
    </div>
  
</div>
