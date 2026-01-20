<?php
namespace common\repositories;

use common\entities\Employee;

interface EmployeeRepositoryInterface{
    public function save(Employee $employee);
    public function findById($id): ?Employee;
    public function findAll(): array;
    public function deleteById($id);

}