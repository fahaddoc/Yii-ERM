<?php
namespace common\adaptors;

use common\entities\Employee;
use common\models\EmployeeModel;
use \common\repositories\EmployeeRepositoryInterface;
class YiiEmployeeRespository implements EmployeeRepositoryInterface {
    public function save(Employee $employee)
    {
        $model = new EmployeeModel();
        if($employee->id){
            $model = EmployeeModel::findOne($employee->id);
        }
        $model->name = $employee->name;
        $model->email = $employee->email;
        $model->position = $employee->position;
        $model->save();
        $employee->id = $model->id;
        $employee->createdAt = $model->created_at;
    }

    public function findById($id): ?Employee
    {
        $model = EmployeeModel::findOne($id);
        if(!$model) return null;
        return new Employee($model->name,$model->email,$model->position);
    }

    public function findAll(): array
    {
        $models = EmployeeModel::find()->all();
        $employee = [];
        foreach ($models as $model){
            $emp = new Employee($model->name,$model->email,$model->position);
            $emp->id = $model->id;
            $emp->createdAt = $model->created_at;
            $employee[] = $emp;
        }
        return $employee;
    }

    public function deleteById($id)
    {
        $model = EmployeeModel::findOne($id);
        if($model) $model->delete();
    }


}