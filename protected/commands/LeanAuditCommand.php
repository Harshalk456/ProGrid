<?php

use Office365\SharePoint\ClientContext;

/**
 * LeanAuditCommand class
 * 
 * Class used to insert all the plant data from the 
 * database into a Sharepoint List which is then used
 * in the "Lean Audit" PowerApp application
 */
class LeanAuditCommand extends CConsoleCommand
{
    /** The name of the list we will be working on */
    const LIST_TITLE = 'plants';

    /** Name of the keys we will be handling, both in the SharePoint list, and in the database */
    const KEY_ID = 'Id';
    const KEY_TITLE = 'Title';
    const KEY_LONGNAME = 'longname';
    const KEY_DIVISION = 'division';
    const KEY_BU_ID = 'bu_id';
    const KEY_REGION = 'region';
    const KEY_CITY = 'city';
    const KEY_COUNTRY = 'country';
    const KEY_LATITUDE = 'latitude';
    const KEY_LONGITUDE = 'longitude';
    const KEY_RU = 'ru';
    const KEY_LEGACY = 'legacy';
    const KEY_PARENT_ID = 'Parent';
    const KEY_ACTIVE = 'Active';

    /** Values for the "is_parent" flag */
    const FLAG_IS_PARENT = 1;
    const FLAG_NOT_PARENT = 0;

    /** Sharepoint by default encodes and creates field names with unusual values, if the columns
     * are created manually and have either spaces in the name, or special characters. Therefore,
     * we add here a list of fields which can be used for the list afterwards.
     * For plants list, the names are "active", "parent" and "id"
     */
    const FIELD_PLANT_ID = 'OData__x0049_D1';

    /**
     * Method used for establishing the Sharepoint connection
     *
     * @return ClientContext
     */
    protected function sharePointConnect() : ClientContext
    {
        // this is deorecated: Instead of passing the path to a config file, one needs to pass the name of the 
        // configuration to be lookup in cloud.php. However, the configuration file below seems to be outdated anyway
        // at least it does not exist on live and dev system
        // if the credentials become available the right way to connect would be
        //         $client = SharePointHelper::connect(self::CONFIG_NAME);
        $sharePointHelper = new SharePointHelper('protected/config/sharepoint/plantList.json');

        return $sharePointHelper->connect();
    }

    /**
     * Method used to get all of the items in the "plants" list
     * in SharePoint Lean Audit app
     *
     * @return array
     */
    protected function getSharePointItems(): array
    {
        $newItems = [];
        $client = $this->sharePointConnect();
        $items = $client->getWeb()
            ->getLists()
            ->getByTitle(self::LIST_TITLE)
            ->getItems()
            ->get()
            ->executeQuery();
            
        /** @var ListItem $item */
        foreach ($items as $item) {
            $newItems[] = [
                self::KEY_ID => $item->getProperty(self::KEY_ID)
            ];
        }

        return $newItems;
    }

    /**
     * Method used to get all the plant active data from 
     * the local database
     *
     * @return array
     */
    protected function getAllPlantsData(): array
    {
        $databasePlants = [];
        foreach (Plants::model()->findAll(Plants::filter("all", Plants::plant)) as $plant) {
            $databasePlants[] = [
                self::KEY_ID => $plant->id,
                self::FIELD_PLANT_ID => $plant->id,
                self::KEY_TITLE => $plant->name,
                self::KEY_LONGNAME => $plant->longname,
                self::KEY_DIVISION => $plant->divisionname,
                self::KEY_BU_ID => $plant->bu_id,
                self::KEY_REGION => $plant->region,
                self::KEY_CITY => $plant->city,
                self::KEY_COUNTRY => $plant->country,
                self::KEY_LATITUDE => $plant->latitude,
                self::KEY_LONGITUDE => $plant->longitude,
                self::KEY_RU => $plant->ru,
                self::KEY_LEGACY => $plant->legacy,
                self::KEY_ACTIVE => (bool)$plant->active,
                self::KEY_PARENT_ID => ($plant->parent_plants_id === $plant->id ? self::FLAG_IS_PARENT : self::FLAG_NOT_PARENT),
            ];
        }

        return $databasePlants;
    }

    /**
     * Method used to delete all of the items in the SharePoint list
     * so that new items can be created
     *
     * @return void
     */
    public function deleteItemsFromSharepointList()
    {
        $itemsIds = array_column($this->getSharePointItems(), self::KEY_ID);

        if (count($itemsIds) > 0) {
            $client = $this->sharePointConnect();
            $list = $client->getWeb()->getLists()->getByTitle(self::LIST_TITLE);
    
            // All items can not be deleted at once, so we have to delete them one by one
            foreach ($itemsIds as $itemId) {
                $listItem = $list->getItemById($itemId);
                $listItem->deleteObject();
                $client->executeQuery();
    
                echo 'deleted list item with id: ' . $itemId . '.' . PHP_EOL;
            }
        } else {
            echo 'there are no items to be deleted from list.';
        }
    }

    /**
     * Method used to insert new items in the SharePoint list
     *
     * @return void
     */
    public function addItemsToSharePointList()
    {
        $dataToInsert = $this->getAllPlantsData();

        if (count($dataToInsert) > 0) {
            $client = $this->sharePointConnect();
            $list = $client->getWeb()->getLists()->getByTitle(self::LIST_TITLE);

            $data = [
                'ID' => 1,
                'Title' => 'Ahaus'
            ];
                foreach ($dataToInsert as $data) {
                    $item = $list->addItem($data);
                    $client->executeQuery();

                    echo 'Entry for ' . $item->getProperty('Title') . ' has been created. ' . PHP_EOL;
                }
        } else {
            echo 'there is no data to be inserted. Please check the database.';
        }
    }

    /**
     * The default action for the command which displays a short description for the command
     *
     * @return void
     */
    public function actionIndex()
    {
        echo 'This command connects to ' . self::LIST_TITLE . ' list for the Lean Audit Application in SharePoint and deletes all the entries in the list, and then uploads the contents of our \'plants\' table in the list.' . PHP_EOL;
        echo 'Available actions are: uploadData.';
    }

    /**
     * Method that will delete the items from the SharePoint 
     * List and add items to SharePoint list and then add the 
     * entries from the database plants table
     *
     * @return void
     */
    public function actionUploadData()
    {
        $this->deleteItemsFromSharepointList();
        $this->addItemsToSharePointList();
    }
}
