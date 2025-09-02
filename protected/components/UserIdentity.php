<?php

/**
 * UserIdentity represents the data needed to identity a user.
 * It contains the authentication method that checks if the provided
 * data can identity the user.
 */
class UserIdentity extends CUserIdentity
{
	private $_id;
	
	/** This functions returns a key-value array with all assignable roles (i.e. all roles)
	 * supported by the system that can be assigned to user profiles. Note that the list is
	 * a subset of all roles as special purpose roles (e.g. superadmin and temporary users)
	 * shall not be assigned to user profiles.
	 * 
	 * @Remark: Both consistency with and differences from the role Dependencies implemented in 
	 * function getRoleHierarchy() define the access model used throughout the project.
	 */
	public static function getRoles() {
		return [
			'viewer' => 'Viewer', 									// the lowest role in the hierarchy; the viewer role defines what is "gea public" data in ProGrid
			'manager' => 'Manager', 								// a general manager role with read access to many data and close to no write access
			'productionhead' => 'Divisional Production Head',		// the divional heads of productions (and potentially their deputies); 
			'plantmanager' => 'Plant Manager',						// head of production (or similar) per plant; can maintain data such as machine master data (for all plants)
			'leanmanager' => 'Lean Manager', 						// one or more user per site; can create and change plant projects and releated data. limited by rbac to their homeplants
			'sustainabilitymanager' => 'Sustainability Manager',	// one or more user per site; can create and change plant projects and releated data. limited by rbac to their homeplants
			'projectmanager' => 'Project Manager',					// projects manager can partially edit projects (but only some data fields); limited by rbac to their homeplants
			'sitecontroller' => 'Site Controller', 					// can give DoI approvals to projects. nomination per site; as of now, can approve all projects
			'globalcontroller' => 'Global Production Controller', 	// members of the global controlling team GC; can access massive data in 
			'leancoordinator' => 'Lean Coordinator', 				// members of the global OpEx Team
			'performancemanager' => 'Performance Manager',			// performance manager belong to Production Excellence and are in charge of target setting process
			'supplychainmanager' => 'Supply Chain Manager',			// current not occupied role
			'digimanager' => 'Digi Manager', 						// similar to lean manager but for digitalization proejcts
			'digicoordinator' => 'Digi Coordinator', 				// members of GP2-1 team
			'industrialengineer' => 'Industrial Engineer',			// members of global industrial engineering team
			'sustainabilitycoordinator' => 'Sustainability Coordinator',	// similar to digi- and leancooridnator: Superior rights for the sustainability program
			'programmanager' => 'Program Manager',					// common base role for all program managers; this common base role shall simplify access rights for different kinds of program managers
			'admin' => 'Administrator',								// strictly selected members with wide access rights; keep this group small!
			'preview' => 'Access Preview Features',					// an optiona role that allows to give selected user early access to some functions if required
		];
	}

	/** This function defines which access rules are implicitly assigned to user roles
	 * e.g. administrators are implicitly also views. 
	 * The array defined by this function sets the dependencies amongst user roles
	 * and therfore should also list user roles used throughout
	 * the project. They key-array pairs defines which roles are inherited
	 * Take care: This hierarchy must not have circle assignments
	 */
	public static function getRoleHierarchy() : array {
		return [
			'superadmin' => ['admin'],
			'admin' => ['preview', 'leanmanager', 'sustainabilitymanager', 'projectmanager', 'plantmanager', 'leancoordinator', 'globalcontroller', 'sitecontroller', 'productionhead', 'supplychainmanager', 'digicoordinator', 'manager', 'industrialengineer', 'performancemanager','digimanager'],
			'programmanager' => ['viewer'],
			'digicoordinator' => ['programmanager'],
			'digimanager' => ['viewer'],
			'projectmanager' => ['viewer'],
			'industrialengineer' => ['programmanager'],
			'leancoordinator' => ['programmanager'],
			'sustainabilitycoordinator' => ['programmanager'],
			'sitecontroller' => ['viewer'],
			'globalcontroller' => ['viewer'],
			'leanmanager' => ['viewer'],
			'sustainabilitymanager' => ['viewer'],
			'performancemanager' => ['viewer'],
			'plantmanager' => ['viewer'],
			'productionhead' => ['viewer'],
			'supplychainmanager' => ['programmanager'],
			'manager' => ['viewer'],
			'viewer' => ['guest'],
			'temporary' => ['guest'],
		];
	}

