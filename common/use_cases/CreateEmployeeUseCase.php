<?php

use common\entities\Employee;
use \common\repositories\EmployeeRepositoryInterface;
class CreateEmployeeUseCase
{
    private $repo;

    public function __construct(EmployeeRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function execute($name,$email,$position)
    {
        $employee = new Employee($name,$email,$position);
        $employee->validate();
        $this->repo->save($employee);
        return $employee;
    }

}