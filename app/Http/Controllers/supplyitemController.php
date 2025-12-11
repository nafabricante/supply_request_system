<?php

namespace App\Http\Controllers;

use App\Models\SupplyItem;
use Illuminate\Http\Request;

class SupplyItemController extends Controller
{
    public function index(){
        $model = new SupplyItem();
        $items = $model->getAllItems();
        $data = ['items' => $items];
        return view('admin/items/index', $data);
    }

    public function add(){
        return view('admin/items/add');
    }

    public function create(Request $request){
        $itemName = $request->input('itemName');
        $category = $request->input('category');
        $quantity = $request->input('quantity');
        $adminID = session()->get('userid');

        $model = new SupplyItem();
        $model->createItem($itemName, $category, $quantity, $adminID);
        return redirect('/admin/items')->with('success', 'Item created successfully');
    }

    public function edit($id){
        $model = new SupplyItem();
        $item = $model->getItemById($id);
        if(empty($item)){
            return redirect('/admin/items')->with('error', 'Item not found');
        }
        return view('admin/items/edit', ['item' => $item[0]]);
    }

    public function update(Request $request, $id){
        $itemName = $request->input('itemName');
        $category = $request->input('category');
        $quantity = $request->input('quantity');

        $model = new SupplyItem();
        $model->updateItem($id, $itemName, $category, $quantity);
        return redirect('/admin/items')->with('success', 'Item updated successfully');
    }

    public function delete($id){
        $model = new SupplyItem();
        $model->deleteItem($id);
        return redirect('/admin/items')->with('success', 'Item deleted successfully');
    }
}
