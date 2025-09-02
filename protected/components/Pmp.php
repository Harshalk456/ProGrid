<?php

/**
 * General purpose helper functions for the project. Both for data and markup
 */
class Pmp 
{
    // these constants control the default settings in numerous views. Although we can 
    // determine the current year automatically, the change is made manually, as it is a
    // decision when the official view is steps forward to the next year
    public const currentYear = 2025;
    public const lastYear = self::currentYear-1;
    public const nextYear = self::currentYear+1;

    // GEA settings concerning programs, preselections, and topic grouping not worthwhile to modell in the database
    public const OTrolloutUsecases = [108, 109, 111, 134, 136, 138, 139, 144, 176, 177, 178, 179];

    // we can place functions as static class members below

    /** render s small trafficlight (by default in vertical mode)
     * @lights is a string which can contained any one or more the letters [ryg] for 
     * red, yellow, green
     * to determine which lights are active
     */
    static public function trafficLights(string $lights="r", bool $horizontal=true)
    {
        $result = '<span class="badge">';
        if (strpos($lights, 'r')!==false)
            $result.=CHtml::tag('span', ['class' => 'badge badge-important'], '&nbsp;');
        else
            $result.=CHtml::tag('span', ['class' => 'badge'], '&nbsp;');
        if (strpos($lights, 'y')!==false)
            $result.=CHtml::tag('span', ['class' => 'badge badge-warning'], '&nbsp;');
        else
            $result.=CHtml::tag('span', ['class' => 'badge'], '&nbsp;');
        if (strpos($lights, 'g')!==false)
            $result.=CHtml::tag('span', ['class' => 'badge badge-success'], '&nbsp;');
        else
            $result.=CHtml::tag('span', ['class' => 'badge'], '&nbsp;');
        $result.='</span>';
        return $result;
    }

    /** render an arrow to express status or trend. We use the same system as for the traffic lights
     *  to support simple exchange of functions calls
     */
    static public function trendArrow(string $lights="r")
    {
        $result = '';
        if (strpos($lights, 'r')!==false)
            $result.=CHtml::tag('strong', ['class' => 'lead gea-red'], '&#129095;');

        if (strpos($lights, 'y')!==false)
            $result.=CHtml::tag('strong', ['class' => 'lead gea-yellow'], '&#129094;');

        if (strpos($lights, 'g')!==false)
            $result.=CHtml::tag('strong', ['class' => 'lead gea-green'], '&#129093;');

        return $result;
    }

    /**
     * This function contains a small key-value store to allow for global valid constants that
     * are used as kind of magic numbers in scenarios where a well-designed solution of the problem
     * creates more overhead than benefit. 
     * Any use of this storage is somewhat bad-practise but is still favoured over a (much more) 
     * complicated implementation.
     * @param $key string: The name of the constant to return
     * @return the value of the global constant. If key does not exist null is returned.
     */
    static public function config(string $key) {
        $settings = [
            'plantNumberCorrection' => 1-10-1,  // this constant is define by the head of strategy to reflect the number of plants that share a single location.
                                              // the current value reflets that that Halle (DE) is counted as plant (as of 12.01.2022)
                                              // the -10 compensates for the FT hygiene plants with distinct company names
                                              // -1 compensates for the two Uzzano plants that are now one
        ];
        
        return $settings[$key] ?? null;
    }

    /**
     * Simple helper function that creates a properly formatted table listing key-value pairs in rows
     * @param $keyValues the array with key value pairs; both data types must be such that they render to string
     * @param $key Header for the first column
     * @param $value Header for the second column
     * @return string with the rendered table
     */
    static public function keyValueTable(array $keyValues, string $key="key", string $value="value") : string {
        $res = CHtml::openTag('table', ['class' => 'table table-striped table-view']);
        $res.= "\n<thead><tr><td><b>$key</b></td><td><b>$value</b></td></tr></thead>\n";
        foreach ($keyValues as $k => $v) {
            $res.="\t<tr>";
            $res.=CHtml::tag('td', [], $k);
            $res.=CHtml::tag('td', [], $v);
            $res.="<td>\n";
        }
        $res.= '</table>';
        return $res;
    }

