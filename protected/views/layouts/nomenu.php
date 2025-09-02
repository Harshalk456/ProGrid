<?php $this->renderPartial('application.views.layouts.header')?>
<body>
	<div class="container" id="page">
			<!-- header -->
		<div id="mainmenu">
			<?php $this->widget('bootstrap.widgets.TbNavbar', array(
				'brand' => '<img src="./images/ProGrid_logo.png" alt="ProGrid" class="img-responsive header_logo">',
				'collapse' => false,
				'items' => array(array(
					'class' => 'bootstrap.widgets.TbMenu',
					'items' => array(
						// no menu items in the "nomenu" view 
					)),
			))); ?>
		</div><!-- mainmenu -->

		<?php echo $content; ?>

		<div class="clear"></div>

	</div><!-- page -->
	<?php $this->renderPartial('application.views.layouts.footer')?>
</body>
</html>
