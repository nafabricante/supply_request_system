<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SupplyRequest extends Model
{
    public function getAllRequests(){
        return DB::select('SELECT rf.*, u.username as requesterName, si.itemName, si.quantity as availableStock 
        FROM request_form rf 
        JOIN user u ON rf.requesterID = u.userid 
        JOIN supplyItems si ON rf.itemID = si.itemID 
        ORDER BY rf.created_at DESC');
    }

    public function getRequestsByUser($requesterID){
        return DB::select('SELECT rf.*, u.username as requesterName, si.itemName, si.quantity as availableStock 
        FROM request_form rf 
        JOIN user u ON rf.requesterID = u.userid 
        JOIN supplyItems si ON rf.itemID = si.itemID 
        WHERE rf.requesterID = ? 
        ORDER BY rf.created_at DESC', [$requesterID]);
    }

    public function getPendingRequests(){
        return DB::select('SELECT rf.*, u.username as requesterName, si.itemName, si.quantity as availableStock 
        FROM request_form rf 
        JOIN user u ON rf.requesterID = u.userid 
        JOIN supplyItems si ON rf.itemID = si.itemID 
        WHERE rf.request_status = "pending" 
        ORDER BY rf.created_at DESC');
    }

    public function getRequestById($formID){
        return DB::select('SELECT rf.*, u.username as requesterName, si.itemName, si.quantity as availableStock 
        FROM request_form rf 
        JOIN user u ON rf.requesterID = u.userid 
        JOIN supplyItems si ON rf.itemID = si.itemID 
        WHERE rf.formID = ?', [$formID]);
    }

    public function createRequest($requesterID, $itemID, $quantity, $purpose){
        return DB::insert('INSERT INTO request_form (requesterID, itemID, quantity, purpose, request_status, created_at, updated_at) 
        VALUES(?, ?, ?, ?, "pending", NOW(), NOW())', [$requesterID, $itemID, $quantity, $purpose]);
    }

    public function updateRequest($formID, $itemID, $quantity, $purpose){
        return DB::update('UPDATE request_form SET itemID = ?, quantity = ?, purpose = ?, updated_at = NOW() 
        WHERE formID = ?', [$itemID, $quantity, $purpose, $formID]);
    }

    public function approveRequest($formID, $approvedByID){
        return DB::update('UPDATE request_form SET request_status = "approved", approvedByID = ?, updated_at = NOW() 
        WHERE formID = ?', [$approvedByID, $formID]);
    }

    public function declineRequest($formID){
        return DB::update('UPDATE request_form SET request_status = "declined", updated_at = NOW() 
        WHERE formID = ?', [$formID]);
    }

    public function fulfillRequest($formID){
        return DB::update('UPDATE request_form SET request_status = "fulfilled", updated_at = NOW() 
        WHERE formID = ?', [$formID]);
    }

    public function cancelRequest($formID){
        return DB::delete('DELETE FROM request_form WHERE formID = ? AND request_status = "pending"', [$formID]);
    }

    public function deleteRequest($formID){
        return DB::delete('DELETE FROM request_form WHERE formID = ?', [$formID]);
    }
}