    /**
    * This helper function largely supports generation of combinatoric filter buttons in one or more discrete categories
    * It renders a button group for each category with radio buttons.
    * @param $categoires a nested array of category with options fields
    * @param $settings the current section of values (the radio buttons). The keys of this array must match the keys of the $categories array. 
    *        If this field is omitted, the current value (selection) is not high lighted
    * @param $dropDown if set to true, options are shown as dropdown, by default options are side-by-side button groups
    * @param $baseUrl the string of the controller url to be called; defaults to the current view
    * @param $controller is a reference to the controller used to render the widget (using $this of the view-file), defaults to the current controller
    * 
    * Remark: this function is compatible to be used with 
    * - Plants::getDivisionsFilter
    * - to pass additional parameters to the url, one adds the parameter(s) to the $settings array and an empty array to categories
    * Typical usage with two categories (with default settings)
    * Pmp::createFilterButtons([
    *   'division' => ['all','MPS','LPT','FHT','RT','SFT','FT'], 
    *   'filter' => Plants::getDivisionsFilter(),       // as alternative to explicit values
    *   'type' => ['all','Productivity','Automation','Digitalization','Sustainability']
    *   'view => [],      // a silent parameter to pass a view parameter
    * ], ['division' => $division, 'type' => $type, 'view' => 'optionalViewParameter']);
    */
    static public function createFilterButtons($categories, $settings=null, $dropDown=false, $baseUrl=null, $controller=null, $seperator=true) {
        $controller = $controller ?? Yii::app()->controller;
        $baseUrl = $baseUrl ?? (Yii::app()->controller->route);

        $buttons = [];
        $sep = null;
        foreach ($categories as $catName => $catArray) {
            $block = [];
            if ($sep)
                $buttons[] = $sep;
            foreach ($catArray as $itemName => $itemValue) {
                if (array_is_list($catArray))
                    $line = ['label' => $itemValue];
                else 
                    $line = ['label' => $itemName];
                
                // disable this button if this is the current one
                if ($itemValue === ($settings[$catName] ?? "") ) 
                    $line['htmlOptions'] = ['class' => 'disabled'];
               
                // add the url with parameter passing
                if (is_array($baseUrl))
                    $line['url'] = $baseUrl;
                else
                    $line['url'] = [$baseUrl];
                    
                foreach ($categories as $c => $v) {
                    $line['url'][$c] = $settings[$c] ?? 'all';
                }
                $line['url'][$catName] = $itemValue;
                // insert the line in the button structure
                $block[] = $line;
            }
            if ($dropDown) {
                // in dropdown mode we render separate widget for each menu
                $buttons[] = ['label' => $catName, 'items' => $block];
                // render the widget only if there are buttons to render (and surpress silent parameter)
                if (count($catArray) > 0)
                    $controller->widget('bootstrap.widgets.TbButtonGroup', array(
                        'size' => 'small',
                        'type' => 'null',
                        'htmlOptions' => ['class' => 'filter-btn'],
                        'buttons' => $buttons,
                    )); 
                // then the button list resetted
                $buttons = [];
            } else {
                $buttons = array_merge($buttons, $block);
            }
            if ($seperator)
                $sep = ['label' => '', 'htmlOptions' => ['class' => 'invisible']];
        }
   
       // render the widget in non dropdown mode
       if ($dropDown != true) {
            $controller->widget('bootstrap.widgets.TbButtonGroup', array(
                'size' => 'small',
                'type' => 'null',
                'htmlOptions' => ['class' => 'filter-btn'],
                'buttons' => $buttons,
            )); 
        }
    }

