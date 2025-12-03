<?php 
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data['categories'] = $this->categoryModel->findAll();
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'name' => [
                'rules' => 'required|is_unique[categories.name]',
                'errors' => [
                    'required'  => 'Category name is required.',
                    'is_unique' => 'This category already exists.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $slug = url_title($this->request->getPost('name'), '-', true);

        $this->categoryModel->save([
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
        ]);

        return redirect()->to('/admin/categories')->with('success','Category created successfully!');
    }

    public function edit($id)
    {
        $data['category'] = $this->categoryModel->find($id);
        return view('admin/categories/edit', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();

        $rules = [
            'name' => [
                'rules' => "required|is_unique[categories.name,id,{$id}]",
                'errors' => [
                    'required'  => 'Category name is required.',
                    'is_unique' => 'This category already exists.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $slug = url_title($this->request->getPost('name'), '-', true);

        $this->categoryModel->update($id, [
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
        ]);

        return redirect()->to('/admin/categories')->with('success','Category updated successfully!');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success','Category deleted successfully!');
    }
}
