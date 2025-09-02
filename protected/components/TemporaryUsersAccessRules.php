<?php

/**
 * TemporaryUsersAccessRules Class
 */
class TemporaryUsersAccessRules
{
    /**
     * Method used to validate access for temporary users
     * - is called statically by AccessRules
     *
     * @return boolean
     */
    public static function validateAccess(): bool
    {
        // before inspecting the user, we need to check if this object exists
        if (!isset(Yii::app()->user->role)) {
            return false;
        }

        // check that the user has the correct role associated
        if (!Yii::app()->user->role === 'temporary') {
            return false;
        }

        $temporaryUser = TemporaryUsers::model()->find('temporary_user_id = :temporary_user_id', array(':temporary_user_id' => Yii::app()->user->id));

        // as an extra measure of precaution, check if the user id stored in application state exists in the database
        if (!isset($temporaryUser)) {
            return false;
        }

        // if the url has expired
        if (date('Y-m-d') > $temporaryUser->expiration_date) {
            return false;
        }

        $settings = json_decode(Yii::app()->user->settings, true);

        // make sure te user is on the same page as the one he is granted access to
        if (isset($settings['page'])) {
            if (Yii::app()->controller->id !== $settings['page']) {
                return false;
            }
        }

        return true;
    }
}
