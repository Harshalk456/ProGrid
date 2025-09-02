<?php

/**
 * ProductsService Class
 *
 * Service class for all product related methods
 */
class ProductsService
{
    // Constants used for the chart keys
    const KEY_CHART_LABEL = 'label';
    const KEY_CHART_BORDERWIDTH = 'borderWidth';
    const KEY_CHART_DATA = 'data';
    const KEY_CHART_STACK = 'stack';
    const KEY_CHART_BACKGROUNDCOLOR = 'backgroundColor';
    const KEY_CHART_MINBARLENGTH = 'minBarLength';

    // constants used for the chart values
    const TYPE_CHART_STACK = 'stack 1';
    const TYPE_CHART_MINBARLENGTH = 8;

    const KEY_PRODUCT_LABELS = 'labels';
    const KEY_PRODUCT_DATASETS = 'datasets';
    const KEY_PRODUCT_DESTINATION = 'destination';
    const KEY_PRODUCT_VALUE = 'value';
    const KEY_PRODUCT_ACTIVITY_NAME = 'activity_name';

    /**
     * Method used to get Yearly hours for Products
     *
     * @param array $products
     *
     * @return array
     */
    public function getProductYearlyHoursForChart(array $products): array
    {
        $dataForChart = [];

        if (!empty($products)) {
            foreach ($products as $product) {
                $dataForChart[$product[Products::COL_PRODUCT_NAME]] = $product[Products::COL_PRODUCT_YEARLY_BOOKED_HOURS];
            }
        }

        return $dataForChart;
    }

    /**
     * Method used to get total quantities for products
     *
     * @param array $products
     *
     * @return array
     */
    public function getProductQuantitiesForChart(array $products): array
    {
        $dataForChart = [];

        if (!empty($products)) {
            foreach ($products as $product) {
                if (!array_key_exists($product[Products::COL_PRODUCT_NAME], $dataForChart)) {
                    $dataForChart[$product[Products::COL_PRODUCT_NAME]] = 0;
                }

                $dataForChart[$product[Products::COL_PRODUCT_NAME]] += $product[Products::COL_PRODUCT_QUANTITY];                
            }
        }

        return $dataForChart;
    }

    /**
     * Method used to get production technologies for products to display in chart form
     *
     * @param array $products
     *
     * @return array
     */
    public function getProductTechnologiesForChart(array $products): array
    {
        $data = [];

        if (!empty($products)) {
            $data = $this->groupTechnologyDataForChart($products);
            $data = $this->processTechnologyDataForChart($data);
            $datasets = $this->createDatasetsForChart($data[self::KEY_PRODUCT_DATASETS]);
            $data[self::KEY_PRODUCT_DATASETS] = $datasets;
        }

        return $data;
    }

    /**
     * Method used to query the ProductionTechnologies model and get the
     * technology names which are returned as an array
     *
     * @return array
     */
    private function getTechnologyNamesAsArray(): array
    {
        $rawLabels = ProductionTechnologies::model()->findAll(
            array(
                'select' => 'activity_name',
                'order' => 'activity_name ASC',
            )
        );

        return array_column($rawLabels, self::KEY_PRODUCT_ACTIVITY_NAME);
    }

    /**
     * Method used to group the data to prepare processing it for chart display
     *
     * @param array $products
     *
     * @return array
     */
    private function groupTechnologyDataForChart(array $products): array
    {
        $dataForChart = [];
        $technologyLabels = $this->getLabelsAsFilledArray($this->getTechnologyNamesAsArray());

        foreach ($products as $product) {
            $dataForChart[$product[Products::COL_PRODUCT_ID]][self::KEY_PRODUCT_DATASETS][$product[self::KEY_PRODUCT_ACTIVITY_NAME]] = $product[self::KEY_PRODUCT_VALUE];
            $dataForChart[$product[Products::COL_PRODUCT_ID]][Products::COL_PRODUCT_NAME] = $product[Products::COL_PRODUCT_NAME];
        }

        // Adding a value of 0 for each destination that we currently use if it is not filled in otherwise
        foreach ($dataForChart as $key => $data) {
            $data[self::KEY_PRODUCT_DATASETS] = array_merge($technologyLabels, $data[self::KEY_PRODUCT_DATASETS]);
            $dataForChart[$key] = $data;
        }

        return $dataForChart;
    }

