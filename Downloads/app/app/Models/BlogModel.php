<?php 
namespace App\Models;

use CodeIgniter\Model;

class BlogModel extends Model
{
    protected $table = 'blogs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['category_id','title','slug','content','image','status'];
    protected $useTimestamps = true;

    // Get blogs with category name
    public function getBlogs($status = null)
    {
        $builder = $this->select('blogs.*, categories.name as category_name')
                        ->join('categories', 'categories.id = blogs.category_id');

        if ($status) {
            $builder->where('blogs.status', $status);
        }

        return $builder->orderBy('blogs.created_at','DESC')->findAll();
    }

    public function getBySlug($slug)
    {
        return $this->select('blogs.*, categories.name as category_name')
                    ->join('categories', 'categories.id = blogs.category_id')
                    ->where(['blogs.slug'=>$slug,'blogs.status'=>'published'])
                    ->first();
    }

    public function getByCategory($category_id)
    {
        return $this->select('blogs.*, categories.name as category_name')
                    ->join('categories', 'categories.id = blogs.category_id')
                    ->where(['blogs.category_id'=>$category_id,'blogs.status'=>'published'])
                    ->orderBy('blogs.created_at','DESC')
                    ->findAll();
    }
}
