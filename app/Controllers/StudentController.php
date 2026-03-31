<?php

namespace App\Controllers;

use App\Models\StudentModel;

class StudentController extends BaseController
{
    // READ (with Search and Pagination)
    public function index()
    {
        $model = new StudentModel();
        
        // Get the search keyword from the URL (e.g., ?keyword=John)
        $keyword = $this->request->getVar('keyword');

        if ($keyword) {
            // Use the search helper we added to the Model
            $studentQuery = $model->search($keyword);
        } else {
            $studentQuery = $model;
        }

        // REQUIRED: Pagination (5 records per page)
        $data = [
            'students' => $studentQuery->paginate(5),
            'pager'    => $model->pager,
            'keyword'  => $keyword
        ];

        return view('students/index', $data);
    }

    // CREATE
    public function store()
    {
        $model = new StudentModel();
        
        $model->save([
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ]);

        return redirect()->to('/students')->with('status', 'Student added successfully!');
    }

    // EDIT (Show the form)
    public function edit($id = null)
    {
        $model = new StudentModel();
        $data['student'] = $model->find($id);
        
        if (!$data['student']) {
            return redirect()->to('/students')->with('error', 'Student not found');
        }

        return view('students/edit', $data);
    }

    // UPDATE (Save the changes)
    public function update($id = null)
    {
        $model = new StudentModel();
        
        $model->update($id, [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ]);

        return redirect()->to('/students')->with('status', 'Student updated successfully!');
    }

    // DELETE (Soft Delete)
    public function delete($id)
    {
        $model = new StudentModel();
        $model->delete($id); 

        return redirect()->to('/students')->with('status', 'Student moved to trash.');
    }
}