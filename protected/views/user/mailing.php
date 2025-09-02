<?php
/* @var $this UserController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Users' => ['index'],
    'Mailing Lists'
];

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Mailing List Helper</h1>
<h2>From Plants Contacts</h2>
<p>The following mailing lists are based on the settings in plant contacts, e.g. the logical position which has been assigned by lean coordiantors or other plant responsibles.</p>
<?php
// This code may be source to a dedicated view mailinglist and more effective filtering shall be used. also, output of email to a textfield such that one can handler larger lists of emails

// get all contacts from plant Ahaus (1)
$user = PlantsContacts::model()->findAllByAttributes(['plants_id' => 1]);
echo UserHelper::mailto(array_column($user, 'email'), 'Subject', "Body", 'Email to all Contacts from Ahaus')."<br>";

foreach (PlantsContacts::listRoles() as $role) {
    $user = PlantsContacts::model()->findAll('role LIKE "%'.$role.'%"');
    echo UserHelper::mailto(array_unique(array_map('strtolower', array_column($user, 'email'))), 'Subject', "Body", "Email to $role").
        " (".count($user).")".
        "<br>";
}

// all contacst as textfield
$user = PlantsContacts::model()->findAll();
$mailinglist = implode("; ", array_unique(array_map('strtolower', array_column($user, 'email'))));
echo CHtml::tag('h5', [], "All Plants Contacts (".count($user).")");
echo CHtml::textArea("mailinglist", $mailinglist, ['style' => 'width:100%;height:200px']);
?>

<h2>From User List</h2>
<p>The following mailing lists are based on user accoutns and their access rights. These settings are made by superadmins based on what a specific person can see and do. </p>
<?php
foreach (array_keys(UserIdentity::getRoles()) as $role) {
    $user = User::model()->findAll('role LIKE "%\"'.$role.'\"%"');
    echo UserHelper::mailto(array_unique(array_map('strtolower', array_column($user, 'email'))), 'Subject', "Body", "Email to $role").
        " (".count($user).")".
        "<br>";
}
$user = User::model()->findAll();
$mailinglist = implode("; ", array_unique(array_map('strtolower', array_column($user, 'email'))));
echo CHtml::tag('h5', [],  "All User (".count($user).")");
echo CHtml::textArea("mailinglist", $mailinglist, ['style' => 'width:100%;height:200px']);
?>