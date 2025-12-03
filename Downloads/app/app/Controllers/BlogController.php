<?php

namespace App\Controllers;

use App\Models\BlogModel;
use App\Models\CategoryModel;

class BlogController extends BaseController
{
    protected $blogModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->blogModel     = new BlogModel();
        $this->categoryModel = new CategoryModel();
        helper('text');
    }

    // Blog Listing
    public function index()
    {
        $data['title']      = "Our Blogs";
        $data['blogs']      = $this->blogModel
            ->select('blogs.*, categories.name as category_name, categories.slug as category_slug')
            ->join('categories', 'categories.id = blogs.category_id', 'left')
            ->orderBy('blogs.created_at', 'DESC')
            ->paginate(9); 
        $data['pager']      = $this->blogModel->pager;
        $data['categories'] = $this->categoryModel->findAll();

        return view('frontend/blogs/index', $data); 
    }

    // Blogs by Category
    public function category($slug)
    {
        $category = $this->categoryModel->where('slug', $slug)->first();
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Category not found");
        }

        $data['title']      = "Category: " . $category['name'];
        $data['blogs']      = $this->blogModel
            ->select('blogs.*, categories.name as category_name, categories.slug as category_slug')
            ->join('categories', 'categories.id = blogs.category_id', 'left')
            ->where('blogs.category_id', $category['id'])
            ->orderBy('blogs.created_at', 'DESC')
            ->paginate(9); // ✅ Paginate instead of findAll
        $data['pager']      = $this->blogModel->pager;
        $data['categories'] = $this->categoryModel->findAll();

        return view('frontend/blogs/index', $data);
    }

    // Blog Detail
    public function detail($slug)
    {
        // Fetch blog
        $blog = $this->blogModel
            ->select('blogs.*, categories.name as category_name, categories.slug as category_slug')
            ->join('categories', 'categories.id = blogs.category_id', 'left')
            ->where('blogs.slug', $slug)
            ->first();
    
        if (!$blog) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Blog not found");
        }
    
        // Fetch categories
        $categories = $this->categoryModel->findAll();
    
        // Prepare data
        $data = [
            'title'      => $blog['title'],
            'blog'       => $blog,
            'categories' => $categories
        ];
    
        // Close DB connections used by models
        $this->blogModel->db->close();
        $this->categoryModel->db->close();
    
        return view('frontend/blogs/detail', $data);
    }

}
