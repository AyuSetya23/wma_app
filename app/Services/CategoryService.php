<?php
namespace App\Services;

use App\Models\Category;

class CategoryService{
    public function get($request = null)
    {
        $data = Category::where(['status' => 1])->get();
        return $data;
    }

    public function insert($payload){
        unset($payload['editable']);
        $data = Category::insert($payload);
        return $data;
    }
    public function delete($id){
        $data = Category::destroy($id);
    }
    
    public function findById($id){
        $data = Category::where(['id'=>$id])->first();
        return $data;
    }
    public function update($payload){
        unset($payload['editable']);
        $data = Category::where(['id'=>$payload['id']])->update($payload);
        return $data;
    }

}
