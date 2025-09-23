<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model
{
     protected $table            = 'courses';
    protected $primaryKey       = 'course_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'object';
    
    protected $allowedFields    = ['course_id', 'course_name', 'credits'];
}
