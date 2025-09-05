<?php

namespace App\Services;

use App\Models\Unit;

class UnitsService
{
    public function get($request = null)
    {
        $data = Unit::where(['status' => 1])->get();
        return $data;
    }
    public function findById($id){
        $data = Unit::where(['id'=>$id])->first();
        return $data;
    }
    public function create($payload)
    {
        unset($payload['editable']);
        $data = Unit::create($payload);
        return $data;
    }
    
    public function update($payload){
        unset($payload['editable']);
        $data = Unit::where(['id'=>$payload['id']])->update($payload);
        return $data;
    }
    public function delete($id){
        $data = Unit::destroy($id);
    }
}
