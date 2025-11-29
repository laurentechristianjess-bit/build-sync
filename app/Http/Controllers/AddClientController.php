<?php namespace App\Http\Controllers;

use App\User;
use App\ClientPassword;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;

class AddClientController extends Controller
{
    
    public function index()
    {
        return view('add-client.index');
    }

    
        public function getData()
    {
        $clients = User::join('client_passwords', 'users.id', '=', 'client_passwords.client_id')
            ->select(
                'users.id',
                'users.first_name',
                'users.last_name',
                'users.username',
                'client_passwords.plain_password'
            );

        return Datatables::of($clients)
            ->addColumn('full_name', function ($row) {
                return trim($row->first_name . ' ' . $row->last_name);
            })
            ->addColumn('action', function ($row) {
                $editBtn = '<button class="btn btn-sm bi bi-pencil-square editBtn" data-id="' . (int)$row->id . '"></button>';
                $deleteBtn = '<button class="btn btn-sm bi bi-trash-fill deleteBtn" data-id="' . (int)$row->id . '"></button>';
                return $editBtn . ' ' . $deleteBtn;
            })
            ->escapeColumns([]) 
            ->make(true);
    }

    
    public function addClient(Request $request)
    {
        $this->validate($request, [
            'first_name' => 'required',
            'last_name'  => 'required',
            'username'   => 'required|unique:users,username',
            'password'   => 'required',
        ]);

        $user = new User;
        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->username   = $request->username;
        $user->password   = bcrypt($request->password);
        $user->save();

        ClientPassword::create([
            'client_id'      => $user->id,
            'plain_password' => $request->password,
        ]);

        return redirect()->back()->with('success', 'Client added successfully!');
    }

        public function delete($id)
    {
        $client = User::find($id);

        if ($client) {
            
            ClientPassword::where('client_id', $client->id)->delete();
            $client->delete();

            return response()->json(['message' => 'Client deleted successfully.']);
        }

        return response()->json(['message' => 'Client not found.'], 404);
    }
        public function edit($id)
    {
        $client = User::join('client_passwords', 'users.id', '=', 'client_passwords.client_id')
            ->where('users.id', $id)
            ->select('users.id', 'users.first_name', 'users.last_name', 'users.username', 'client_passwords.plain_password')
            ->first();

        if (!$client) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        return response()->json($client);
    }

    public function update($id, Request $request)
    {
        $client = User::find($id);

        if (!$client) {
            return response()->json(['error' => 'Client not found.'], 404);
        }

        
        $this->validate($request, [
            'first_name'     => 'required',
            'last_name'      => 'required',
            'username'       => 'required',
            'plain_password' => 'required',
        ]);

       
        $client->first_name = $request->first_name;
        $client->last_name  = $request->last_name;
        $client->username   = $request->username;
        $client->password   = bcrypt($request->plain_password); 
        $client->save();

        
        $password = ClientPassword::where('client_id', $id)->first();
        if ($password) {
            $password->plain_password = $request->plain_password;
            $password->save();
        }

        return response()->json(['success' => 'Client updated successfully.']);
    }


}
