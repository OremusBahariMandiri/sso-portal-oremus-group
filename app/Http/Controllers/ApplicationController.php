<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::orderBy('code')->paginate(15);
        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        return view('applications.form', ['item' => new Application()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['secret_key'])) {
            $data['secret_key'] = bin2hex(random_bytes(32));
        }
        Application::create($data);

        return redirect()->route('applications.index')->with('status', 'Aplikasi berhasil ditambahkan.');
    }

    public function edit(Application $application)
    {
        return view('applications.form', ['item' => $application]);
    }

    public function update(Request $request, Application $application)
    {
        $data = $this->validated($request);
        if (empty($data['db_password'])) {
            unset($data['db_password']);
        }
        if (empty($data['secret_key'])) {
            unset($data['secret_key']);
        }
        $application->update($data);

        return redirect()->route('applications.index')->with('status', 'Aplikasi berhasil diperbarui.');
    }

    public function destroy(Application $application)
    {
        $application->delete();
        return redirect()->route('applications.index')->with('status', 'Aplikasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'base_url' => 'required|string|max:255',
            'callback_path' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'db_connection' => 'nullable|string|max:50',
            'db_host' => 'nullable|string|max:255',
            'db_port' => 'nullable|string|max:10',
            'db_database' => 'nullable|string|max:255',
            'db_username' => 'nullable|string|max:255',
            'db_password' => 'nullable|string',
            'db_table' => 'nullable|string|max:255',
            'db_identity_column' => 'nullable|string|max:255',
            'secret_key' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
    }
}
