<?php

/**
 * PlantKpiService class
 * 
 * Service class for all PlantKpiService related operations
 * The main purpose of this class is to compute KPIs from other KPIs.
 * The class implements the 10 point scoring system for SAS Kpis as well as 
 * formulas that were derived for GPR KPI definition
 */
class PlantKpiService
{
    /**
     * define the computational scheme through a table. The key value defines the kpi_id of the computed kpi, the 
     * value array defines what is done to do the computation.
     * we have two steps in this process, firstly the computation and secondly the mapping
     * for the computation the following options are supported
     * - if field 'callback' exists and is a class method name: call this function to commpute the respecitve KPI
     * - if field 'expression' exists and is a string with a php expression: Use the expression to compute the 
     *   KPIs, where name matching is used for loading source data for KPI from the table PlantKpi
     * - if field src_kpi_id exisits, it is expected to be an array of kpi_ids that is handled as follows
     *   - empty (skip the processing)
     *   - one kpi_id: load this value and apply the linear mapping from range
     *   - two kpi_id: load both values (if they match in plant and year) divide the first by the second 
     *     and apply the linear mapping on this ratio
     *   - more than to entries: ignore (as empty)
     * 
     * The second steps maps the computation results to scoring. 
     * The field 'range' defines a linear interpolation for mapping absolute value to score 1..10. 
     * It is clipped to 1 and 10, respectively, if the computed value is over the score.
     * Within the range, scoreas are always downrounded to full numbers.
     * 
     * If 'range' is omitted then the result of the computation is written to the target kpi without transformation.
     */
    protected $interpolation = [
        // we can also compute KPIs without scoring, if we provide an expression but drop the range field 
        191 => ['expression' => '$result = $KFAHc_ThAt + $KFAHe_Vaca + $KFAHe_Sick + $KFAHe_Boro + $KFAHe_Over + $KFAHe_Hire;'],
        184 => ['expression' => '$result = $booked_internal_hours/$Attend_h;'],
        // compute the SAS related scores
        163 => ['src_kpi_id' => [139,209],              'range' => [0.1, 1.0]],
        164 => ['src_kpi_id' => [139,138],              'range' => [0.1, 1.0]],
        165 => ['src_kpi_id' => [158],                  'range' => [10, 100]],
        166 => ['src_kpi_id' => [184],                  'range' => [0.28, 1.0]],  // <-- perf. Efficiency 
        167 => ['src_kpi_id' => [134,207],              'range' => [1.18, 1.0]],  // changed scale to values >1 to rank CCC which are above target costs
        168 => ['src_kpi_id' => [137],                  'range' => [190, 10]],
        169 => ['src_kpi_id' => [155,186],              'range' => [0.0, 0.45]],
        170 => ['src_kpi_id' => [187,188],              'range' => [0.0, 0.45]],
        171 => ['src_kpi_id' => [152,190],              'range' => [0.09, 0.00]],
        172 => ['src_kpi_id' => [153,190],              'range' => [0.09, 0.0]],
        173 => ['callback' => 'computeOrgaExcellence',  'range' => [0.2, 1.0]],   // savings Doi5 / target    (considered to change range to 0.2,1.2)
        174 => ['src_kpi_id' => [Kpi::lean_score],      'range' => [1, 10]],
        175 => ['callback' => 'computeShareIndirect',   'range' => [0.50, 0.05]], // changed to percent [0.50, 0.05]
        176 => ['expression' => '$result = ($KFAHe_Boro + $KFAHe_Over + $KFAHe_Hire + $KFPHe_Outs) / ($Attend_h + $KFPHe_Outs);', 'range' => [-0.20, 0.52]],
        177 => ['src_kpi_id' => [179,183],              'range' => [-0.10, -0.01]],
        178 => ['src_kpi_id' => [192,191],              'range' => [45.0/1e6 , 0]], // as LDFR is normalized to 1 Mio, we need to scape the ratio be 1e-6
    ];

    /**
     * The function analyzes the string expression which must be valid formula written according to 
     * php language rules and extract all parameter expression on the right-hand-side of the 
     * assignment opertator
     * @return array with all variable names the function depends on. If no variables are found, the array is empty.
     */
    static private function getParams(string $expression) : array {
        // use regex to get all parameters
        $params = [];

        // find the position of the assignment operator; we are only searching for parameters behind this operator
        $offset = strpos($expression, '=');
        
        // the following regex extracts all regular php plain variables names in $params['var'] 
        // from $expression. Filtering is based on allows char for PHP vars:
        // must start with $ with a char or underscore, followed by any number of char, number or underscore
        // the end of the varname is defined by any char not in this set (char, number, underscore).
        // we use named subpattern (round brackets in the regex string) to extract the sought variable names
        preg_match_all('/(?P<var>\$(?P<varname>[a-zA-Z_][a-zA-Z_0-9]*))([^a-zA-Z0-9_])/', $expression, $params, PREG_PATTERN_ORDER,  $offset);

        // return only the requested list of variable names
        return $params['varname'];
    }

