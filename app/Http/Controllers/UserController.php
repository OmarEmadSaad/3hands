<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function index()
    {
        $users = Cache::remember('fakestore_users', 3600, function () {
            $response = Http::get('https://fakestoreapi.com/users');

            if ($response->successful()) {
                return collect($response->json())->map(function ($user) {
                    return [
                        'name' => ($user['name']['firstname'] ?? '') . ' ' . ($user['name']['lastname'] ?? ''),
                        'email' => $user['email'] ?? '',
                    ];
                })->toArray();
            }

            return [];
        });

        return view('users', compact('users'));
    }
}
