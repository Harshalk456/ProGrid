<table class="table table-striped">
<thead><tr><td><b>Role</b></td><td><b>Contact</b></td><td><b>Account</b></td></tr></thead>
<?php
    $plantsContactsService = new PlantsContactsService;
    
    foreach ($model->contacts as $contact) {
        echo "<tr><td>" . $plantsContactsService->displayRoleAsString($contact->role) . "</td>" .
            "<td> $contact->email " . ($contact->role_leader ? CHtml::tag('span', ['class' => 'required'], '*') : '') . "</td>" .
            "<td>" . ($contact->hasAccount ? "Yes" : "No") . "</td></tr>\n";
    }
?>
</table>
