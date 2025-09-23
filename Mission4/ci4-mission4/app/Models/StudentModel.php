<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table            = 'students';
    protected $primaryKey       = 'student_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'object';
    protected $allowedFields    = ['student_id', 'user_id', 'entry_year'];

    public function getAllStudentsWithDetails()
    {
        return $this->select('students.*, users.full_name')
                    ->join('users', 'users.user_id = students.user_id')
                    ->findAll();
    }
}