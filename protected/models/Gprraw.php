<?php

/**
 * This is the model class for table "gprraw".
 *
 * The followings are the available columns in table 'gprraw':
 * @property integer $gprraw_id
 * @property integer $year
 * @property integer $month
 * @property string $VType
 * @property integer $layer
 * @property integer $layerid
 * @property string $dirindir
 * @property string $Curr
 * @property string $kpi
 * @property string $status
 * @property string $modified
 * @property double $value
 */
class Gprraw extends CActiveRecord
{
    // we must have our own static instance, otherweise we overwrite the connection
    // of the standard implementaion of CActiveRecord
    public static $db;
    /**
     * Override the default implementation to get the "right" database connection
     * from the application configuration component
     */
    public function getDbConnection()
    {
        if (self::$db!==null)
            return self::$db;
        else
        {
            // Create CDbConnection and set properties
            self::$db = new CDbConnection();
            foreach(Yii::app()->dbgpr as $key => $value)      // $note the db2 here which is hardcoded relation to the second database 
                self::$db->$key = $value;
        
            if (self::$db instanceof CDbConnection)
            {
                self::$db->setActive(true);
                return self::$db;
            }
            else
                throw new CDbException(Yii::t('yii', 'Class Gprraw requires a "dbgpr" CDbConnection application component.'));
        }
    }

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'gprraw';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('year, month, VType, layer, layerid, dirindir, Curr, kpi, modified, value', 'required'),
			array('year, month, layer, layerid', 'numerical', 'integerOnly' => true),
			array('value', 'numerical'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('gprraw_id, year, month, VType, layer, layerid, dirindir, Curr, kpi, status, modified, value', 'safe', 'on' => 'search'),
		);
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'gprraw_id' => 'Gprraw',
			'year' => 'Year',
			'month' => 'Month',
			'VType' => 'Vtype',
			'layer' => 'Layer',
			'layerid' => 'Layerid',
			'dirindir' => 'Dirindir',
			'Curr' => 'Curr',
			'kpi' => 'Kpi',
			'status' => 'Status',
			'modified' => 'Modified',
			'value' => 'Value',
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('gprraw_id',$this->gprraw_id);
		$criteria->compare('year',$this->year);
		$criteria->compare('month',$this->month);
		$criteria->compare('VType',$this->VType,true);
		$criteria->compare('layer',$this->layer);
		$criteria->compare('layerid',$this->layerid);
		$criteria->compare('dirindir',$this->dirindir,true);
		$criteria->compare('Curr',$this->Curr,true);
		$criteria->compare('kpi',$this->kpi,true);
		$criteria->compare('status',$this->status,true);
		$criteria->compare('modified',$this->modified,true);
		$criteria->compare('value',$this->value);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Gprraw the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	public static function getLatestUpdate() {
        // setup the parametric query based on the setting above
        $criteria = new CDbCriteria(array(
            'select' => "month, min(modified) as oldest_change, max(modified) as latest_change",
        ));		
        // we need an instance of this class to access the respective model information, i.e. the table scheme
        $kpi = new Gprraw();
        $rows = $kpi->dbConnection->commandBuilder->createFindCommand($kpi->tableSchema, $criteria)->queryAll();
		if (!isset($rows[0]['oldest_change']))	{ // database is empty {
			return strtotime("1970-01-01");
		}
        $oldest_change = strtotime($rows[0]['oldest_change']);
        $latest_change = strtotime($rows[0]['latest_change']);
		return $latest_change;
	}

	/**
	 * if the database is empty or the entries are known to be not in the database, we bypass the model based validation for
	 * performance reasons
	 */
	static function batchInsert(array $models) {
		$sql = "INSERT INTO `gprraw` (`year`, `month`, `VType`, `layer`, `layerid`, `dirindir`, `Curr`, `kpi`, `status`, `modified`, `value`) VALUES".PHP_EOL;
		$first = true;
		foreach ($models as $idx => $model) {
			// only generate insert's for non empty entries
			if ($model->value && $model->value != "") {
				if ($first)  // insert a newline always except the first
					$first = false;
				else
					$sql.=",\n";
				$sql.="($model->year,$model->month,'$model->VType',$model->layer,$model->layerid,'$model->dirindir','$model->Curr','$model->kpi','$model->status', '$model->modified', $model->value)";
			}
		}
		$sql.=";\n";
		// execute the insert command only if there is at least one data line
		if (!$first)
			Yii::app()->dbgpr->commandBuilder->createSqlCommand($sql)->query();
	}
}
