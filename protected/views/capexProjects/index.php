<?php $this->breadcrumbs = array(
    'Capex Projects',
); ?>

<h1>CAPEX Reporting Area</h1>

<?php $this->menu = array(
    array('label' => 'CAPEX Projects', 'url' => ['index']),
    array('label' => 'Plants Status', 'url' => ['capexPlants']),
    array('label' => 'Projects Status and Approval', 'url' => ['createYearly']),
    array('label' => 'Add 5 years Report', 'url' => ['createFiveYears']),
);?>
<?php $capexProjectsService = new CapexProjectsService;?>
<?php if (!empty($data)):
    // setting a counter so that we can have unique identifiers on each collapsible section
    $counter = 1;
	ksort($data);
    // iterating through data
    foreach ($data as $key => $projectData): ?>
			<!-- using an icon and a title instead of a collapsible accordion -->
			<div class="view">
				<h5 data-toggle="collapse" data-target="#demo<?php echo '-' . $counter; ?>"><?php echo $key . ' '; ?><i class="icon-chevron-down"></i></h5>
				<div id="demo<?php echo '-' . $counter; ?>" class="collapse">
					<table class="table table-striped reporting-table">
						<colgroup>
							<col style="width:10%">
							<col style="width:15%">
							<col style="width:30%">
							<col style="width:15%">
							<col style="width:20%">
							<col style="width:10%">
						</colgroup>  
						<thead>
							<th>Plant Name</th>
							<th>Project ID</th>
							<th>Description</th>
							<th>Estimated value</th>
							<th>Approval status</th>
							<th>Operation</th>
						</thead>
						<tbody>
							<?php foreach ($projectData as $project): ?>
								<tr>
									<td><?php echo CHtml::link($project['plant_name'], array('/plants/view', 'id' => $project['plant_id'])); ?></td>
									<td><?php echo CHtml::link(CHtml::decode('Capex Project #' . $project['capex_project_id']), array('/capexProjects/view', 'id' => $project['capex_project_id'])); ?></td>
									<td><?php echo CHtml::decode($project['project_description']);?></td>
								    <td><?php echo CHtml::decode($project['estimated']); ?></td>
									<td>
										<span class="label label-<?php echo $capexProjectsService->getCssClassForApprovalStatus($project['approval_status'])?>">
											<?php echo $project['approval_status']; ?>
									</td>
									<td>
										<?php echo CHtml::link('<i class="icon-eye-open"></i>', array('capexProjects/view', 'id' => $project['capex_project_id'])); ?></a>
										<?php echo CHtml::link('<i class="icon-pencil"></i>', array('capexProjects/update', 'id' => $project['capex_project_id'])); ?></a>
										<a class="delete-capex-project" href="#" targetid="<?php echo $project['capex_project_id']; ?>"><i class="icon-trash"></i></a>
									</td>
								</tr>
							<?php endforeach;?>
						</tbody>
					</table>
				</div>
			</div>
		<?php $counter++;?>
	<?php endforeach;?>
<?php else: ?>
	<p>Currently there are no items to display in this view.</p>
<?php endif;?>

<script src="js/capexProjects/deleteProjects.js"></script>
