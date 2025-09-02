<?php
$this->breadcrumbs = array(
	'Temporary Users',
);
?>

<h1>Invite a temporary user</h1>
<br/>
<div class="success">
    <p class="note"> You have successfully generated the access link. This link expires in 5 days after its creation. The link can be accessed 5 times. </p>
    <p class="note">The access link is: </p>
    <span id="access_link"><?php echo $accessLink;?></span><button id="copy_link"><i class="icon-share customize-icon-label"></i> Copy Link</button>
</div><br/>

<script src="js/temporaryUsers/createLink.js"></script>