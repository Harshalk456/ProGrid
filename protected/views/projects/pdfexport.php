<?php
/* @var $this ProjectsController */
/* @var $model Projects */

$this->breadcrumbs = array(
	'Projects' => ['index'],
    $model->name => array('view', 'id' => $model->id),
    'PDF Export'
);

$this->getMenu($model);

// load plugin required for this page
Yii::app()->ytk->register('jspdf');
Yii::app()->ytk->register('mermaid');
?>

<h1><?php echo Pmp::getModelIconImg($this)." PDF-Export for $model->name"; ?></h1>

<p>Generate a project brief and compile all data for project <?php echo "$model->id $model->name";?> as pdf report.</p>
<div class="alert alert-block"><b>Remark</b>: The Gantt Chart generation does not properly work in the PDF 
Report using Microsoft Edge Browser and with Chrome; it works properly with FireFox. Moreover, the quality 
of the chart is better is the browser is in full-screen mode.</div>

<button class="btn btn-progrid-primary" id="download">Download PDF</button>

<?php require_once('protected/extensions/phpqrcode/phpqrcode.php'); 
    // this function is currently deactivated

    // create a QR code for the URL of the project
    $qr = Yii::app()->createAbsoluteUrl('projects/view', ['id' => $model->id, 'layout' => 'fullscreen']);

    // generate QR code to base64 (rather than directly into an image)
    ob_start();
    // the optional parameter QR_ECLEVEL, 4, 1 control ECC redundancy, image size, and image board, respectively.
    QRCode::png($qr, null, QR_ECLEVEL_L, 4, 1);
    $imageString = "data://application/octet-stream;base64,".base64_encode( ob_get_contents() );
    ob_end_clean();
?>

<div class="mermaid" id="gantt" style="visibility: hidden;">
gantt

dateFormat  YYYY-MM-DD
section Duration
<?php echo "Start: $model->start_date, $model->end_date\n"; ?>
section Milestones
<?php
	$dp = new CActiveDataProvider('ProjectsMilestones', array(
		'criteria' => array('condition' => 'project_id='.$model->id,
		'order' => 'target ASC',
	)));	
	$ms = $dp->getData();
	foreach ($ms as $m) {
		// we use a regex replacement to remove linebreaks from the string deliverables as mermaid cannot handle linebreaks
		// we also replace the following special characters ":" ","
		$deliverable = preg_replace( "/\r|\n|:|,|;/", " ", $m->deliverables );
		if (strlen($deliverable) > 50)
			$deliverable = substr($deliverable, 0, 50)." ...";	// truncate the string to max of 50 characters
		echo $deliverable.": ".($m->status==1?'done,':'crit,')." $m->target, 3d\n";
	}
?>
</div>

<canvas id="ganttctx" width="1280" height="640" style="visibility: hidden;"></canvas>
<script type="text/javascript" src="css/umd.js"></script>
<script>
var imgData2;
window.addEventListener('load', function () {
    var svg = document.getElementById('gantt').innerHTML;

    if (svg)
        svg = svg.replace(/\r?\n|\r/g, '').trim();

    var canvas = document.getElementById('ganttctx');
    const ctx = canvas.getContext('2d')
    c = canvg.Canvg.fromString(ctx, svg);
    c.start()
    imgData2 = canvas.toDataURL('image/png');
})
</script>

<script>
    var imageString="<?php echo $imageString; ?>"

