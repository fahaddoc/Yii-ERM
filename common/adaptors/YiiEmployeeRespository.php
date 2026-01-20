<?php
namespace common\adaptors;

use common\entities\Employee;
use common\models\EmployeeModel;
use \common\repositories\EmployeeRepositoryInterface;
class YiiEmployeeRespository implements EmployeeRepositoryInterface {
    public function save(Employee $employee)
    {
        $model = new EmployeeModel();
    }
}