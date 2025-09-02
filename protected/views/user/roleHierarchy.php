<?php
/* @var $this UserController */

$this->breadcrumbs = array(
    'Users' => ['index'],
    'Hierarchy'
);

$this->getMenu();

Yii::app()->ytk->register('mermaid');
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Users</h1>

All user roles and their dependencies
<div class="mermaid">
flowchart LR
<?php $hierarchy = UserIdentity::getRoleHierarchy();

foreach ($hierarchy as $role => $implicitRoles) {
    echo "\t$role"."[$role]".PHP_EOL;
    foreach ($implicitRoles as $ir)
        echo "\t$ir --> $role".PHP_EOL;
}
?>
</div>
