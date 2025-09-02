<h2><?php echo Pmp::getModelIconImg('ProjectsTags'); ?> Project Status</h2>
<table class="table table-striped">
	<tr>
		<td width=20%><span class="<?php echo $model->doi == 1 ? "label label-success" : ""; ?>">DoI 1</span></td>
		<td width=20%><span class="<?php echo $model->doi == 2 ? "label label-success" : ""; ?>">DoI 2</span></td>
		<td width=20%><span class="<?php echo $model->doi == 3 ? "label label-success" : ""; ?>">DoI 3</span></td>
		<td width=20%><span class="<?php echo $model->doi == 4 ? "label label-success" : ""; ?>">DoI 4</span></td>
		<td width=20%><span class="<?php echo $model->doi == 5 ? "label label-success" : ""; ?>">DoI 5</span></td>
	</tr>
	<tr>
		<td class="<?php echo $model->doi == 1 ? "text-success" : "muted"; ?>"><span>Actions identified; potential evaluated</span></td>
		<td class="<?php echo $model->doi == 2 ? "text-success" : "muted"; ?>"><span>Potentials verified; Decision to implement</span></td>
		<td class="<?php echo $model->doi == 3 ? "text-success" : "muted"; ?>"><span>Measures initiated (work in progress</span>)</td>
		<td class="<?php echo $model->doi == 4 ? "text-success" : "muted"; ?>"><span>Implementation completed</span></td>
		<td class="<?php echo $model->doi == 5 ? "text-success" : "muted"; ?>"><span>Full P&L effect</span></td>
	</tr>
    <tr>
        <td></td>
        <td><?php
        $has2 = 0;
        $has5 = 0;
        foreach ($model->tags as $tag) {
            if ($tag->category == 'approval' && $tag->tag == "2")
                $has2 = $tag->id;
            if ($tag->category == 'approval' && $tag->tag == "5")
                $has5 = $tag->id;
        }
        $contact = PlantsContacts::model()->findAll(
            'plants_id = :plants_id AND role LIKE :role ORDER BY role_leader DESC', [
                ':plants_id' => $model->plant_id,
                ':role' => '%site controller%',
            ]);

        if (count($contact)>0)
            $email = $contact[0]->email;
        else
            $email = "";
        // show approval tags and request approval buttons based on status and user account
        if ($has2) {
            echo '<span type="any" id="label2" class="label label-success">DoI2 Approval</span>';
        }
        else if ($model->doi >= 2 && UserIdentity::hasRole(['leancoordinator','leanmanager'])) {
            echo UserHelper::doiApprovalMail($email, $model, "Request", ['class' => 'btn']);
        }
    ?>
        </td><td></td><td></td><td>
    <?php
        if ($has5) {
            echo '<span type="any" id="label5" class="label label-success">DoI5 Approval</span>';
        }
        else if ($model->doi >= 4 && UserIdentity::hasRole(['leancoordinator','leanmanager'])) {
            echo UserHelper::doiApprovalMail($email, $model, "Request", ['class' => 'btn']);
        }
    ?>
        </td></tr>

<?php if (UserIdentity::hasRole(['leancoordinator','leanmanager'])): ?>
    <tr>
        <td>Approval Link</td>
        <td colspan=3>
        <span id="access_link"><?php echo Yii::app()->createAbsoluteUrl('projects/approval', array('id' => $model->id));?></span>
        <td><button class="btn btn-progrid-primary" id="copy_link"><i class="icon-share customize-icon-label"></i> Copy Link</button></td>
    </td></tr>
<?php endif; ?>

</table>
<script>
$(document).ready(function () {
    // copying the link text to the clipboard when the button is being clicked
    $('#copy_link').click(function(){
        // creating a temporary input to store the value
        var $temp = $("<input>");
        // appending the temporary input to the body of the page
        $("body").append($temp);
        // storing the value in the input
        $temp.val($('#access_link').text()).select();
        // copying value to clipboard
        document.execCommand("copy");
        // deleting temporary element
        $temp.remove();
    })
});
</script>