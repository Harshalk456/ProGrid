<?php
/* @var $this UserPoliciesController */
/* @var $data the nested structure with the user policies */

$this->breadcrumbs = array(
	'User Policies' => ['index'],
	'Download',
);

$this->getMenu();
?>

<div class="pull-right">
<?php $this->widget('bootstrap.widgets.TbButtonGroup', [
    'size' => 'mini',
    'type' => 'null',
    'htmlOptions' => ['class' => 'filter-btn'],
    'buttons' => [
        ['label' => 'download', 'url' => ['download', 'download' => true]],
        ['label' => 'upload', 'url' => ['download', 'upload' => true]],
    ]
]); ?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> Download Policies</h1>

Full policy set for all user
<pre>
<?php echo json_encode($data, JSON_PRETTY_PRINT); ?>
</pre>

<?php
// generate the policies from the database

// provide json as download
if (isset($_GET['download'])) {
    Pmp::downloadHelper('policies.json', json_encode($data), 'application/json');
}

?>
</pre>