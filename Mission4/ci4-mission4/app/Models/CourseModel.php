<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model
{

     public function getAvailableCoursesForStudent($studentId)
    {
        $enrolledCourseIds = $this->db->table('takes')
                                  ->select('course_id')
                                  ->where('student_id', $studentId)
                                  ->get()
                                  ->getResultArray();

    $ids = array_column($enrolledCourseIds, 'course_id');

    if (empty($ids)) {
        return $this->findAll();
    }
    return $this->whereNotIn('course_id', $ids)
               ->findAll();
    }
     protected $table            = 'courses';
    protected $primaryKey       = 'course_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'object';
    
    protected $allowedFields    = ['course_id', 'course_name', 'credits'];
}
