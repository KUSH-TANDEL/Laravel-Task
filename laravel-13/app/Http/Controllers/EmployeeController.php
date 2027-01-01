<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    function add(Request $req){
        $employee = new Employee();
        $employee->name = $req->name;
        $employee->email = $req->email;
        $employee->phone = $req->phone;
        
        if($employee->save()){
            return redirect("/show-employee");

        }else{
            return "failed to add data";
        }
    }

    function show(){
        $data = Employee::paginate(8);
        return view('show-employee', ["employees" => $data]);

    }

    function delete($id){
        Employee::find($id)->delete();
        return redirect("/show-employee");
    }


    function update($id){
        $data = Employee::find($id);
        return view('update-employee', ["emp" => $data]);
    }
    function updateDB(Request $req, $id){
        Employee::find($id)->update([
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone
        ]);

        return redirect("/show-employee");
    }

    function search(Request $req){
        $keyword = $req->query('search-name');
         if (empty($keyword)) {
        return response()->json([
            'message' => 'Please enter a search keyword'
        ]);
        }
        $data = Employee::where('name', 'like', "%$keyword%")->get();
        
        return view('show-employee', ["employees" => $data]);

    }



}