    /**
     * Method used to process technology data to be used in Chart.js
     *
     * @param array $products
     *
     * @return array
     */
    private function processTechnologyDataForChart(array $products): array
    {
        $dataForChart = [];
        $dataForDatasets = [];
        $labels = $this->getTechnologyNamesAsArray();

        // Extracting product names as a separate key
        foreach ($products as $product) {
            $dataForChart[self::KEY_PRODUCT_LABELS][] = $product[Products::COL_PRODUCT_NAME];

            // Using the labels we already have and extracting data for all the products
            foreach ($labels as $label) {
                $dataForDatasets[$label][] = array_column($product, $label);
            }
        }

        $dataForChart[self::KEY_PRODUCT_DATASETS] = $this->flattenDatasetArray($dataForDatasets);

        return $dataForChart;
    }

    /**
     * Method used to create datasets for chart.js rendering
     *
     * @param array $products
     *
     * @return array
     */
    private function createDatasetsForChart(array $products): array
    {
        $chartData = [];

        foreach ($products as $key => $datasets) {
            $backgroundColor = $this->generateColorSchemeChart($key);

            $chartData[] = [
                self::KEY_CHART_LABEL => ucfirst($key),
                self::KEY_CHART_BORDERWIDTH => 0,
                self::KEY_CHART_DATA => $datasets,
                self::KEY_CHART_STACK => self::TYPE_CHART_STACK,
                self::KEY_CHART_BACKGROUNDCOLOR => '#' . $backgroundColor,
                self::KEY_CHART_MINBARLENGTH => self::TYPE_CHART_MINBARLENGTH,
            ];
        }

        return $chartData;
    }

    /**
     * Method used to flatten dataset data arrays and
     * return them in a format suitable for Chart.js datasets
     *
     * @param array $datsetArrays
     *
     * @return array
     */
    private function flattenDatasetArray(array $datsetArrays): array
    {
        foreach ($datsetArrays as $key => $datasetArray) {
            $datsetArrays[$key] = array_column($datasetArray, "0");
        }

        return $datsetArrays;
    }

    /**
     * Method used to generate a color based on a string
     *
     * @param string $label
     *
     * @return string
     */
    private function generateColorSchemeChart(string $label): string
    {
        $code = dechex(crc32($label));

        return substr($code, 0, 6);
    }

    /**
     * Method used to return labels as an array filled with 0 as value
     *
     * @param array $labels
     *
     * @return array
     */
    private function getLabelsAsFilledArray(array $labels): array
    {
        $newLabels = [];

        foreach ($labels as $label) {
            $newLabels[$label] = 0;
        }

        return $newLabels;
    }

