<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h6><?php echo $this->lang->line('xin_org_chart_title'); ?></h6>
		<div id="chart-controls" style="margin: 10px;">
			<button id="zoom-in" class="btn btn-sm">Zoom In</button>
			<button id="zoom-out" class="btn btn-sm">Zoom Out</button>
		</div>
	</div>
	<!-- <h6 class="card-header"> <?php echo $this->lang->line('xin_org_chart_title'); ?> </h6> -->

	<div class="card-block">
		<div id="chart-container"></div>

	</div>
</div>