<?php

namespace common\entities;

class Employee{
    public $id;
    public $name;
    public $email;
    public $position;
    public $createdAt;

    public function __construct($name,$email,$position){
        $this->name = $name;
        $this->email = $email;
        $this->position = $position;
    }

    // Validation
    public function validate(){
        if(empty($this->name) || empty($this->email)){
                throw new \Exception('Name and Email required!');
        }
    }

}