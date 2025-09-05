<?php

namespace App\Services;

use App\Models\Products;

class ProductsService
{
    public function get($request = null)
    {
        $data = Products::where(['status' => 1])->get();
        return $data;
    }

    public function findById($code)
    {
        $data = Products::where(['code'=>$code,'status' => 1])->first();
        return $data;
    }
    public function insert($payload)
    {
        unset($payload['editable']);
        return Products::create($payload);
    }

    public function findByProducts($code){
        $data = Products::where(['category_code'=>$code, 'status'=>1])->get();
        return $data;
    }
    public function update($payload){
        unset($payload['editable']);
        $data = Products::where(['id'=>$payload['id']])->update($payload);
        return $data;
    }
    public function delete($id){
        $data = Products::destroy($id);
    }

}
