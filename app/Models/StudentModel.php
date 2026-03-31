<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table            = 'students';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // REQUIRED: Soft Delete (Step 9)
    protected $useSoftDeletes   = true; 

    // REQUIRED: Fields that can be filled (CRUD & API)
    protected $allowedFields    = ['name', 'email', 'phone'];

    // REQUIRED: Dates (for Soft Deletes to work)
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Search Logic (For Student 2 Role)
     * This helper function makes the Controller code much cleaner.
     */
    public function search($keyword)
    {
        return $this->table('students')->like('name', $keyword)->orLike('email', $keyword);
    }
}