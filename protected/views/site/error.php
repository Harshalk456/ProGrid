<?php
/* @var $this SiteController */
/* @var $error array */

$this->pageTitle = Yii::app()->name . ' - Error';
?>

<h2>Error</h2>

<div class="error">
	<p>The page you have requested is not working.</p>
	<b><p>
		<?php if (isset($message)) {
			echo CHtml::encode('The error message is: ' . $message);
		} ?>
	</b></p>
	<p> Please try again at a later time. If this error persists, please contact the site administrator. </p>
</div>