<?php

/**
 * This is the model class for table "knowledgebase".
 *
 * The followings are the available columns in table 'knowledgebase':
 * @property integer $knowledgebase_id
 * @property string $model
 * @property integer $src_id
 * @property string $embedding_model
 * @property string $updated_at
 * @property string $embedding
 */
class Knowledgebase extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'knowledgebase';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('model, src_id, embedding_model, updated_at', 'required'),
			array('src_id', 'numerical', 'integerOnly'=>true),
			// validate uniqueness of the combination of the four attributes
			array('src_id+embedding_model+model', 'application.extensions.uniqueMultiColumnValidator'),
			array('embedding', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('knowledgebase_id, model, src_id, embedding_model, updated_at, embedding', 'safe', 'on'=>'search'),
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
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'knowledgebase_id' => 'Knowledgebase',
			'model' => 'Model',
			'src_id' => 'Src',
			'embedding_model' => 'Embedding Model',
			'updated_at' => 'Updated At',
			'embedding' => 'Embedding',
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

		$criteria->compare('knowledgebase_id',$this->knowledgebase_id);
		$criteria->compare('model',$this->model,true);
		$criteria->compare('src_id',$this->src_id);
		$criteria->compare('embedding_model',$this->embedding_model,true);
		$criteria->compare('updated_at',$this->updated_at,true);
		$criteria->compare('embedding',$this->embedding,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Knowledgebase the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}


	// remarks on data storage. it makes sense to optimize the storage by changing the embedding column to type
	// BLOB. In this case, data must be stored as binary strings. to map php arrays of floats to binary strings
	// use in beforeSave()   
	// 		$this->embedding = pack('f*', ...$model->embedding);
	// and in afterFind()
	//		$this->embedding = unpack('f*', $model->embedding);
    // to map the php arrays on application side and the blob objects on SQL side. The function pair pack/unpack
	// were tested to be reversal where storing that objects in the database was not yet tested.

	/**
     * Transform data before savings; here we map array valued elements to 
	 * JSON strings for storing it in the database
     *
     * @return void
     */
    public function beforeSave()
    {
		// before saving the data entry we need to serialize the role array into json string
		// $this->embedding = json_encode($this->embedding);
		$this->embedding = pack('f*', ...$this->embedding);
        
		return parent::beforeSave();
	}
	
	public function afterFind() {
		// if the conversion failed, we assign an empty array instead
		// 	$this->embedding = json_decode($this->embedding, true) ?? [];
		if ($this->embedding == null)
			$this->embedding = [];
		else
			$this->embedding = array_values(unpack('f*', $this->embedding));

		return parent::afterFind();
	}
}
