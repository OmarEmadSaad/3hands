@extends('layouts.app')

@section('content')
<div class="mt-6 overflow-x-auto">
    <h2 class="text-2xl md:text-3xl font-bold mb-4" data-translate="usersTitle">Users</h2>
    <table class="w-full table-auto border-collapse border border-gray-300 dark:border-gray-600 min-w-[600px] md:min-w-full">
        <thead class="bg-gray-100 dark:bg-gray-800">
            <tr>
                <th class="border px-4 py-2" data-translate="name">Name</th>
                <th class="border px-4 py-2" data-translate="email">Email</th>
                <th class="border px-4 py-2" data-translate="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- Example user data. Replace with your actual data source --}}
            @php
                $users = [
                    ['name' => 'Alice Smith', 'email' => 'alice@example.com'],
                    ['name' => 'Bob Johnson', 'email' => 'bob@example.com'],
                    ['name' => 'Charlie Brown', 'email' => 'charlie@example.com'],
                ];
            @endphp
            @foreach($users as $user)
            <tr class="hover:bg-gray-200 dark:hover:bg-gray-700">
                <td class="border px-4 py-2 user-name">{{ $user['name'] }}</td>
                <td class="border px-4 py-2 user-email">{{ $user['email'] }}</td>
                <td class="border px-4 py-2 flex gap-2 flex-wrap">
                    <button class="edit-btn px-2 py-1 bg-yellow-400 rounded" data-translate="edit">Edit</button>
                    <button class="delete-btn px-2 py-1 bg-red-500 text-white rounded" data-translate="delete">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