$('#download').on("click", function() {
    // create a project brief using jsPDF library
    // render most of the datafields into a pdf document. Not very pretty but informative.

    var doc = new jsPDF('l'); // create page in "l" (landscape) format

    // minor GEA CD: Logo and page background
    var img = new Image();
    img.src = 'css/gea_logo.png';
    doc.addImage(img, 'PNG', 224, 4, 55, 10.46); 
    
    var img2 = new Image();
    img2.src = 'css/gea_background.png';
    doc.addImage(img2, 'PNG', 220, 0, 297-220, 210); 

//////////////////////
// START DEV HELPER:  create a grid and guidelines for placing textfields
    // doc.setDrawColor(200,200,200)     // color: light grey for the lines
    // for (i=0; i<210; i+=10) {
    //     doc.line(0,i,297,i)
    // }
    // for (i=0; i<298; i+=10) {
    //     doc.line(i,0,i,210)
    // }

    // doc.setDrawColor(200,200,200)     // color: light grey for the lines
    // for (i=0; i<210; i+=10) {
    //     doc.line(0,i,297,i)
    // }
    // for (i=0; i<298; i+=10) {
    //     doc.line(i,0,i,210)
    // }
    // // create major placeholders for content
    // doc.setDrawColor(0,0,0)         // deep black

    // doc.roundedRect(10,4,297-20,210-19,0,0)    // debuging frame around the paintable area
    // doc.roundedRect(10,4,297-20,15,0,0)    // debuging frame around the header area
    // doc.roundedRect(10,30,297-20,210-19,0,0)    // debuging frame around the content area
    // doc.roundedRect(10,210-19,297-20,15,0,0)    // debuging frame around the footer area

//    doc.roundedRect(10,25,297-20, 25,0,0)    // debuging frame around the paintable region
// END OF HELPER LINES
//////////////////////

    // according to Jens/OpEx the following content shall be placed on the file
    // 1) General Header: Performace Project Report (1 line)
    // 2) Project master data: Plane, Country, Division | Project Title | Main Timeline (3 lines)
    // 3) Cost block: Savings, Inventory, Invest (3 lines)
    // 4) Project outline: Initial Situation, Approach, Objectives (three columns, possibly clipped)
    // 5) Gantt Chart (if possible, copied from a canvas object) (2/3 in width)
    // 6) Project Status: DoI, Status "ontrack, delayed",  and classification ()
    // 7) footer 

    // second page (if implemented)
    // Comments (e.g. from Cost Calculation)



    // create header of the report (1)
    doc.setTextColor(0,150,220)     // color: GEA CD-blue
    doc.setFontSize(20)             // default header font size from GEA slides
    doc.text('ProGrid Project Status Report', 10, 10)

    // (2) master data
    doc.setDrawColor(178,178,178)         // GEA light grey
    doc.roundedRect(10,25,160,30,0,0)  // have visual fields to group data
    doc.setFontSize(14)
    doc.setTextColor(70,80,85)      // color: GEA CD-dark grey (for text)
    doc.text('<?php echo "Plant: ".$model->plant->name.", ".$model->plant->country.", ".$model->plant->divisionname;?>', 10, 30)
    doc.text('<?php echo "Title: ".$model->name;?>', 10, 40)
    doc.text('<?php echo "Start: $model->start_date | End: $model->end_date | Update: $model->change_date";?>',10,50)


    // create body with KPI
    doc.roundedRect(180,25,297-180-10,30,0,0)  // have visual fields to group data
    doc.text('<?php echo "Cost reduction target: $model->cost_target € | actual: $model->cost_actual €";?>',180,30)
    doc.text('<?php echo "Investment planned: $model->invest_planned € | realized: $model->invest_realized €";?>',180,50)

    // (6) Project status linemermaid
    doc.roundedRect(10,60,297-20,10,0,0)  // have visual fields to group data
    <?php $s=""; foreach ($model->tags as $t) { $s.=" $t->tag, "; }  echo "var tags='$s';"?>
    doc.text('Tags: '+tags, 10, 65)
    doc.text('Status', 180, 65)
    doc.text('<?php echo "Status: "; if ($model->status==1) echo "On Track"; else if ($model->status==2) echo "Behind Schedule"; else if ($model->status==3) echo "action needed";?>',180, 65)
    doc.text('<?php echo "DoI: ".$model->doi;?>',265, 65)
//    doc.text('<?php echo "TAGS to be filled here";?>', 10, 0)

    // (4) Project outline box
    doc.roundedRect(10,75,297-20,60,0,0)  // have visual fields to group data
    doc.setTextColor(0,150,220)     // color: GEA CD-blue
    doc.text('Initial Situation',10,80)
    doc.text('Approach',100,80)
    doc.text('Objectives',190,80)
    // write some more headlines
    doc.text('Notes',170,150)
    doc.text('Gantt Chart',10,150)
    doc.text('Status',180, 65)
    doc.text('DoI',265,65)
    doc.text('Tags',10,65)
    doc.text('Cost reduction',180,30)
    // doc.text('Inventory reduction',180,40)
    doc.text('Investment',180,50)
    doc.text('Plant',10,30)
    doc.text('Title',10,40)
    doc.text('Start',10,50)

    doc.setTextColor(70,80,85)      // color: GEA CD-dark grey (for text)
    doc.setFontSize(10)

    // print the three main textblocks with project description
    <?php $txt=json_encode($model->desc_initial); echo "var reportTitle={$txt};"?>
    var splitTitle = doc.splitTextToSize(reportTitle, 80);
    doc.text(10, 90, splitTitle.slice(0,12)) //.clip();
    // doc.cell(10, 90, 80, 40, splitTitle, 5, 'left')

    <?php $txt=json_encode($model->desc_approach); echo "var reportTitle={$txt};"?>
    var splitTitle = doc.splitTextToSize(reportTitle, 80);
    doc.text(100, 90, splitTitle.slice(0,12));
    <?php $txt=json_encode($model->desc_objectives); echo "var reportTitle={$txt};"?>
    var splitTitle = doc.splitTextToSize(reportTitle, 80);
    doc.text(190, 90, splitTitle.slice(0,12));

    // (5) extract the gantt chart
    doc.roundedRect(10, 145, 150, 50, 0, 0)
    // the following code does not work at all but it might be a conceptual approach to insert the gantt chart
    // into the pdf document
    if (false) {
        var svg = document.getElementById('gantt').innerHTML;

        if (svg)
            svg = svg.replace(/\r?\n|\r/g, '').trim();

        var mysvgimage = svg2img();

        // doc.addSvg(svg, 10, 145, 150, 50)

        var canvas = document.createElement('canvas');
        var context = canvas.getContext('2d');

        context.clearRect(0, 0, canvas.width, canvas.height);
        canvg(canvas, svg);

        var imgData = canvas.toDataURL('image/png');

        // Generate PDF
        doc.addImage(imgData, 'PNG', 10, 145, 150, 50);
    }
    doc.addImage(imgData2, 'PNG', 10, 145, 150, 50);

    // notes
    doc.roundedRect(170, 145, 297-180, 50, 0, 0)
    <?php $txt=json_encode($model->notes); echo "var reportTitle={$txt};"?>
    var splitTitle = doc.splitTextToSize(reportTitle, 297-180);
    doc.text(170, 160, splitTitle.slice(0, 9));

    // create the footer for the report
    // print the URL to the project as QR Code
    var img3 = new Image();
    img3.src = imageString;

    // (7) footer text
    var d = new Date();
    doc.text('Project OnePager generated with ProGrid on '+d.getDate()+'.'+(d.getMonth()+1)+'.'+d.getFullYear()+' | Copyright © 2020-2024 by Andreas Pott | Global Production | GEA Group AG.',10,205)

    // write pdf file
    doc.save('project.pdf')
});
</script>
