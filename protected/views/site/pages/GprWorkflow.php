<?php
Yii::app()->ytk->register('mermaid');
?>
<h1>GPR Workflow</h1>

<p>
This page sketches the dataflow used to link Progrid with GPR source data.
The workflow is orchestrated by ProGrids CLI interface yiic.
</p>
<p>
We support two main workflows: The gprraw data are a almost plain copy of the source data in SharePoint.
All data points are available on monthly base. Secondly, full data is dumped to json files. The data import
aggregates these data into yearly figures for usage e.g. in Site Charter.</p>


<div class="mermaid">
graph TD;
subgraph SharePoint
    ppr[List PPR];
    exrates[List ExRates];
    core[List CORE imported];
end
subgraph file system
    json[gprYEAR.json]
    json2[core.json]
end
subgraph MySQL
    subgraph pmproject
        db[(ProGrid: mysql::progrid::PlantKpi)];
    end
    subgraph gprraw
        db2[(ProGrid: mysql::gprraw)];
    end
end
subgraph consumer
    user[User];
    tmo[Amplify-TMO];
end
    ppr-- yiic::loadRawgpr -->db2;
    core-- yiic::coreCbi2Json -->json2;
    ppr-- yiic::sp2Json -->json;
    json-- yiic::jsonImport -->db;
    json2-- yiic::jsonImport -->db;
    db-- yiic::computeKpi -->db;
    exrates-- yiic::updateExRates -->db;
    db-- xlsx download Projects -->user;
    db-- transfer -->tmo;
</div>

<h2>Regular jobs</h2>
To keep the GPR dump updated with the GPR database, 
monthly data dumps are executed, usually after the GPR data have been released by controller.
The update includes
<li>Loading ExRates (yiic updateExrates)</li>
<li>Running the import workflow Sp2Json for PPR/CORE (for current year)</li>
<li>yiic::jsonImport (for the generated JSON files)</li>
<li>Update ProGrids computed Kpi (especially for Site Assessment) with yiic::KpiCompute</li>
<li>Loading GPR raw data for current and last month (yiic::LoadGprraw)</li>