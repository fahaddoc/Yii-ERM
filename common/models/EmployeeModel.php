<?php

namespace common\models;

use yii\db\ActiveRecord;

class EmployeeModel extends ActiveRecord
{
    public static function tableName()
    {
        return 'employee';
    }
}