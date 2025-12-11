<?php

namespace App\Http\Controllers;

use App\Models\SupplyRequest;
use App\Models\SupplyItem;
use Illuminate\Http\Request;

class SupplyRequestController extends Controller
{
    public function index(){
        $userid = session()->get('userid');
        $userRole = session()->get('role');
        $model = new SupplyRequest();
        
        if($userRole === 'requester'){
            $requests = $model->getRequestsByUser($userid);
        } else if($userRole === 'supplystaff'){
            $requests = $model->getAllRequests();
        } else {
            $requests = $model->getAllRequests();
        }
        
        return view('requests/index', ['requests' => $requests, 'userRole' => $userRole]);
    }

    public function create(){
        $itemModel = new SupplyItem();
        $items = $itemModel->getAllItems();
        return view('requests/create', ['items' => $items]);
    }

    public function store(Request $request){
        $itemID = $request->input('itemID');
        $quantity = $request->input('quantity');
        $purpose = $request->input('purpose');
        $requesterID = session()->get('userid');

        $itemModel = new SupplyItem();
        $item = $itemModel->getItemById($itemID);
        
        if(empty($item) || $item[0]->quantity < $quantity){
            return redirect('/requests/create')->with('error', 'Insufficient stock available');
        }

        $model = new SupplyRequest();
        $model->createRequest($requesterID, $itemID, $quantity, $purpose);
        return redirect('/requests')->with('success', 'Request created successfully');
    }

    public function view($id){
        $model = new SupplyRequest();
        $requestData = $model->getRequestById($id);
        if(empty($requestData)){
            return redirect('/requests')->with('error', 'Request not found');
        }
        return view('requests/view', ['request' => $requestData[0]]);
    }

    public function approve(Request $request, $id){
        $approvedByID = session()->get('userid');
        $model = new SupplyRequest();
        $model->approveRequest($id, $approvedByID);
        return redirect('/requests')->with('success', 'Request approved');
    }

    public function decline($id){
        $model = new SupplyRequest();
        $model->declineRequest($id);
        return redirect('/requests')->with('success', 'Request declined');
    }

    public function fulfill($id){
        $model = new SupplyRequest();
        $requestData = $model->getRequestById($id);
        
        if(empty($requestData)){
            return redirect('/requests')->with('error', 'Request not found');
        }

        $itemModel = new SupplyItem();
        $itemModel->updateStock($requestData[0]->itemID, $requestData[0]->quantity);
        
        $model->fulfillRequest($id);
        return redirect('/requests')->with('success', 'Request fulfilled and stock updated');
    }

    public function cancel($id){
        $model = new SupplyRequest();
        $model->cancelRequest($id);
        return redirect('/requests')->with('success', 'Request cancelled');
    }

    public function delete($id){
        $model = new SupplyRequest();
        $model->deleteRequest($id);
        return redirect('/requests')->with('success', 'Request deleted');
    }
}