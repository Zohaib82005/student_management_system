  @extends('layouts/layout')
 @section('styles')
 <style>
  table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        thead {
            background-color: #4A90E2;
            color: #fff;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #eef6fc;
        }

        .status-active {
            color: #155724;
            background-color: #d4edda;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 0.9em;
        }

        .status-inactive {
            color: #721c24;
            background-color: #f8d7da;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 0.9em;
        }

        .role-badge {
            color: #fff;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.85em;
            text-transform: capitalize;
        }

        .role-admin {
            background-color: #f39c12;
        }

        .role-user {
            background-color: #3498db;
        }

        .btn-edit {
            background-color: #2ecc71;
            color: #fff;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-edit:hover {
            background-color: #27ae60;
        }
    </style>
@stop
 @section('content')
     <table class="table-auto border-collapse border border-gray-300 w-full">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">#</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Email</th>
            <th class="border px-4 py-2">Status</th>
            <th class="border px-4 py-2">Role</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $index => $user)
            <tr class="{{ $index % 2 == 0 ? 'bg-gray-50' : '' }}">
                <td class="border px-4 py-2">{{ $index + 1 }}</td>
                <td class="border px-4 py-2">{{ $user->name }}</td>
                <td class="border px-4 py-2">{{ $user->email }}</td>
                <td class="border px-4 py-2">
                    @if($user->status  == 1)
                        <span class="text-green-600 font-semibold">Approved</span>
                    @else
                        <span class="text-red-600 font-semibold">Not Approved</span>
                    @endif
                </td>
                <td class="border px-4 py-2">{{ ucfirst($user->role) }}</td>
                <td class="border px-4 py-2">
                     @if($user->status  == 1)
                         
				<a href="{{ url('/admin/approve',$user->id) }}" 
                       class="bg-blue-500 hover:bg-blue-700   font-bold py-1 px-3 rounded">
                        Block 
                    </a>
					 @else
                     <a href="{{ url('/admin/approve', $user->id) }}" 
                       class="bg-blue-500 hover:bg-blue-700   font-bold py-1 px-3 rounded">
                        Edit (Not Approved)
                    </a>   

					@endif
					
					
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
    @stop    

    

    