<?php 
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Models\CategoryModel;

class BlogController extends BaseController
{
    protected $blogModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->blogModel = new BlogModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data['blogs'] = $this->blogModel->getBlogs();
        return view('admin/blogs/index', $data);
    }

    public function create()
    {
        $data['categories'] = $this->categoryModel->getAll();
        return view('admin/blogs/create', $data);
    }

    public function store()
    {
        $slug = url_title($this->request->getPost('title'), '-', true);

        $this->blogModel->save([
            'category_id' => $this->request->getPost('category_id'),
            'title'       => $this->request->getPost('title'),
            'slug'        => $slug,
            'content'     => $this->request->getPost('content'),
            'status'      => $this->request->getPost('status'),
            'image'       => $this->uploadImage()
        ]);

        return redirect()->to('/admin/blogs')->with('success','Blog created successfully!');
    }

    public function edit($id)
    {
        $data['categories'] = $this->categoryModel->getAll();
        $data['blog'] = $this->blogModel->find($id);
        return view('admin/blogs/edit', $data);
    }

    public function update($id)
    {
        $slug = url_title($this->request->getPost('title'), '-', true);

        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'title'       => $this->request->getPost('title'),
            'slug'        => $slug,
            'content'     => $this->request->getPost('content'),
            'status'      => $this->request->getPost('status'),
        ];

        if ($file = $this->uploadImage()) {
            $data['image'] = $file;
        }

        $this->blogModel->update($id, $data);

        return redirect()->to('/admin/blogs')->with('success','Blog updated successfully!');
    }

    public function delete($id)
    {
        $this->blogModel->delete($id);
        return redirect()->to('/admin/blogs')->with('success','Blog deleted successfully!');
    }

    private function uploadImage()
    {
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/blogs', $newName);
            return $newName;
        }
        return null;
    }
}
