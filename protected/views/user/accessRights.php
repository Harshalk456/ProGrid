<?php
/* @var $this UserController */

$this->breadcrumbs = [
	'Users' => ['admin'],
    'Access Rights'
];

$this->getMenu(); 

// prepare the data for our view; we might even move this code to the controller class later
Yii::import('application.controllers.*');
$controllerClass = "{$controller}Controller";
// generate the list with available actions using YtkUtils
$actions = YtkUtil::getAllActions($controllerClass);
usort($actions, "strcasecmp");
$rbacActions = YtkUtil::getAllActionsFromRbac($controllerClass);
usort($rbacActions, "strcasecmp");

// use introspection to get all roles of the project (to become columns in the matrix)
$allRoles = array_keys(UserIdentity::getRoles());
$allRoles[] = "superadmin";

// get all controller to generate the dropdown menu to select which controller to analyze
$allController = YtkUtil::getAllController();
foreach ($allController as &$item) {
    $item = str_replace("Controller","", $item);
}
?>

<div class="row-fluid">
    <div class="span8">
        <h1><?php echo Pmp::getModelIconImg($this); ?> Access Rights Matrix <small><?php echo $controller;?></small></h1>
    </div>
    <div class="pull-right">
        <?php Pmp::createFilterButtons([
            'controller' => $allController, //['projects', 'plants', 'machines', 'KPI'],
        ], ['controller' => $controller], true); ?> 
    </div>
</div>

<?php
/**
 * Helper function to test if a given controller,actionId, $user object has access
 * returns
 */
function canAccessAction(string $controller, string $actionId, CWebUser $user)
{
    $thisCtrl = new $controller($controller);

    $filter = new CAccessControlFilter();
    $filter->setRules($thisCtrl->accessRules());

    $action = $thisCtrl->createAction($actionId);

    $filterChain = new CFilterChain($thisCtrl, $action);

    // print_r($user);
    foreach ($filter->getRules() as $rule) {
        // print_r($rule);
        // echo "Calling isUserAllowed with parameter ($user->name , $thisCtrl->id, $action->id,  '127.0.0.1', 'GET')\n";
        if (($result = $rule->isUserAllowed($user, $thisCtrl, $action, "127.0.0.1", "GET")) !== null) {
            if ($result == 1)
                return $result;
        }
    }

    // we apply a heuristic to look for customized access rules
    // basically we can flatly search here but the conditions are complex. we walk through
    // rules based on actionName and apply the current user's roles. however, we do not
    // see which is actually the role we are looking for
    // foreach ($thisCtrl->accessRules() as $rule) {
    //     if (in_array('expression', array_keys($rule))) {
    //         if (is_string($rule['expression'])) {
    //             // return $rule['expression'];
    //             if (strpos($rule['expression'], "ProjectOwnerAccessRule") > 0)
    //                 return 200;
    //             if (strpos($rule['expression'], "MachineOwnerAccessRule") > 0)
    //                 return 300;
    //             if (strpos($rule['expression'], "canSeeTechMatrixReport") > 0)
    //                 return 400;
    //         }
    //     }
    // }

    // if no rule applies, yii denies access and we return 0 to reflect this
    return 0;
}

/**
 * Clean the resulting array and remove zero columns, i.e. if a certain rule does not have access
 * on any one view, we remove the names from the matrix
 */
function dropEmptyColumns($data) {
    // 1. mark all columns a to-be-removed by default
    $columnsToRemove = array_fill_keys(array_keys(reset($data)), true);

    // 2. check if there is a value that prevents removal
    foreach ($data as $row) {
        foreach ($row as $key => $value) {
            if ($value != 0) {
                $columnsToRemove[$key] = false;
            }
        }
    }

    // 3. remove those columns that are marked
    foreach ($data as $rowKey => &$row) {
        foreach ($columnsToRemove as $key => $remove) {
            if ($remove) {
                unset($row[$key]);
            }
        }
    }
    unset($row); // release the reference

    return $data;
}

$results = [];
foreach (array_slice($actions,0,50) as $action) {
    $line = [];
    foreach ($allRoles as $role) {
        // activate the respective role for the evaluation. as the hasRole function will access the application
        // object we need to simulate a change in access rights
        UserIdentity::obfuscateRole($role);
 
        $line[$role] = canAccessAction($controllerClass, $action, Yii::app()->user);
    }
    $results[$action] = $line;
}
UserIdentity::obfuscateRole(null);
?> 
</pre>

<?php
// clean the result table from "empty" columns, i.e. those roles
// which do have have access to a single action in the controller
$results = dropEmptyColumns($results);

// render the resulting data as table
echo CHtml::openTag("table", ['class' => 'table table-striped']);
    if (count($results) > 0) {
        echo CHtml::openTag('tr', [], "");
        echo CHtml::tag('td', [], "Views \\ Roles:");
        foreach (reset($results) as $key => $value) {
            echo CHtml::tag('td', ['class' => 'table-vertical-header'], $key);
        }

        echo CHtml::closeTag('tr');
    }
        
    foreach ($results as $key => $line) {
        echo CHtml::openTag("tr", []);
        echo CHtml::tag('td', [], "$key");
        foreach ($line as $role => $value)
            echo CHtml::tag('td', 
                ['style' => $value == 1 ? "background-color:#aaffaa;" : "background-color:#ffaaaa;"], 
                "$value"
            );
        echo CHtml::closeTag("tr");
    }
echo CHtml::closeTag("table");
?>
<p><b>Remark</b>: The table does not include those access rights that are granted not strictly on roles but additionally on settings. 
Especially the access rights that are granted through the OwnerAccessRules based on the settings of user::settings(homeplant) cannot be
autogenerated as the other functions as it does not depend on the basic rule of a class of users but on the actual settings. 
Future extensions might be able to capture also this behavior and display it e.g. as yellow cells but the current matrix shows such 
access as danied.</p>

<h3>Compare Action Handler with Access Control</h3>
<div class="row-fluid">
    <div class="span6"><pre>
        <?php echo CHtml::tag('h2', [], 'All Actions Defined in Class');
        print_r($actions); 
        ?>
    </pre></div>
    <div class="span6"><pre>
        <?php echo CHtml::tag('h2', [], 'All Actions under Rbac');
        print_r($rbacActions); 
        ?>
    </pre></div>
</div>