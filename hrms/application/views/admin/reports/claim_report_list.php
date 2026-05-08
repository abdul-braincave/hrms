
<div class="box-header with-border">
        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all');?>
            <?php echo $this->lang->line('xin_taxable_supplies');?> </h3>
    </div>
    
    <div class="box-body">
    <div class="row d-flex justify-content-end">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">

                                <input class="form-control m_date" id="start_date" placeholder="Start Date" name="date_required" type="text">
                                </div>
                                <div class="col-md-6">

                                    <input id="end_date" placeholder="End Date" class="form-control m_date" type="text"  id="date" />
                                </div>
                               
                            </div>
                        </div>
                    </div>
    <div class="box-tools pull-right"> 
                <a class="btn btn-xs btn-primary" href="<?php echo base_url().'admin/ClaimReport/pdf_create';?>">Export</a> </div>
        <div class="box-datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="xin_table">
                <thead>
                <tr>
                        <th><?php echo $this->lang->line('xin_award_month_year');?></th>
                        <th><?php echo $this->lang->line('xin_hr_sales');?></th>
                        <th><?php echo $this->lang->line('xin_gst');?></th>
                        <th><?php echo $this->lang->line('xin_acc_total');?></th>
                        <th><?php echo $this->lang->line('xin_gst').'(%)';?></th>



                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <div class="box-header with-border">
        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all');?>
            <?php echo $this->lang->line('xin_taxable_purchase');?> </h3>
    </div>
    <div class="box-body">
        <div class="box-datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="xin_table1">
                <thead>
                <tr>
                        <th><?php echo $this->lang->line('xin_award_month_year');?></th>
                        <th><?php echo $this->lang->line('xin_purchase');?></th>
                        <th><?php echo $this->lang->line('xin_gst');?></th>
                        <th><?php echo $this->lang->line('xin_acc_total');?></th>
                        <th><?php echo $this->lang->line('xin_gst').'(%)';?></th>


                    </tr>
                </thead>
                <tfoot>
                    <th></th>
                    <th id="total_order"></th>
                </tfoot>
            </table>
        </div>
    </div>
    
