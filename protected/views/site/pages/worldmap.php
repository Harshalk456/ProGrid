<div class="pull-right">
  Filter
  <?php
    $filter = $_GET['filter'] ?? "all";

    Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
			'view' => [],	// we need an empty selection list to make the widget pass the additional id parameter
		], ['filter' => $filter, 'view' => 'worldmap']);
  ?>
</div>
<h1>Global View</h1>
<?php $this->renderPartial('//site/pages/_worldmap', [
  'filter' => $filter,
  'zoom' => 1.0,
]); ?>
