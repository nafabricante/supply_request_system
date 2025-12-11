<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SupplyItem extends Model
{
    public function getAllItems(){
        return DB::select('SELECT * FROM supplyItems');
    }

    public function getItemById($itemID){
        return DB::select('SELECT * FROM supplyItems WHERE itemID = ?', [$itemID]);
    }

    public function createItem($itemName, $category, $quantity, $adminID){
        return DB::insert('INSERT INTO supplyItems (itemName, category, quantity, adminID, created_at, updated_at) 
        VALUES(?, ?, ?, ?, NOW(), NOW())', [$itemName, $category, $quantity, $adminID]);
    }

    public function updateItem($itemID, $itemName, $category, $quantity){
        return DB::update('UPDATE supplyItems SET itemName = ?, category = ?, quantity = ?, updated_at = NOW() 
        WHERE itemID = ?', [$itemName, $category, $quantity, $itemID]);
    }

    public function deleteItem($itemID){
        return DB::delete('DELETE FROM supplyItems WHERE itemID = ?', [$itemID]);
    }

    public function updateStock($itemID, $quantity){
        return DB::update('UPDATE supplyItems SET quantity = quantity - ?, updated_at = NOW() 
        WHERE itemID = ?', [$quantity, $itemID]);
    }
}