    /**
     * Metod used to determine the active tab for product chart
     * It returns the key corresponding to the active tab
     * or null if no tab is active
     *
     * @TODO move method in an appropriate helper
     *
     * @param array $productTabs
     *
     * @return integer|null
     */
    public function setActiveTab(array $productTabs): ?int
    {
        foreach ($productTabs as $key => $productTab) {
            if (!empty($productTab) === true) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Method used to get the production technology data for the simple
     * chart generated in the product overview page
     * 
     * @param array $products
     * 
     * @return array
     */
    private function groupTechnologyDataForSimpleChart(array $products): array
    {
        $dataForChart = [];

        if (!empty($products)) {
            foreach ($products as $product) {
                if (!array_key_exists($product[Products::COL_PRODUCT_NAME], $dataForChart))  {
                    $dataForChart[$product[Products::COL_PRODUCT_NAME]] = 0;
                }

                $dataForChart[$product[Products::COL_PRODUCT_NAME]] += $product[Products::COL_PRODUCT_VALUE];                
            }
        }

        return $dataForChart;
    }

    /**
     * Method used to process technology data to be displayed in the simplified
     * version of the chart in product overview page
     *
     * @param array $products
     * 
     * @return array
     */
    private function processTechnologyDataForSimpleChart(array $products): array
    {
        $datasets[] = [
            self::KEY_CHART_BACKGROUNDCOLOR => "rgb(0, 105, 150)",
            self::KEY_CHART_BORDERWIDTH => 0,
            self::KEY_CHART_DATA => array_values($products),
            self::KEY_CHART_MINBARLENGTH => self::TYPE_CHART_MINBARLENGTH,
        ];
    
        $data[self::KEY_PRODUCT_DATASETS] = $datasets;
        $data[self::KEY_PRODUCT_LABELS] = array_keys($products);

        return $data;
    }

    /**
     * Method used to aggregate data for simplied product technology chart
     *
     * @param array $products
     * 
     * @return array
     */
    public function getProductionTechnologiesForSimpleChart(array $products): array
    {
        $data = $this->groupTechnologyDataForSimpleChart($products);

        return $this->processTechnologyDataForSimpleChart($data);
    }

    /**
     * Method used to get the sum for all the yearly booked hours
     * entries for a specific plant
     *
     * @param integer $plantId
     * 
     * @return integer
     */
    public function getSumOfYearlyBookedHoursForPlant(int $plantId): int
    {
        $entries = Products::model()->getProductsForPlant($plantId);

        return array_sum(array_column($entries, 'yearly_booked_hours'));
    }

    /**
     * Method used to get all the products for an array of plants
     *
     * @param array $plants
     * 
     * @return array
     */
    protected function getProductsForPlants(array $plants): array
    {
        return Yii::app()->db->createCommand()
        ->select('*')
        ->from('products p')
        ->join('product_plants prp', 'p.id = prp.product_id')
        ->where(['in', 'prp.plant_id', $plants])
        ->queryAll();
    }

    /**
     * Method used to get the total number of products for each division
     *
     * @return array
     */
    public function getNumberOfProductsPerDivision(): array
    {
        $result = [];
        $plantService = new PlantService;
        $plantsInDivision = $plantService->getPlantsInDivision();

        foreach ($plantsInDivision as $key => $plants) {
            $result[$key] = count($this->getProductsForPlants($plants));
        }

        return $result;
    }

    /**
     * Method used to get the reported hours in ProGrid for each division
     * The hours are the ones in "products" table, column "yearly_booked_hours"
     *
     * @return array
     */
    public function getReportedHoursPerDivision() : array
    {
        $result = [];
        $plantService = new PlantService;
        $plantsInDivision = $plantService->getPlantsInDivision();

        foreach ($plantsInDivision as $key => $plants) {
            $result[$key] = array_sum(array_column($this->getProductsForPlants($plants), 'yearly_booked_hours'));
        }

        return $result;
    }

    /**
     * Method used to get the GPR declared hours per division
     * The hours are the ones corresponding to the kpi_id=139
     *
     * @return array
     */
    public function getGprHoursPerDivision(): array
    {
        $result = [];
        $plantService = new PlantService;
        $plantsInDivision = $plantService->getPlantsInDivision();

        foreach ($plantsInDivision as $key => $plants) {

            foreach ($plants as $plant) {
                // Kpi=139 -> Booked internal hours for plant
                $items = PlantKpi::getKpiNewest(139, $plant);
                $result[$key][] = $items ? (float)$items[0]->value : 0;             
            }
           
            $result[$key] = array_sum($result[$key]);     
        }

        return $result;
    }

    /**
     * Processing products data to display in the chart page
     * for the tech-matrix entity
     *
     * @param array $processedProducts
     * 
     * @return array
     */
    public function processDataForGeneralChart(array $processedProducts): array
    {
        return [
            'labels' => array_column($processedProducts, 'name'),
            'quantities' => array_column($processedProducts, 'quantity'),
            'booked_hours' => array_column($processedProducts, 'yearly_booked_hours'),
        ];
    }

    /**
     * Method used to return an unique array of production technologies
     * alphabetically sorted, based on an array of product ids
     *
     * @param array $productIds
     * 
     * @return array
     */
    public function getProductionTechnologiesForProducts(array $productIds): array
    {
        $queryUniqueValues = [];

        $plantsForProdTechnologies = Yii::app()->db->createCommand()
        ->select('pr_t.activity_name')
        ->from('production_technologies pr_t')
        ->join('booked_hours bh', 'pr_t.production_technology_id = bh.production_technology_id')
        ->where(['in', 'bh.products_id', $productIds]);
        
        $queryResult = $plantsForProdTechnologies->queryAll();
        
        if (!empty($queryResult)) {
            $queryUniqueValues = array_unique(array_column($queryResult, 'activity_name'));
            sort($queryUniqueValues);
        }

        return $queryUniqueValues;
    }
}
