<?php
/* @var $this UsecasesController */
/* @var $model Usecases */
?>
<div class="row">
    <div class="span6"><h1><?php echo Pmp::getModelIconImg($this); ?> Use-case project matrix</h1></div>
        <div class="pull-right">
            <?php 
                $division = $_GET['division'] ?? "all";
                $level = $_GET['level'] ?? "";
                $until = $_GET['until'] ?? "2100";
                $purpose = $_GET['purpose'] ?? "MPS";
                Pmp::createFilterButtons([
                    'division' => Plants::getDivisionsFilter(),
                    'purpose' => ['MPS', 'SPS'],
                    'level' => ['all', '0', '1', '2', '3', '4', '5', '6', 'A', 'E', 'L', 'C', 'S', 'R'],
                    'until' => ['2022', '2023', '2024', '2025', '2026'],
                ], ['division' => $division, 'level' => $level, 'until' => $until, 'purpose' => $purpose]);
            ?>
        </div>
</div>

<div style="overflow-y: auto">
    <table>
    <?php
    // generating the usecase matrix is a mix of code and visualization as the matrix is colored which is currently not
    // supported from widgets like gridview. moreover, we have a number of special decorates such as tooltips and hyperlinks
    // that hinders encapsulation

    // read the data that span the matrix, i.e. plants for rows and usecases of columns
    // we can filter efficiently for plants

    $criteria = Plants::filter($division, Plants::plant);
    if ($purpose == 'SPS')
        $criteria->addCondition('purpose NOT LIKE "MPS"');
    $plants = Plants::model()->findAll($criteria);

    function getUcColor($stage) {
        // generate a nice color for header
        if (is_numeric($stage)) {
            $alpha = (6-$stage)/6;
            return "rgba(0,150,220,$alpha)";
        }
        else if ($stage == 'E')
            return "rgba(26,266,128,1.0)";  // gea energetic green
        else if ($stage == 'C')
            return "rgba(255,128,255,1.0)"; // gea energetic pink
        else if ($stage == 'A')
            return "rgba(31,157,255,1.0)";  // gea accent blue
        else    
            return "rgba(0,150,220,1.0)";
    }
    // and also for usecases
    if ($level == 'R') {
        $usecases = Usecases::model()->findAllByAttributes(['usecases_id' => Pmp::OTrolloutUsecases], ['order' => 'digi_stage ASC']);
    } else
        $usecases = Usecases::model()->findAllByAttributes($level == "" || $level === 'all' ? [] : ['digi_stage' => $level], ['order' => 'digi_stage ASC']);
    // render a "pager header" over the usecase numbers
    echo "<tr><td style='text-align:right'><b>Maturity:<b></td>";
    // one span column column per usecase
    $lastType = ""; $typeCnt = 1;
    foreach ($usecases as $uc) {
        $color = getUcColor($lastType);

        // same type as before? continue counting
        if ($lastType == $uc->digi_stage) {
            $typeCnt++;
            continue;
        }
        // after a change, we render a cell with the colspan equal to number of counted cells
        if ($lastType!="") 
            echo "\t".CHtml::tag('td', ['style' => "background-color:$color;padding:2px;text-align:center;", 'colspan' => $typeCnt],
                CHtml::tag('b', [], Usecases::getMaturityLevel()[$lastType])
                )."\n";
        $typeCnt = 1;
        $lastType = $uc->digi_stage;
    }
    // we need to render the last category at the end of the loop
    if ($lastType != "")
            echo "\t".CHtml::tag('td', ['style' => "background-color:$color;padding:2px;text-align:center;", 'colspan' => $typeCnt], 
            CHtml::tag('b', [], Usecases::getMaturityLevel()[$lastType])
                )."\n";
    echo "</tr>\n";

    // render the header of the table
    echo "<tr><td style='text-align:right'><b>Usecase</b>:</td>";
    // one column per usecase
    foreach ($usecases as $uc) {
        // generate a nice color for header
        $color = getUcColor($uc->digi_stage);
        echo "\t".CHtml::tag('td', ['style' => "background-color:$color;padding:2px;text-align:center"], 
            CHtml::link($uc->usecases_id, ['/usecases/view', 'id' => $uc->usecases_id], ['data-toggle' => 'tooltip', 'title' => $uc->name])
            )."\n";
    }
    echo "</tr>\n";

    // compute some stats as we travers the matrix
    // set cnt_color to null to disable this function
    $cnt_color = "rgb(245,215,65)"; // yellow:rgb(245,215,65) green: rgb(120,185,40)
    $prj_cnt = 0;
    $prj_by_plant = array_fill_keys(array_column($plants, 'id'), 0);
    $prj_by_usecase = array_fill_keys(array_column($usecases, 'usecases_id'), 0);
    // render the body of the table by walking row by row (i.e. plant by plant)
    foreach ($plants as $plant) {
        // skip the hygiene plants
        if ($plant->parent_plants_id == 98)
            continue;
        echo "<tr>";
        echo CHtml::tag('td', [], CHtml::link($plant->name, ['plants/view', 'id' => $plant->id]));                 //  <<--- minor change here later!
        // load all implementations for this plant
        $ucl = [];
        $projects = Projects::model()->findAll("plant_id=$plant->id"); // AND end_date<='$until-12-31'");
//        $implementations = Implementations::model()->findAll("plants_id=$plant->id AND end_date<='$until-12-31'");
        foreach ($projects as $project) {
            foreach ($project->usecases as $uc)
                $ucl[$uc->usecases_id] = $project->doi; // store pairs of usecase_id and its Degree-of-implementation
        }
        // walk col by col (i.e. through all usecase)
        foreach ($usecases as $uc) {
            // default (red if the usecase is mandatory otherwise white by default)
            if (in_array('Mandatory', $uc->scope))
                $color = "rgb(230,0,50)";    // red
            else
                $color = "rgb(255,255,255)";    // white

            // test if usecase-scope is applicable for this plant based on CTO/ETO/Project settings
            // set to white if the usecases is not applicable because of plant type
            $ordertype = explode("/", $plant->order_type);
            $ordertype[] = "";
            // currently, the type in usecase database is "projects" where it is "project" in the plant table
            if ($ordertype[0] == "Project")
                $ordertype[0] = "Projects";
            if ($ordertype[1] == "Project")
                $ordertype[1] = "Projects";
            if (!in_array($ordertype[0], $uc->scope) && !in_array($ordertype[1], $uc->scope) )
                $color = "rgb(255,255,255)";        // by default not applicable (white)

            // solely Global usecases are white as they need to implementation per plant
            if (count($uc->department) == 1 && $uc->department[0] == "Global")
                $color = "rgb(255,255,255)";        // by default not applicable (white)

            // green/yellow if an implementation is done or planned
            if (array_key_exists($uc->usecases_id, $ucl)) {
                if ($ucl[$uc->usecases_id] >= 4) // project done
                    $color = "rgb(120,185,40)";   // green
                // set to yellow if this is under planning
                else if ($ucl[$uc->usecases_id] > 2) // project ongoing
                    $color = "rgb(200,215,65)";    // mix green/yellow
                else if ($ucl[$uc->usecases_id] == 0) // usecase marked as irrelevant (doi0)
                    $color = "rgb(220,220,220)";    // light-grey
                else                                // project planned
                    $color = "rgb(245,215,65)";    // yellow 
            }
            // count by color: for now, we recognize the items to count by their rgb code
            if ($color == $cnt_color) {
                $prj_cnt++;
                $prj_by_plant[$plant->id]++;
                $prj_by_usecase[$uc->usecases_id]++;
            }

            echo "\t".CHtml::tag('td', ['style' => "background-color: $color;"])."\n";
        }
        // add a sum column with the number of found items
        if ($cnt_color !== null)
            echo CHtml::tag('td', [], $prj_by_plant[$plant->id]);
        echo "</tr>\n";
    }
    ?>
    <?php // add a sum row if counting is activated
    if ($cnt_color !== null) {
        echo "<tr><td>Count:</td>";
        foreach ($prj_by_usecase as $cnt) 
            echo CHtml::tag('td', [], $cnt);    
        echo CHtml::tag('td', [], $prj_cnt);
        echo "</tr>";
    }
    ?>
    </table>
</div>
<p>Each use-case requires a project to be defined, budgeted, agreed with IT, implemented, and evaluated. The overall progress towards 
the digital objects is visualized above. Plants are represented by rows, use-cases by columns. Color coding in the header relates to stages and technical areas.
The first columns are the <i>conventional</i> usecases of digitalization (stage computerization) in production e.g. ERP, MES, WMS but 
also the use of wide spread devices such as scanners. The following columns
are <i>new</i> usecases based on technologies such as IIoT, wearable computers, and other technologies that are summerized under I4.0.</p>

<p>Mark finalized implementations in green, ongoing projects in light green, planned projects in yellow, 
and applicable (mendatory) yet unadressed usecases in red. White is used if usecases are not applicable to the plant order type. Grey marks discarded  usecases that have been evluated by plant with the decision to not implement.</p>