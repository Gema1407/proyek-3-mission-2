<?php

namespace App\Models;

use CodeIgniter\Model;

class TakesModel extends Model
{
    protected $table            = 'takes';
    protected $primaryKey       = 'id'; 
    protected $useAutoIncrement = true; 
    protected $returnType       = 'object';
    protected $allowedFields    = ['student_id', 'course_id', 'enroll_date'];

    public function hasEnrolled($studentId, $courseId)
    {
        return $this->where('student_id', $studentId)
                    ->where('course_id', $courseId)
                    ->countAllResults() > 0;
    }

        public function getEnrolledCourses($studentId)
{
    return $this->select('takes.*, courses.course_name, courses.credits')
                ->join('courses', 'courses.course_id = takes.course_id')
                ->where('takes.student_id', $studentId)
                ->findAll();
}
}