<?php
$this->breadcrumbs = array(
	'Temporary Users',
);
?>

<h1>Invite a temporary user</h1>
<br/>
<h4>How does this functionality work?</h4>
<p class="note">You create a link which allows a user that does not have an account in ProGrid, to have access to a specific page to enter data. You you have to choose the page from the <b>"Settings" select below.</b></p>
<p class="note">Once the link is created, <b>it can be accessed 5 times and it is valid for 5 days</b>. Once it is accessed, it can not be reused. You must generate a new link.</p>
<p class="note">The anonymous user can only <b>see the create page he is associated with</b>. After the data is entered in all the required fields and the "Create & New" button is clicked, the user will be <b>redirected to the same create form</b>.
As long as the access link used is not expired, and the Browser window used to access the form remains open (<b>even over night</b>), the user will continue to have access to the form assigned to them.</p>
<p class="note">Please select the functionality the user will have access to.</p>
<br/>

<?php $this->renderPartial('_form', array('model' => $model)); ?>