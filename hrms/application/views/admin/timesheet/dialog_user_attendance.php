<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
    </button>
    <h4 class="modal-title" id="edit-modal-data"><?php

use Symfony\Component\Console\Input\Input;

 echo $this->lang->line('xin_edit_attendance_for');?>
        <?php echo $full_name;?></h4>
</div>
<?php $attributes = array('name' => 'edit_attendance', 'id' => 'edit_attendance', 'autocomplete' => 'off', 'class'=>'m-b-1');?>
<?php $hidden = array('_method' => 'EDIT', '_token' => $_GET['user_id']);?>
<?php 
    if(isset($time_attendance_id) && $time_attendance_id > 0){
    echo form_open('admin/timesheet/edit_attendance/'.$time_attendance_id, $attributes, $hidden);
    }else{
     $attributes1 = array('name' => 'add_attendance', 'id' => 'add_attendance', 'autocomplete' => 'off', 'class'=>'m-b-1');

    echo form_open('admin/timesheet/add_user_attendance/', $attributes1, $hidden);
    ?>
    <input type="hidden" name="add_type" value="attendance">
    <?php
    }
    ?>
<?php
	$data = array(
	  'name'        => 'emp_att',
	  'id'          => 'emp_att',
	  'value'       => $employee_id,
	  'type'  		=> 'hidden',
	  'class'       => 'form-control',
	);

echo form_input($data);
?>
<div class="modal-body">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="date"><?php echo $this->lang->line('xin_attendance_date');?></label>
                <input class="form-control attendance_date_e"
                    placeholder="<?php echo $this->lang->line('xin_attendance_date');?>" readonly="true"
                    id="attendance_date_e" name="attendance_date_e" type="text" value="<?php echo date('d-m-Y',strtotime($attendance_date));?>">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="clock_in"><?php echo $this->lang->line('xin_office_in_time');?></label>
                        <input class="form-control timepicker"
                            placeholder="<?php echo $this->lang->line('xin_office_in_time');?>" readonly="true"
                            name="clock_in" type="text" value="<?php echo $clock_in;?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="clock_out"><?php echo $this->lang->line('xin_office_out_time');?></label>
                        <input class="form-control timepicker"
                            placeholder="<?php echo $this->lang->line('xin_office_out_time');?>" readonly="true"
                            name="clock_out" type="text" value="<?php echo $clock_out;?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary"
        data-dismiss="modal"><?php echo $this->lang->line('xin_close');?></button>
    <button type="submit" class="btn btn-primary save"><?php echo $this->lang->line('xin_update');?></button>
</div>
<?php echo form_close(); ?>
<script type="text/javascript">
$(document).ready(function() {

    // Clock
    var input = $('.timepicker').clockpicker({
        placement: 'bottom',
        align: 'left',
        autoclose: true,
        'default': 'now'
    });

    // attendance date
    $('.attendance_date_e').datepicker({
        changeMonth: true,
        changeYear: true,
        format: 'dd-mm-yyyy',
        altField: "#date_format",
        altFormat: "d M, yy",
        yearRange: '1970:' + new Date().getFullYear(),
        beforeShow: function(input) {
            $(input).datepicker("widget").show();
        }
    });

    /* Add Attendance*/
    $("#add_attendance").submit(function(e) {
       
        var attendance_date_e = $("#attendance_date_e").val();
        
        var emp_att = $("#emp_att").val();
        var xin_table = $('#xin_table').dataTable({
        "bDestroy": true,
        "ajax": {
            url: site_url + "timesheet/attendance_list/?attendance_date=" + $('#attendance_date_e').val(),
            type: 'GET'
        },
        dom: 'lBfrtip',
        "buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
        "fnDrawCallback": function(settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
        /*Form Submit*/
        e.preventDefault();
        var obj = $(this),
        action = obj.attr('name');
        $('.save').prop('disabled', true);
        $.ajax({
            type: "POST",
            url: e.target.action,
            data: obj.serialize() + "&is_ajax=3&add_type=attendance&form=" + action,
            cache: false,
            success: function(JSON) {
                
                if (JSON.error != '') {
                    toastr.error(JSON.error);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.save').prop('disabled', false);
                } else {
                    $('.edit-modal-data').modal('toggle');
                    var xin_table = $('#xin_table').dataTable({
                        "bDestroy": true,
                        "ajax": {
                            url: site_url + "timesheet/attendance_list/?attendance_date=" + $('#attendance_date_e').val(),
                            type: 'GET'
                        },
                        dom: 'lBfrtip',
                        "buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
                        "fnDrawCallback": function(settings) {
                            $('[data-toggle="tooltip"]').tooltip();
                        }
                    });
                    xin_table.api().ajax.reload(function() {
                        toastr.success(JSON.result);
                    }, true);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.save').prop('disabled', false);
                }
            }
        });
    });

    /* Edit Attendance*/
    $("#edit_attendance").submit(function(e) {
        
        
        var attendance_date_e = $("#attendance_date_e").val();
        
        var emp_att = $("#emp_att").val();
        var xin_table = $('#xin_table').dataTable({
        "bDestroy": true,
        "ajax": {
            url: site_url + "timesheet/attendance_list/?attendance_date=" + $('#attendance_date_e').val(),
            type: 'GET'
        },
        dom: 'lBfrtip',
        "buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
        "fnDrawCallback": function(settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
        /*Form Submit*/
        e.preventDefault();
        var obj = $(this),
            action = obj.attr('name');
        $('.save').prop('disabled', true);
        $.ajax({
            type: "POST",
            url: e.target.action,
            data: obj.serialize() + "&is_ajax=3&edit_type=attendance&form=" + action,
            cache: false,
            success: function(JSON) {
                if (JSON.error != '') {
                    toastr.error(JSON.error);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.save').prop('disabled', false);
                } else {
                    $('.edit-modal-data').modal('toggle');
                    xin_table.api().ajax.reload(function() {
                        toastr.success(JSON.result);
                    }, true);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.save').prop('disabled', false);
                }
            }
        });
    });
});
</script>
