<?php
/* @var $this ProjectsController */

$this->breadcrumbs = [
	'Projects' => ['index'],
    'OT Security Rollout Dashboard'
];

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this)." OT Security Rollout "; ?></h1>



<style>
/* all tiles have the same heights and are displayed with centered content */ 
div.chart {text-align: center; height:160px;}
</style>

<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>New Project</h2>
		<p>Start new OT rollout project</p>
		<?php echo CHtml::link('Create ', ['/projects/create', 'projects_types_id' => 8 ], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
	<div class="span4 chart">
		<h2><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'plant.active=1 AND projects_types_id=8 AND doi<5']), 0); ?></h2>
		<p>Ongoing Projects</p>
		<p><?php echo CHtml::link('Browse', ['/projects/list', 'type' => 8], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
	</div>
	<div class="span4 chart">
		<h2>Gantt</h2>
		<p>See project timeline</p>
		<?php echo CHtml::link('Gantt ', ['/projects/gantt', 'type' => 8], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
</div>
<br>
<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>Browse OT Projects</h2>
		<p>See all <b><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'plant.active=1 AND projects_types_id=8']), 0); ?></b>
        project in rollout</p>
		<?php echo CHtml::link('Browse ', ['/projects/list', 'type' => 8], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
	<div class="span4 chart">
		<h2><?php echo number_format(PlantsContacts::model()->count(['with' => 'plants', 'condition' => 'plants.active=1 AND (`t`.`role` LIKE "%LISO%" OR `t`.`role` LIKE "%BISO%" OR `t`.`role` LIKE "%RISO%")']), 0); ?></h2>
		<p>Security Contacts</p>
		<p><?php echo CHtml::link('Rollout Contacts', ['/PlantsContacts/overview'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
	</div>
	<div class="span4 chart">
		<h2>Completion</h2>
		<p>Progress Heatmap</p>
		<?php echo CHtml::link('Heatmap ', ['/usecases/projectMatrix', 'level' => 'R'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
</div>
<br>

<p>The OT security rollout is part of GEA global Security Program and takes care of OT Security implementation in all production-typed plants world wide. The program is planned from 2024 to 2026.
</p>

Visit also the <a href="https://geacloud.sharepoint.com/sites/InformationSecurity/SitePages/Local-InfoSec-Responsibilities.aspx?xsdata=MDV8MDJ8fDI5YTk1ODIzMTQyZjQ4OGU2NDQ1MDhkY2ZmMzRkZmZjfDBlMTdmOTBmODhhMzRmOTNhNWQ3Y2M4NDdjZmYzMDdlfDB8MHw2Mzg2NjU4NDk3NDEwMDk5ODl8VW5rbm93bnxWR1ZoYlhOVFpXTjFjbWwwZVZObGNuWnBZMlY4ZXlKV0lqb2lNQzR3TGpBd01EQWlMQ0pRSWpvaVYybHVNeklpTENKQlRpSTZJazkwYUdWeUlpd2lWMVFpT2pFeGZRPT18MXxMMk5vWVhSekx6RTVPbTFsWlhScGJtZGZUbnBuTVU1RVRYZFpWRTEwVDFSVk5GbFRNREJaVjAweVRGZEtiRTlFUlhSTmVtdDZUbnBrYkZsWFRUTmFiVTE1UUhSb2NtVmhaQzUyTWk5dFpYTnpZV2RsY3k4eE56TXdPVGc0TVRjeU5UVTF8MzViYjIzODJlMzVkNDM3YzY0NDUwOGRjZmYzNGRmZmN8ZmU3MDRjNmM5M2M4NDcyODhmMzk2NzE0YjFhZWExOTY%3D&sdata=N0UzMGVRQTh6RFJiWE1sdTAzblI0MUZWZlNIYVF1NndidkdteVJUKzV6ST0%3D&ovuser=0e17f90f-88a3-4f93-a5d7-cc847cff307e%2CAndreas.Pott%40gea.com&OR=Teams-HL&CT=1730988197274&clickparams=eyJBcHBOYW1lIjoiVGVhbXMtRGVza3RvcCIsIkFwcFZlcnNpb24iOiI0OS8yNDEwMDMyNDkxNiIsIkhhc0ZlZGVyYXRlZFVzZXIiOmZhbHNlfQ%3D%3D">information page</a> for LISOs on SharePoint. 