    /**
     * execute the computation given by expression. Substitute the key-value data from $params
     * and return the value of the evaluation
     * @param expression string the php expression to be evaluation
     * @param params key-value mapping variable names to their values
     * @param result, on success the commputed value
     * @return true, if computation was successful
     */
    static private function compute(string $expression, array $params, &$result) : bool {
        // check if we have all data for evaluation
        $undefined_vars = array_diff( self::getParams($expression), array_keys($params));
        // if there are variables in $expression that are not defined by $params we cannot compute
        if (count($undefined_vars) > 0) {
            return false;
        }

        // let php assign these values into local php varaibles
        extract($params);
        set_error_handler(function () {
            throw new Exception('Ach!');
        });
        try {
            eval('$result='.$expression);   // this might be not optimal: we prepend the expression with the assignment of the result
        }
        catch ( Exception $e) {
            // echo "Exception in code: e\n";
            restore_error_handler();
            return false;
        }
        restore_error_handler();
        return true;
    }

    /** analyze the given php expression to the required parameters can be loaded from the 
     *  ProGrid KPI database.
     *  @param $expression The php expression with the formula to compute
     *  @param $map [out] the array to be filled with the identified KPIs as kpi_id => shortname pairs
     *  @return the number of parameters without matching KPI, i.e. 0 if the expression is valid
     */
    private function analyzeKpiExpression($expression, array &$map) : int {
        // get all variables from the expression
        $kpi_names = self::getParams($expression);

        $misses = 0;
            
        // loop through all names
        foreach ($kpi_names as $kpi_name) {
            // does the KPI exist?
            $kpi = Kpi::model()->findByAttributes(['shortname' => $kpi_name]);
            if (isset($kpi)) {
                // add the value to the name value map
                $map[$kpi->id]=$kpi->shortname;
            }
            else
                $misses++;
        }
        return $misses;
    }

    // Compute or map score. If the interpolation tables perperly defines a score mapping,
    // the the scoring is applied. If no such entries can be found fir $kpi_id, we simply
    // return $value 
    private function rateScore(float $value, int $kpi_id) : float  {
        if (!isset($this->interpolation[$kpi_id]['range']))
            return $value;

        $min = $this->interpolation[$kpi_id]['range'][0];
        $max = $this->interpolation[$kpi_id]['range'][1];

        // normal case: the interval is "positive", i.e. more is better
        if ($max > $min) {
            if ($value <= $min)
                return 1;
            if ($value >= $max)
                return 10;
        } else if ($min > $max) {   // reversed case: less is better
            if ($value >= $min)
                return 1;
            if ($value <= $max)
                return 10;
        } else 
            return 1;   // min == max --> return a score of 1 as we would devide by zero
        // interpolate the value and round the floor score
        return floor(9*($value-$min)/($max-$min))+1;
    }

    /** compute a KPI from other KPIs based on a php expression
     * @param $value reference to the target value
     * @param $expression a string with a valid php formula that is used from the computation
     * @param $plants_id the plant for which the KPIs are loaded
     * @param $year the year for which the KPI are loaded from PlantsKpi
     * @param $month the which the data is loaded from PlantsKpi
     */
    public function computedKpi(&$value, string $expression, int $plants_id, int $year, int $month=0) {
        $myres = 0;
        
        // get all variables from the expression
        $kpi_names = self::getParams($expression);
        
        // try to load the parameters from ProGrids KPI database
        $progrid_values = [];
        // loop through all names
        foreach ($kpi_names as $kpi_name) {
            // does the KPI exist?
            $kpi = Kpi::model()->findByAttributes(['shortname' => $kpi_name]);
            if (isset($kpi)) {
                // echo "$kpi_name is available in the database. ID: $kpi->id | $kpi->name | $kpi->description \n";
                // load a value for the KPI for plants_id=7 and year 2020 (of cause this can be parameterizeed)
                $entry = PlantKpi::getKpiAggregation('sum', $kpi->id, $plants_id, $year, $month);
                // add the value to the name value map
                $progrid_values[$kpi_name] = $entry;
            }
            else
                echo "$kpi_name cannot be computed with KPIs in the database\n";
        }
        
        // use the computation function to substitute the loaded values into our custom formula
        if (self::compute($expression, $progrid_values, $value)) {
            // echo "Result from computed KPI '$expression' call is $value\n";
            return true;
        }
        else {
            // echo "Error in parameter passing for expression $expression \n";
            return false;
        }
    }