	/** This function propergages role-based access rights based on the hierarchy.
	 * This hierachical structure make accessRule assignment in Controllers much 
	 * simpler as most views have to be shown up only once as the implicit 
	 * assignment of user roles resolves this redundancy.
	 * One might use a yii-based management system for accessRights. For the time being
	 * this simple hierarchical structure serves the current needs.
	 * @param $roles array of strings with the roles to be expanded
	 */
	static private function expendRoleDependencies($roles)
	{
		$hierarchy = self::getRoleHierarchy();

		for ($i=0; $i<count($roles); $i+=1) {
			$role = $roles[$i];
			// add dependent roles for role (i.e. expand role set)
			if (array_key_exists($role, $hierarchy)) {
				foreach ($hierarchy[$role] as $accessRight) {
					if (in_array($accessRight, $roles))
						continue;
					array_push($roles, $accessRight);
				}
			}
		}
		return $roles;
	}

	/** test the role(s) proivded in roles to test if the current user has at least on of the required roles
	 * One can use this function e.g. set the visibility flag in menus (e.g. main menu, side menu, button groups)
	 * 
	 *		array('label' => 'Plant Contacts', 'url' => array('/PlantsContacts'), 'visible' => UserIdentity::hasRole(['leancoordinator'])),
	 *
	 * @param roles string or array of strings with the roles to be checked by the function
	 * @return true if the current user hold one of the required roles. Otherweise, False including unset or improper parameters
	 */
	public static function hasRole($roles) : bool {
		// if the user role in the application object is not available, role is considered to mismatch
		if (!isset(Yii::app()->user->role))
			return false;
		// moreover, user roles must be an array
		if (!is_array(Yii::app()->user->role))
			return false;

		// if the role was passed as a string, we check if it has multiple entries and convert it to an array
		if (is_string($roles))
			$roles = explode(',', $roles);
		
		// if we received an array, we expect it as list of strings and check if any one of there roles is set in user roles
		if (is_array($roles))
			if (count(array_intersect($roles, Yii::app()->user->role)) > 0)
				return true;
		
		// if no condition above is fulfilled, the validation failed
		return false;
	}

   /**
     * This function tests if the current user is allowed to perform
     * operations (such as view, update, delete) on a project as part of
     * the accessRule control. The following code is somethimes called a
     * bizRule as it defines the advanced business logic.
     *
     * This ownerAccessRule compared if the "homeplant" in user settings contains
     * the plant id whose projects shall be accessed. The plant id to be tested
     * is used from $_GET['id'], thus, this rule only works for actions which
     * transfer the plants id as GET parameter (and where the id parameter is a plant)
     */
    public static function ProjectOwnerAccessRule($role) : bool
    {
		// if role is an array of roles, we run the rule for each entry
		if (is_array($role)) {
			// try for each role in the array if it grants access
			foreach ($role as $r) {
				if (true == self::ProjectOwnerAccessRule($r))
					return true;
			}
			// if no role from the array matched, deny access
			return false;
		}

        // current user has the right access rule?
        if (!(isset(Yii::app()->user->role) && in_array($role, Yii::app()->user->role))) {
            return false;
        }

        // check if the request actually relates to an id (for which we can filter)
        if (!isset($_GET['id'])) {
            return false;
        }

        // load the respective model if it exists
        $project = Projects::model()->findByPk($_GET['id']);

        if (!isset($project)) {
            return false;
        }

        // allow supplychainmanager to edit projects of the respective type (5 = supply chain)
        if ($role == "supplychainmanager") {
            if ($project->projects_types_id == 5)
                return true;
        }

		// allow sustainabilitymanager to edit projects of the respective type (5 = supply chain)
        if ($role == "sustainabilitymanager") {
            if ($project->projects_types_id == 4)
                return true;
        }

        // test for ownership, i.e. is the plant homeplant of the current user
        $plants = UserHelper::getUserHomeplants();

        // test if this plant is a homeplant of the user; this also fails as required if the
        // array of home plants is an empty array
        if (in_array($project->plant_id, $plants)) {
            return true;
        }

        // we deny access by default
        return false;
    }
    public static function MachineOwnerAccessRule($role) : bool
    {
        // current user has the right access rule?
        if (!(isset(Yii::app()->user->role) && in_array($role, Yii::app()->user->role))) {
            return false;
        }

        // check if the request actually relates to an id (for which we can filter)
        if (!isset($_GET['id'])) {
            return false;
        }

        // load the respective model if it exists
        $item = Machines::model()->findByPk($_GET['id']);

        if (!isset($item)) {
            return false;
        }

        // test for ownership, i.e. is the plant homeplant of the current user
        $plants = UserHelper::getUserHomeplants();

        // test if this plant is a homeplant of the user; this also fails as required if the
        // array of home plants is an empty array
        if (in_array($item->plant_id, $plants)) {
            return true;
        }

        // we deny access by default
        return false;
    }