    /**
     * Render a dropdown button list to select the project_Type (aka program)
     * @param $urlHelper is a callable object (closure, function) that returns an array with key-value pairs
     *        to configure the 'url' parameter of the buttons
     * @param $controller The CController derived class which is used to create the TbButtonGroup widget. If not
     *        configured, the code tries to receive a suitable controller instances from the application object.
     */
    static public function createProgramButtons($urlHelper, $controller=null) {
        $controller = $controller ?? Yii::app()->controller;
        $controller->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'small', 
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'Program', 'items' => [
                    ['label' => 'Productivity + FoF', 'url' => $urlHelper(['project_types' => '[1,2,3,4]'])],
                    ['label' => 'Productivity', 'url' => $urlHelper(['project_types' => '[1]'])],
                    ['label' => 'FoF', 'url' => $urlHelper(['project_types' => '[2,3,4]'])],
                    // the views currently using these buttons shall be explicitly restrictured to buttons selected
                    ['label' => 'Supply Chain', 'url' => $urlHelper(['project_types' => '[5]'])],
                    // ['label' => 'Engineering Excellence', 'url' => $urlHelper(['project_types' => '[6]'])],
                    ['label' => 'CCC', 'url' => $urlHelper(['project_types' => '[7]'])],
                    ['label' => 'COGS', 'url' => $urlHelper(['project_types' => '[9]'])],
                    ['label' => 'all Projects', 'url' => $urlHelper(['project_types' => null])],
                ]),
            ),
        ));    
    }

    /**
     * Return an array with the kpi_id of the saving targets that related to the 
     * ids of the $project_types. If $project types is an empty string or null, all
     * applicable saving kpis are returned.
     * 
     */
    static public function getSavingKpiFromProgram($project_types) {
        $saving_kpis = [];
        if (is_array($project_types)) {
            if (in_array(1, $project_types ?? [1]))
                $saving_kpis[] = Kpi::saving_target;
            if (count(array_intersect([2,3,4], $project_types ?? [2,3,4])) > 0)
                $saving_kpis[] = Kpi::fof_target;
            if (in_array(9, $project_types ?? [9]))
                $saving_kpis[] = Kpi::cogs_target;
        } else
            $saving_kpis = [Kpi::saving_target, Kpi::fof_target];
        return $saving_kpis;        
    }

    /**
     * Return an array with the kpi_id of the saving targets that related to the 
     * ids of the $project_types. If $project types is an empty string or null, all
     * applicable saving kpis are returned.
     * 
     */
    static public function getSavingAchievementKpiFromProgram($project_types) {
        $achievement_kpis = [];
        if (is_array($project_types)) {
            if (in_array(1, $project_types ?? [1,2,3,4]))
                $achievement_kpis[] = Kpi::savings_achievement;
            if (in_array(9, $project_types ?? [9]))
                $achievement_kpis[] = Kpi::cogs_achievement;
        } else
            $achievement_kpis = [Kpi::savings_achievement];
        return $achievement_kpis;        
    }

   	/** 
	 * for displaying roles and saving it into the database, the array is
	 * encoded into a string object
	 */
	static public function getSqlJson($value) : string
	{
		if (is_array($value))
			return json_encode($value);
		else if (is_string($value))	
			return $value;
		else 
			return "[]";
    }

    /** 
     * Helper function for creating forms with the typeahead (autocompletion) behaviour.
     * Use this function e.g. to customize the generation of textfields in _form.php views.
     * This functions uses the textFieldRow function form CForm to generate the html input tag.
     * @param $form is a reference to the $form 
     * @param $model is an instance of CActiveRecord allowing us to derive the class and record instance
     * @param $attribute is the name of the attribute for which the options shall be generate
     * @param $htmlOptions are populated with the setting for creating the typeahead. It is passed 
     *        to the underlying textFieldRow function.
     * @return html code of the generated control, usually to be used with an echo call.
     */
    static public function createTypeahead($form, CActiveRecord $model, string $attribute, array $htmlOptions = []) : string {
        // use this options for the textField if no options are passed
        $options = array_keys(CHtml::listData($model::model()->findAll(), $attribute, $attribute));
        // the options must be strings (not numbers, so we explicitly convert string if needed)
        foreach ($options as $key => $value) {
            if (is_numeric($value))
                $options[$key] = (string)$value;
        }
        // populate the default settings
        $defaultOptions = [
            'class' => 'span12', 
            'data-provide' => 'typeahead', 
            'data-items' => '8', 
            'autocomplete' => 'off', 
            'data-source' => json_encode($options),
        ];
        // overwrite default options with custom options where desired
        $options = array_merge($defaultOptions, $htmlOptions);
		return $form->textFieldRow($model, $attribute, $options); 
    }
    
    /**
     * This function is symmetric to the getSqlJson and can be used in
     * afterFind() to deserialize the json data into an array
     */
    static public function setSqlJson($value) {
        if (is_string($value)) {
            // handle single value without json encoding (legacy settings)
            if (substr($value, 0, 1) != '[') {
                $value = [ $value ];
            }
            else 
                $value = json_decode($value);
        }
        // no role is possible but must be represented with an empty array
        if ($value == null)
            $value = [];
        return $value;
    }

    /**
     * Helper function to deliver a text file as download from the browser
     * @param $filename the offered filename
     * @param $data the string containing the data to be downloaded
     * @param $mimeType defaults to text/html but can be e.g. application/json for providing json files
     */
    static public function downloadHelper($filename, $data, $mimeType="text/html") {
        $fh = fopen('php://memory', 'wb');
        if ($fh) {

            fwrite($fh, $data);

            $size = ftell($fh);

            header("Content-type: $mimeType");
            header('Content-Disposition: attachment; filename="'.$filename.'"');
            header('Last-Modified: ' . gmdate('D, d M Y H:i:s \G\M\T' , time() ));
            header('Content-Length: '.$size);

            while( ob_get_level() ) {
                ob_end_clean();
            }
            fseek($fh,0);
            fpassthru( $fh );

            fclose($fh);
        }
    }

    /** return the local path of the plants (entities) icon file (if it exists) 
     * the function returns an empty string if the icon does not exist
     * Remark on mapping icons to entities. Accorind to communication with GEA brand stewards on 5.3.2024 there is no official
     * mapping between icons and factories (only between products and icons as well as target markets and icons.) Therefore, the
     * mapping below represents the definition made by digi@gp team. 
    */
    static public function getPlantsIcon(int $plants_id) : string {
        $icons = [
            0 => 'images/icons/Factory_RGB_VB.svg', // the default items
            1 => 'images/icons/Dairy-Processing-Nutritional-Formula_sRGB_VB.svg', // Ahaus
            2 => 'images/icons/Food-Pasta_sRGB_VB.svg', // Uzzano-Stiavelli
            3 => 'images/icons/Food-Poultry-Meat-Seafood-Homestyle-Coated-Products_sRGB_VB.svg', // Bakel
            4 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS: Banaglore-SEP
            5 => 'images/icons/Process cooling _ refrigeration for diverse applications_sRGB_VB.svg', // Berlin
            6 => 'images/icons/BU-ValvesandPumps-Pump_sRGB_VB.svg', // Bodenheim
            7 => 'images/icons/Dairy-Farming_sRGB_VB.svg', // Bönen
            8 => 'images/icons/BU-ValvesandPumps_sRGB_VB.svg', // Büchen
            11 => 'images/icons/Food-Bakery-Crackers_sRGB_VB.svg', // Colognola
            12 => 'images/icons/Gas-compression-expertise-for-oil-gas-and-power-applications_sRGB_VB.svg', // Den Bosch
            15 => 'images/icons/Dairy-Farming-tractor-trailer_sRGB_VB.svg', // Drummondville
            16 => 'images/icons/Pharma-Healthcare-Medical-Packaging_sRGB_VB.svg', // Eastleigh
            18 => 'images/icons/Dairy-Processing-Milk-Cream_sRGB_VB.svg', // Galesville
            19 => 'images/icons/Food-Pasta_sRGB_VB.svg', // Galliera Veneta
            20 => 'images/icons/Pharma-Healthcare-Solid-Dosage_sRGB_VB.svg', // Halle
            21 => 'images/icons/Dairy-Processing-Milk-Powders_sRGB_VB.svg', // Hamilton Avapacc, milk powder
            22 => 'images/icons/Dairy-Farming_sRGB_VB.svg', // Hamilton-Milfos
            24 => 'images/icons/Pharma-Healthcare-Liquid-Dosage_sRGB_VB.svg', // Hürth
            26 => 'images/icons/Dairy-Processing-Milk-Fat-Products_sRGB_VB.svg', // Kempten
            27 => 'images/icons/SFT-Aspectic-Valves_sRGB_VB.svg', // Kirchberg
            28 => 'images/icons/Beverage_sRGB_VB.svg', // Kitzingen
            31 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Koszalin
            34 => 'images/icons/Environment-Industrial-Effluent-Paper-Industry_sRGB_VB.svg', // Manfredonia
            36 => 'images/icons/BU-Separators-Decanter_sRGB_VB.svg', // Niederahr
            37 => 'images/icons/BU-Separators_sRGB_VB.svg', // Oelde
            38 => 'images/icons/BU-Separators_sRGB_VB.svg', // Oelde
            39 => 'images/icons/BU-Homogenizers_sRGB_VB.svg', // Parma
            40 => 'images/icons/Food-Pasta_sRGB_VB.svg', // Uzzano
            41 => 'images/icons/Dairy-Processing-Cheese_sRGB_VB.svg', // Beinette
            42 => 'images/icons/BU-ValvesandPumps_sRGB_VB.svg', // Prenzlau
            44 => 'images/icons/Food-Ready-Meals_sRGB_VB.svg', // Richmond
            45 => 'images/icons/Beverage-Juices-Concentrates-Fruit-Juices-Nectars_sRGB_VB.svg', // Sala Baganza
            50 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Suzhou-VP
            52 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Tianjin SFT
            53 => 'images/icons/Food-Bakery-Cookies_sRGB_VB.svg', // Torrebelvicino
            55 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Vadodara-FHT
            56 => 'images/icons/Refrigeration-Heating-isolation-mode_sRGB_VB.svg', // Wallau 
            57 => 'images/icons/Refrigeration-Heating-isolation-mode_sRGB_VB.svg', // Weert
            59 => 'images/icons/CRM-Opportunity-Closing_sRGB_VB.svg', // Wommelgem
            60 => 'images/icons/Refrigeration-Heating-Oil-Gas_sRGB_VB.svg', // York
            63 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Bangalore-VP
            64 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Suzhou-FHT
            65 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Suzhou-LPT
            66 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Tianjin-PEM
            67 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Tianjin-FT
            68 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // general MPS Vadodara-LPT
            69 => 'images/icons/Process cooling _ refrigeration for diverse applications_sRGB_VB.svg', // Halle, DE
            70 => 'images/icons/FT-earth_sRGB_VB.svg', // GEA
            71 => 'images/icons/BU-Separators_sRGB_VB.svg',   // SFT
            72 => 'images/icons/Food_sRGB_VB.svg',    // FHT
            73 => 'images/icons/Refrigeration-Heating_sRGB_VB.svg', // HRT
            74 => 'images/icons/Beverage_sRGB_VB.svg', // LPT
            75 => 'images/icons/Dairy-Farming_sRGB_VB.svg', // FT
            76 => 'images/icons/BU-Separators_sRGB_VB.svg', // BU-Sep
            77 => 'images/icons/BU-Homogenizers_sRGB_VB.svg', // BU Hom
            78 => 'images/icons/BU-ValvesandPumps_sRGB_VB.svg', // BU Valves and Pumps
            79 => 'images/icons/Dairy-Processing-Nutritional-Formula_sRGB_VB.svg', // BU Liquid & Filling
            82 => 'images/icons/Chemicals-Emission-Control-Gas-Cleaning-For-Iron-Steel-Industry_sRGB_VB.svg', // BU LPT-Execution
            83 => 'images/icons/Food-Pasta_sRGB_VB.svg', // BU Pasta, Extrusion, Milling
            84 => 'images/icons/Food-Bakery_sRGB_VB.svg', // BU Bakery
            85 => 'images/icons/Dairy-Processing-Milk-Fat-Products_sRGB_VB.svg', // BU Slicing and Packaging
            86 => 'images/icons/Food-Poultry-Meat-Seafood-Homestyle-Coated-Products_sRGB_VB.svg', // Bakel
            87 => 'images/icons/Food-Ready-Meals_sRGB_VB.svg', // BU Frozen Food
            88 => 'images/icons/Pharma_sRGB_VB.svg', // BU Farma, Healthcare
            89 => 'images/icons/Refrigeration-Heating_sRGB_VB.svg', // BU HRT-Components
            91 => 'images/icons/Refrigeration-Heating_sRGB_VB.svg', // BU HRT-Skids
            92 => 'images/icons/Dairy-Farming_sRGB_VB.svg', // BU FT
            98 => 'images/icons/FT-Kanister_sRGB_VB.svg', // BU FT Hygiene
            99 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            100 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            101 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            102 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            103 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            104 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            105 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            106 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            107 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            108 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            109 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            110 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
            111 => 'images/icons/FT-Kanister_sRGB_VB.svg', // Hygiene plants
        ];
        return $icons[$plants_id] ?? $icons[0];
    }

    static public function getPlantsIconImg(int $plants_id, $htmlOptions = []) {
        $htmlOptions['src'] = self::getPlantsIcon($plants_id);
        $htmlOptions['width'] = $htmlOptions['width'] ?? 32;
        $htmpOptions['height'] = $htmpOptions['height'] ?? 32;
        if ($htmlOptions['src'] != "")
            return CHtml::tag('img', $htmlOptions, '');
        return "";
    }

    /** return the local path of the model (entities) icon file (if it exists) 
     * the function returns an standard icon if the entry does not exists
    */
    static public function getModelIcon($controller) : string {
        $icons = [
            'default' => 'images/icons/Factory_RGB_VB.svg', // the default icon
            'Implementations' => 'images/icons/General-Calendar-symbol_sRGB_VB.svg',
            'ItTools' => 'images/icons/General-Tools_sRGB_VB.svg',
            'Kpi' => 'images/icons/Investor-relations-revenue_sRGB_VB.svg',
            'MachinesIIoT' => 'images/icons/Technology-Digitalization_sRGB_VB.svg',
            'Machines' => 'images/icons/Technology-Machine_sRGB_VB.svg',
            'Plants' => 'images/icons/FT-earth_sRGB_VB.svg',
            'PlantKpi' => 'images/icons/CRM-Overview-Sales-Dashboard_Overview-page_sRGB_VB.svg',
            'PlantsContacts' => 'images/icons/Icons_Infosec_SocialEngineering.svg',
            'Projects' => 'images/icons/NHB-Beitrag-Umweltziele_sRGB_VB.svg',
            'ProjectsMilestones' => 'images/icons/General-Mountain-with-flag-on-top_sRGB_VB.svg',
            'ProjectsTags' => 'images/icons/web-checkbox-checked_icon_sRGB_VB.svg',
            'Usecases' => 'images/icons/Technology-Digitalization_sRGB_VB.svg',
            'User' => 'images/icons/Investor-relations-employee_sRGB_VB.svg',
            'Userpolicies' => 'images/icons/General-law-directive_sRGB_VB.svg',
            'Products' => 'images/icons/NHB-Compliance-OT-Produktionssicherheit_sRGB_VB.svg',            
        ];
        if ($controller instanceof CController)
            $model = ucfirst($controller->id); // the id of the controller seems to be the model name
        else if (is_string($controller))
            $model = $controller;
        else
            return $icons['default'];

        return $icons[$model] ?? $icons['default'];
    }

    static public function getModelIconImg($model, $htmlOptions = []) {
        $htmlOptions['src'] = self::getModelIcon($model);
        $htmlOptions['width'] = $htmlOptions['width'] ?? 32;
        $htmpOptions['height'] = $htmpOptions['height'] ?? 32;
        if ($htmlOptions['src'] != "")
            return CHtml::tag('img', $htmlOptions, '');
        return "";
    }

    static public function getFavoriteIcon(bool $fav) {
        $htmlOptions['src'] = 'images/icons/General-heart_sRGB_VB.svg';
        $htmlOptions['width'] = $htmlOptions['width'] ?? 32;
        $htmpOptions['height'] = $htmpOptions['height'] ?? 32;
        if (!$fav)
            $htmlOptions['style'] = 'opacity:0.2';
        return CHtml::tag('img', $htmlOptions, '');
    }

    // define the standard settings for the markdown editor easyMDE
    // if we like, we could configure here also the visuals of the editor
	static public function createMdeTemplate() : string {
		return json_encode([
			'showIcons' => ["code", "table"],		// add pre defined but yet invisible buttons
			'hideIcons' => ["guide", "table", "ordered-list", "side-by-side", "fullscreen"],
		]);
    }

    static public function onBegin() {
        Yii::log("Custom Event Handler for onBeginRequest started", "info");
    }
}

/** 
 * A simple helper class that makes in easy to determine computation times
 * with a stopWatch logic. The class is implemented as a Singleton and basiclly
 * allows to determine and format the time between start and loop calls
 */
class StopWatch {
    private static $THIS = null;

    private $start = null;

    static function getInstance() {
        if (self::$THIS == null)
            self::$THIS = new self;
        return self::$THIS;
    }

    public function start() {
        $this->start = hrtime(true);
    }

    public function loop($format = null) {
        if ($format == 'ms')
            return number_format( (hrtime(true) - $this->start) / 1e6 );
        if ($format == 's')
            return number_format( (hrtime(true) - $this->start) / 1e9, 3 );

        return number_format( (hrtime(true) - $this->start), 0 );
    }
}