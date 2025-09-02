<?php

/**
 * This is the model class for table "plants_contacts".
 *
 * The followings are the available columns in table 'plants_contacts':
 * @property integer $plants_contacts_id
 * @property integer $plants_id
 * @property string $email
 * @property string $role
 * @property integer $role_leader
 *
 * The followings are the available model relations:
 * @property Plants $plants
 */
class PlantsContacts extends CActiveRecord
{
	// to make plant name searchable in admin view, empty variables need to be initialized and written in snake_case
	public $plants_search = '';
	public $role = '';	// define a default parameter for data field $role (as it must not be null)

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'plants_contacts';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('plants_id, email, role', 'required'),
			array('email', 'length', 'max' => 128),
			array('plants_id, role_leader', 'numerical', 'integerOnly' => true),
			array('email', 'email'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('plants_contacts_id, plants_id, email, role, role_leader, plants_search', 'safe', 'on' => 'search'),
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
			'plants' => array(self::BELONGS_TO, 'Plants', 'plants_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'plants_contacts_id' => 'Plants Contacts',
			'plants_id' => 'Plants',
			'email' => 'Email',
			'role' => 'Role',
			'role_leader' => 'Role Leader',
		);
	}

	/* This function returns an array of strings with all predefined roles (e.g. to show in dropdown menu)
	 * The roles are stored in an array here (and could be referenced by index). In the database we store
	 * roles as strings
	 */
	static public function getDefaultRoles()
	{
		// this list is preliminary and must be extended and also revised
		return array(
			'division production head',		// L2 manager for produdction
			'division digitalization responsible',
			'division automatization responsible',
			'division sustainability responsible',
			'division BISO',				// (division) business information security officer
			'division RISO',				// (division) regional information security officer
			'site manager',					// L3 manager responsible for the whole site
			'site production manager',		// L3/L4 manager responsible for production 
			'site lean manager',
			'site controller',
			'site capex responsible',
			'site qhse responsible',
			'site quality responsible',
			'site performance responsible',
			'site digital responsible',
			'site welding supervisor',
			'site LISO',					// (site) local information security officer
			'lean coordinator',
			'digital coordinator',
			'machine representative',
		);
	}

	/** 
	 * @return true if an User (account) is registered with the same email address
	 */
	public function getHasAccount()
	{
		return (User::model()->CountByAttributes(array('email' => $this->email))) > 0;
	}

	/**
	 * @param $role string: The role to be checked
	 * @return true, if the user has the $role
	 */
	public function hasRole($role)
	{
		$user = User::model()->findByAttributes(array('email' => $this->email));
		if ($user == null)
			return null;
		return in_array($role, $user->role);
	}

	/* Return an array of roles with identical key-values pairs to be used e.g. in dropDown menus
	 */
	static public function listRoles()
	{
		return array_combine(self::getDefaultRoles(), self::getDefaultRoles());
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
		$criteria->with = array('plants', 'plants');
		$criteria->order = 'plants.name ASC';

		$criteria->compare('plants_contacts_id', $this->plants_contacts_id);
		$criteria->compare('plants.name', $this->plants_search, true);
		$criteria->compare('plants_id', $this->plants_id);
		$criteria->compare('email', $this->email,true);
		$criteria->compare('role', $this->role,true);
		$criteria->compare('role_leader', $this->role_leader);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return PlantsContacts the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * Saving role value as a json_encoded string
	 *
	 * @return void
	 */
	public function beforeSave()
    {
		$this->role = json_encode($this->role); 
		// make the email address lower case 
		$this->email = strtolower($this->email);

        return parent::beforeSave();
	}
}
