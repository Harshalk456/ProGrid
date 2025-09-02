<?php
/* @var $this ProjectsController */
/* @var $model Projects */

$this->breadcrumbs = array(
    'Projects' => ['index'],
    'Project Approval Dashboard',
);
?>

<div class="pull-right">
	Filter
	<?php
        Pmp::createFilterButtons([
            'filter' => Plants::getDivisionsFilter(),
        ], ['filter' => $filter]);
    ?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> Project Approval Dashboard</h1>

<div class="row-fluid">
  <div class="span3 offset2 chart">
    <h1><?php echo $cnt2; ?></h1>
    <p>Number of Projects without DoI2 approval</p>
  </div>

  <div class="span3 offset2 chart">
    <h1><?php echo $cnt5; ?></h1>
    <p>Number of Projects without DoI5 approval</p>
  </div>
</div>
<div class="overflow">
<?php
    $this->widget('bootstrap.widgets.TbGridView', array(
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'columns' => array(
        'plant.name:text:Plant',
        array(
            'type' => 'raw',
            'name' => 'Name',
            'value' => function($data) { echo CHtml::link($data->name, array('projects/view', 'id' => $data->id)); }, 
        ),
        'doi',
        array(
            'name' => 'Approval',
            'value' => function($data) {
                foreach ($data->tags as $tag) {
                    if ($tag->category == 'approval')
                        echo Ytk::EncodeSuccess("DoI$tag->tag");

                }
            }
        ),        
		array(
			'name' => 'Request',
			'filter' => '',
			'value' => function($data) {
                $contact = PlantsContacts::model()->findAll(
                    'plants_id = :plants_id AND role LIKE :role ORDER BY role_leader DESC',
                    [
                        ':plants_id' => $data->plant_id,
                        ':role' => '%site controller%',
                    ]);

                $email = "";
                foreach ($contact as $c) {
                    if ($c->hasRole('sitecontroller')) {
                        $email = $c->email;
                        break;
                    }
                }
                echo UserHelper::doiApprovalMail($email, $data, "email", ['class' => 'btn']);
			},
        ),
        array(
            'name' => 'Controller',
            'type' => 'raw',
            'value' => function($data) {
                // try to find the email adress of the site controller
                $contacts = PlantsContacts::model()->findAll(
                    'plants_id = :plantsId AND role LIKE :role',
                    [
                        ':plantsId' => $data->plant_id,
                        ':role' => '%site controller%',
                    ]);
    
                foreach ($contacts as $contact) {
                    // lookup if we have a user with the same email adress
                    if ($contact->hasAccount) {
                        if ($contact->hasRole('sitecontroller'))
                            echo CHtml::tag('span', array('data-toggle' => 'tooltip', 'title' => $contact->email), Ytk::encodeSuccess('controller account'));
                        else
                            echo CHtml::tag('span', array('data-toggle' => 'tooltip', 'title' => $contact->email), Ytk::encodeWarning('account without approval rights'));
                        echo '</br>';
                    } else {
                        echo CHtml::tag('span', array('data-toggle' => 'tooltip', 'title' => $contact->email), Ytk::encodeWarning('only email')) . '</br>';
                    }
                }

                if (!$contacts) {
                    echo Ytk::encodeImportant('no contact');
                }
            }
        ),
    ),
    'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
    ],
));
?>
</div>