<?php 

/** This class a simple attempt to implement a template replacement engine based on pure PHP and own code that
 *  loads the GEA Corporate Design PPTX and replaces textblocks in a very simple yet efficient way
 *  In our initial version we do not support formatting.
 */

class TinyPowerPointTemplate {

    public $filename = 'geacd_pt.pptx';
    public $outputfile = '_temp.pptx';

    public $slideRange = NULL;        // array defining which slides shall be edited; if NULL, all slides are edited

    // define the mapping for the content to be exchanged by the function
    public $mapping = [];

    public function run_all() {
        // create a copy of the template as next steps will cause changes to the file
        copy($this->filename, $this->outputfile);

        $zip = new ZipArchive;
        $zip->open($this->outputfile);

        // echo $zip->getFromName('ppt/slides/slide2.xml');
        $idx = 0;
        while (true) {
            $idx++;

            $zfilename = "ppt/slides/slide$idx.xml";
            // get the XML file with the content of the slide
            // skip if file does not exist or is not on ower todo list
            $slide = $zip->getFromName($zfilename);

            if ($slide == false)
                break;

            // check if we want to process this slide
            if (is_array($this->slideRange) && in_array($idx, $this->slideRange) == false)
                continue;

            // modify the slide. We use a really simple search-and-replace system to
            // loookup the marker {{MARKER}} and replace them what we find in the array mapping
            foreach ($this->mapping as $key => $value) {
                // purify the value before writing it into xml
                $slide = str_replace('{{'.$key.'}}', htmlspecialchars($value, ENT_XML1, 'UTF-8'), $slide);
            }

            // overwrite the slide object within the pptx archive file
            $zip->addFromString($zfilename, $slide);
            // step to the nex slide
        }

        // close the archive
        $zip->close();
    }

}