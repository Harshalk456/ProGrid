<h1>IT Landscape</h1>
<h2>Production IT Systems</h2>
<table class="table table-striped">
<thead><tr><th>IT-Tool</th><th>Count</th></tr></thead>
<tbody>
<?php
    $tools = array_keys(CHtml::listData(ItTools::model()->findAll([
        'distinct' => true,
    ]),'category','catecory'));
    foreach ($tools as $tool) {
        $cnt = ItTools::model()->countByAttributes(array('category' => $tool));
        if ($tool=="") $tool="N/A";
        echo "<tr><td>$tool</td><td>$cnt</td></tr>\n";
    }
?>
</tbody></table>

<h2>ERP Systems</h2>
<table class="table table-striped">
<thead><tr><th>ERP</th><th>Count</th></tr></thead>
<tbody>
<?php
    $erps = array_keys(CHtml::listData(ItTools::model()->findAll([
        'condition' => "category='ERP'",
        'distinct' => true,
    ]),'name','name'));
    foreach ($erps as $erp) {
        $cnt = ItTools::model()->countByAttributes(array('name' => $erp));
        if ($erp=="") $erp="N/A";
        echo "<tr><td>$erp</td><td>$cnt</td></tr>\n";
    }
?>
</tbody></table>