	/**
	 * Method used to check the settings attached to the user
	 * in order to determine if he can see the "Report" page
	 * for the Tech-Matrixes (Products)
	 *
	 * @return boolean
	 */
	public static function canSeeTechMatrixReport() : bool
	{
		if (UserIdentity::hasRole('superadmin'))
			return true;
		if (isset(Yii::app()->user->settings)) {
			$userSettings = json_decode(Yii::app()->user->settings, true);

			if (isset($userSettings['tech-matrix-report'])) {
				return (bool)$userSettings['tech-matrix-report'];
			} 
		}

		return false;
	}

	/** Perform database-based user identification based on table "user"
	 * 
	 * @param role The role which shall be solely assigned. Roles are restored if no role is given
	 * @return true, if successful
	 * 
	 * remark: Merge this implemenmatioon with the authenticate function to reduce repeated code
	 */
	public static function obfuscateRole($role=null) : bool {
		// by default, roles are restored
		if (null == $role) {
			// restore the role to standard
			$record = User::model()->findByAttributes(array('username' => Yii::app()->user->name));
			if (!$record)
				return false;
			$roles = self::expendRoleDependencies($record->role);
			Yii::app()->user->setState('role', $roles);
		}
		else {
			// obfuscate the current role, i.e. grant only the requested role and the inherited roles 
			// as well as and the obfuscate role
			Yii::app()->user->setState('role', self::expendRoleDependencies(['obfuscate', $role]));
		}
		return true;	
	}

	/**
	 * The renew roles function reloads for the current user the roles and settings. This allows
	 * to adopt changes in the user table within a session
	 */
	public static function renewRole() {
		$record = User::model()->findByAttributes(array('id' => Yii::app()->user->id));
		if ($record !== null) {
			// apply all dependent roles based on the rules granted from the user settings
			$roles = self::expendRoleDependencies($record->role);
			Yii::app()->user->setState('role', $roles);

			// we also store the user's id 
			Yii::app()->user->setState('id', $record->id);
			// and also the user settings as we need them for RBAC
			Yii::app()->user->setState('settings', $record->settings);
		}
	}

	/** Perform database-based user identification based on table "user"
	 * 
	 * @return type
	 */
	public function authenticate()
	{	
		$record = User::model()->findByAttributes(array('username' => $this->username));
		if ($record === null) {
			$this->errorCode = self::ERROR_USERNAME_INVALID;
			Yii::log("authenticate: Login attempt from ".$_SERVER['REMOTE_ADDR']. " unknown user $this->username",'login','UserIdentity');
		}
		// TODO we want to encrypt the password in the database, e.g. with SHA256: store a random salt for each user and compute the hash from sha256($pswd, $usersalt) and compare the resulting hash with the database
		//		else if ($record->password!==crypt($this->password,$record->password))
		// as a service to our users, we truncate the provided password both on prefix and postfix by removing any whitespace before comparing it to the database
		else if ($record->password !== trim($this->password)) {
			$this->errorCode = self::ERROR_PASSWORD_INVALID;
			Yii::log("authenticate: Login attempt from ".$_SERVER['REMOTE_ADDR']. " invalid password for user $this->username",'login','UserIdentity');
		} else {
			$this->_id = $record->id;
			// we store further data from the user profile in session states which can be received 
			// throughout yii by Yii::app()->user->getState('KEY') or simply with Yii:app()->user->KEY
			// new implementation to use an array of roles (rather than a single role) from the 
			// database: we expect the roles in the database to be stores as ["role1", "role2"] , 
			// i.e. as valid JSON array of strings

			// apply all dependent roles based on the rules granted from the user settings
			$roles = $this->expendRoleDependencies($record->role);
			$this->setState('role', $roles);

			// we also store the user's id 
			$this->setState('id', $record->id);
			// and also the user settings as we need them for RBAC
			$this->setState('settings', $record->settings);

			$this->errorCode = self::ERROR_NONE;
			Yii::log("authenticate: Login attempt from ".$_SERVER['REMOTE_ADDR']. " successful for user $this->username", 'login', 'UserIdentity');
		}
		return !$this->errorCode;
	}

	/**
	 * Method used to determine which type of user
	 * is logged in.
	 * Feature is used in Capex functionality for approval
	 *
	 * @return string|null
	 */
	public static function getCapexApproverType(): ?string
	{
		if (isset(Yii::app()->user->settings)) {
			$userSettings = json_decode(Yii::app()->user->settings, true);

			if (isset($userSettings['capex'])) {
				return $userSettings['capex'];
			} 
		}

		return null;
	}


} 
