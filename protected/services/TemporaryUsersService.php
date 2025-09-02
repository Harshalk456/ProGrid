<?php

/**
 * TemporaryUsersService class
 */
class TemporaryUsersService
{
    const TEMPORARY_USER_ROLE = 'temporary';
    const TEMPORARY_USERNAME_PREFIX = 'temporary_';

    /**
     * Method used to fill in the data for the temporary user
     * entry before model association
     *
     * @param TemporaryUsers $model
     * @param string $settings - the setting that lets the user
     *  have access in a specific part of the application
     * 
     * @return array
     */
    public function fillTemporaryUserData(TemporaryUsers $model, string $settings): array
    {
        if ($model->getLastUserId() === 0) {
            $usernameId = 1;
        } else {
            $usernameId = (int) $model->getLastUserId() + 1;
        }

        // generating a random string with a fixed length
        $randomString = substr(str_shuffle(md5(time())), 0, 10);

        // generating the token as a hashed password
        $token = password_hash($randomString, PASSWORD_DEFAULT);
        $role = '["'. self::TEMPORARY_USER_ROLE . '"]';
        $username = self::TEMPORARY_USERNAME_PREFIX . $usernameId;
        
        // set the expiry date in 5 days from creation
        $expirationDate = date('Y-m-d', strtotime(date('Y-m-d'). ' + 5 days')); 
        $settings = ['page' => $settings];
        $leanManagerSettings = json_decode(Yii::app()->user->settings, true);

        // add the same homeplant as the manager that creates the link
        if (isset($leanManagerSettings['rbac'])) {
            if (isset($leanManagerSettings['rbac']['homeplant'])) {
                $settings['homeplant'] = $leanManagerSettings['rbac']['homeplant'];
            }
        }      

        return [
            'username' => $username,
            'token' => $token,
            'role' => $role,
            'accessed' => 5,
            'expiration_date' => $expirationDate,
            'settings' => json_encode($settings),
        ];
    }

    /**
     * Method used to create a custom access link
     * based on the temporary user id
     *
     * @param integer $temporaryUserId
     * 
     * @return string
     */
    public function getAccessLink(int $temporaryUserId):string
    {
        $temporaryUsersModel = new TemporaryUsers;
        $temporaryUser = $temporaryUsersModel->find(
            'temporary_user_id = :temporaryUserId',
            array(
                ':temporaryUserId' => $temporaryUserId
            ));
        
        $settings = json_decode($temporaryUser->settings, true);
        $token = urlencode($temporaryUser->token);

        $link = Yii::app()->createAbsoluteUrl('temporaryUsers/access', array('page' => $settings['page'], 'token' => $token), 'https');

        return $link;
    }
}