    /**
     * Compute KPIs from a string expression
     * @param $kpi_id The id of the KPI to be computed
     * @param $expression The php expression as string which is used to compute the KPIs
     */
    private function computeFromExpression($kpi_id, $expression) {
        $map = [];
        if ($this->analyzeKpiExpression($expression, $map) == 0) {
            // expression is valid can be applied
            echo "Kpi $kpi_id Cnt (kpi_id ".implode(", ",array_keys($map))."):";

            // determine which years and plants are relevant for the computation 
            // we only look through those plants and years for which the required KPI are present in the database
            $years = CHtml::listData(PlantKpi::model()->findAllByAttributes(['kpi_id' => array_keys($map)],
                ['distinct' => true]), 'year', 'year');
            $years = array_keys($years);
            $plants = CHtml::listData(PlantKpi::model()->findAllByAttributes(['kpi_id' => array_keys($map)],
                ['distinct' => true]), 'plants_id', 'plants_id');
            $plants = array_keys($plants);
        }
        else
        {
            // expression contains non extractable constants; no need to loop the years and plants
            echo "ERROR: Expression `$expression` for KPI-ID=$kpi_id is invalid.\n";
            return;
        }

        // we now have validated the expression and know which years/plants to travers
        $cnt = 0;
        foreach ($plants as $plants_id) {
            foreach ($years as $year) {
                $value = 0;
                if ($this->computedKpi($value, $expression, $plants_id, $year)) {
                    // interpolate or map the score
                    $score = $this->rateScore($value, $kpi_id);

                    // save result to database
                    if (!PlantKpi::setValue($kpi_id, $plants_id, $year, 0, $score)) {
                        echo "Failed to save KPI\n";
                    }
                    else $cnt++;            
                }
            }
        }
        echo " $cnt\n";
    }

    /**
     *  create or update an KPI with $kpi_id with computed score to be determined from $src_kpi
     *  The score is computed using the linear interpolation defined by the setScore() function
     */
    private function mapKpi(int $kpi_id, &$src_kpi) {
        $value = $this->rateScore($src_kpi->value, $kpi_id);
        if (!PlantKpi::setValue($kpi_id, $src_kpi->plants_id, $src_kpi->year, 0, $value)) {
            echo "Failed to save KPI\n";
        }        
    }

    /**
     *  the lean scores (ID174) for year 2020 are copied from the lean scores from 2019 to complete the dataset
     *  same of lean scores of former BA-S plants which are now available in the live database
     */
    private function computeLeanScore2020() {
        // The source lean score (from OpEx) is stored in kpi_id=53
        $leanscores = PlantKpi::model()->findAllByAttributes(['kpi_id' => Kpi::lean_score, 'month' => 0, 'year' => 2019]);
        echo "Kpi 174 Cnt (kpi_id 53): ".count($leanscores)."\n";

        // we loop over the given denom's 
        foreach ($leanscores as $leanscore) {
            // interpolate the score and save it
            $score = $this->rateScore($leanscore->value, 174); 
                      
            if (!PlantKpi::setValue(174, $leanscore->plants_id, 2020, 0, $score)) {
                echo "Failed to save KPI\n";
            } 
        }
    }


    /** 
     * Organizational excellence of production (ID173) is computed from fulfilling the targets of
     * performance project (sum doi5) targets in the relevant year related to the target value Kpi-id=128
     * 
     * SAS Kpii 173 is created only if the plant has a cost saving target
     */
    private function computeOrgaExcellence() {
        // get a list of all plants 
        $plants = Plants::model()->active()->findAll();
        $years = range(2020, 2021);
        // loop over these plants
        foreach ($plants as $plant) {
            //  loop over years
            foreach ($years as $year) {
                // compute the ratio from doi5 to target values
                if ($plant->getCostSavingTarget($year) > 0) {
                    $value = ($plant->getTargetDoi5() / ($plant->getCostSavingTarget($year))) ;
                    
                    // interpolate the score and save it
                    $score = $this->rateScore($value, 173);
                            
                    if (!PlantKpi::setValue(173, $plant->id, $year, 0, $score)) {
                        echo "Failed to save KPI\n";
                    }
                }
            }
        }
    }

    /**
     * do the specific computations for share of indirects as indir/(dir+indir) computation to determin KPI no. 175
     */
    private function computeShareIndirect() {
        // we need to load the second table as basis as the denominator must exist and must not be zero
        $dirfte = $kpis = PlantKpi::model()->findAllByAttributes(['kpi_id' => 17, 'month' => 0]);
        echo "Kpi 175 Cnt (kpi_id 17,18): ".count($dirfte)."\n";
        // and we compute the target score if a) we have matching entries and b) if the denominator is not null
        if (count($dirfte) == 0)
            return;

        // we loop over the given denom's 
        foreach ($dirfte as $df) {
            // try to load the matchting nominator for our given denominator
            $indirfte = PlantKpi::model()->findByAttributes(['kpi_id' => 18, 'month' => 0, 'year' => $df->year, 'plants_id' => $df->plants_id]);
            // do actual computation
            if (!$indirfte)
                $value = 0;
            else if ($df->value == 0.0)
                continue;
            else
                $value = $indirfte->value / ($indirfte->value + $df->value);

            // interpolate the score and save it
            $score = $this->rateScore($value, 175);

            if (!PlantKpi::setValue(175, $df->plants_id, $df->year, 0, $score)) {
                echo "Failed to save KPI\n";
            } 
        }
    }


    /**
     * Compute the derived PlantKpi values from existing KPI
     * 
     * The following computations are defined based on material from Philipp and Clemens as of 26.04.2021.
     * We use a linear interpolation of existing KPI to determine the values of the site Assessment KPIs
     * id=163 to 178.
     */
    public function computeAssessmentKpi() {
        // loop through our list of computed KPI as defined above
        foreach ($this->interpolation as $kpi_id => $job) {
            // call the specified callback functions to process the entry
            if (isset($job['callback']) && method_exists($this, $job['callback'])) 
            {
                $name = $job['callback'];
                $this->{$name}();
                continue;
            }
            // call the specified callback functions to process the entry
            if (isset($job['expression']) && is_string($job['expression'])) 
            {
                $this->computeFromExpression($kpi_id, $job['expression']);
                continue;
            }
            // are there any source KPI to compute from; if not we skip this one
            if (isset($job['src_kpi_id']) && count($job['src_kpi_id']) == 0)
                continue;
            
            // if there is exactly one source entry, we apply a mapping
            if (isset($job['src_kpi_id']) && count($job['src_kpi_id']) == 1) {

                $kpis = PlantKpi::model()->findAllByAttributes(['kpi_id' => $job['src_kpi_id'][0], 'month' => 0]);
                echo "Kpi $kpi_id Cnt (kpi_id ".$job['src_kpi_id'][0]."): ".count($kpis)."\n";
                if (count($kpis) == 0)
                    continue;
                foreach ($kpis as $kpi) {
                    $this->mapKpi($kpi_id, $kpi);
                }
                continue;
            }

            // if we have multiple kpi_source entries, the only computation scheme that is currently used is division (first:second)
            if (isset($job['src_kpi_id']) && count($job['src_kpi_id']) == 2) {
                // we need to load the second table as basis as the denominator must exist and must not be zero
                $kpis_denominator = PlantKpi::model()->findAllByAttributes(['kpi_id' => $job['src_kpi_id'][1], 'month' => 0]);
                echo "Kpi $kpi_id Cnt (kpi_id ".$job['src_kpi_id'][1]."): ".count($kpis_denominator)."\n";
                // and we compute the target score if a) we have matching entries and b) if the denominator is not null
                if (count($kpis_denominator) == 0)
                    continue;

                // we loop over the given denom's 
                foreach ($kpis_denominator as $denom) {
                    // try to load the matchting nominator for our given denominator
                    $nom = PlantKpi::model()->findByAttributes(['kpi_id' => $job['src_kpi_id'][0], 'month' => 0, 'year' => $denom->year, 'plants_id' => $denom->plants_id]);
                    // do actual computation
                    if (!$nom)
                        $value = 0;
                    else if ($denom->value == 0.0) {
                        // we store a zero as SAS-KPI if data is incomplete
                        // if (!PlantKpi::setValue($kpi_id, $denom->plants_id, $denom->year, 0, 0)) {  
                        //     echo "Failed to save KPI\n";
                        // }       
                        continue;
                    }
                    else 
                        $value = $nom->value / $denom->value;

                    // interpolate the score and save it
                    $score = $this->rateScore($value, $kpi_id);

                    if (!PlantKpi::setValue($kpi_id, $denom->plants_id, $denom->year, 0, $score)) {
                        echo "Failed to save KPI\n";
                    }       
                }
                continue;
            }            
        }
        // after the loop, execute additional computations
        // compute specific lean score for year 2020
        $this->computeLeanScore2020();
        return;
    }

    /**
     * Delete all KPIs for which a computational formula is available
     */
    public function deleteAssessmentKpi() {
        // loop through our list of computed KPI as defined above
        foreach ($this->interpolation as $kpi_id => $job) {
            // delete all entries for our computed kpis
            PlantKpi::model()->deleteAll('kpi_id = :kpi_id', array(':kpi_id' => $kpi_id));
        }
    }

}
