<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LokasiMesin;
use App\Models\Mesin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with(['lokasiMesin', 'mesin']); // Eager load relasi mesin juga

        // Filter berdasarkan role jika ada
        $selectedRoleFilter = $request->query('role_filter');
        if ($selectedRoleFilter) {
            $query->where('role', $selectedRoleFilter);
        }

        // Filter berdasarkan kata kunci pencarian jika ada
        $searchKeyword = $request->query('search');
        if ($searchKeyword) {
            $query->where(function ($q) use ($searchKeyword) {
                $q->where('name', 'like', '%' . $searchKeyword . '%')
                ->orWhere('email', 'like', '%' . $searchKeyword . '%')
                ->orWhere('nrp', 'like', '%' . $searchKeyword . '%');
            });
        }

        $users = $query->orderBy('name', 'asc')->paginate(10)->appends($request->query()); 
        
        $roles = ['Operator', 'Teknisi', 'MaintenanceEngineer', 'Admin'];

        return view('admin.users.index', [
            'title' => 'Manajemen Pengguna',
            'users' => $users,
            'roles' => $roles,
            'selectedRoleFilter' => $selectedRoleFilter,
            'searchKeyword' => $searchKeyword
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lokasiMesins = LokasiMesin::orderBy('namaLokasi', 'asc')->get();
        $mesins = Mesin::with('lokasiMesin')->orderBy('namaMesin', 'asc')->get();
        $roles = ['Operator', 'Teknisi', 'MaintenanceEngineer', 'Admin'];

        return view('admin.users.create', [
            'title' => 'Tambah Pengguna Baru',
            'lokasiMesins' => $lokasiMesins,
            'mesins' => $mesins,
            'roles' => $roles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', Rule::in(['Operator', 'Teknisi', 'MaintenanceEngineer', 'Admin'])],
            'lokasi_id' => ['nullable', 'exists:lokasi_mesins,lokasiID'],
            'machine_id' => ['nullable', 'exists:mesins,mesinID'],
            'nrp' => ['required', 'string', 'max:255', 'unique:users,nrp'],
            'nomorTelepon' => ['nullable', 'string', 'max:20'],
        ]);

        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => $validatedData['role'],
            'machine_id' => ($validatedData['role'] === 'Operator') ? $validatedData['machine_id'] : null,
            'lokasi_id' => ($validatedData['role'] === 'Teknisi') ? $validatedData['lokasi_id'] : null,
            'nrp' => $validatedData['nrp'],
            'nomorTelepon' => $validatedData['nomorTelepon'] ?? null,
            'email_verified_at' => now(),
        ]);
        return redirect()->route('admin.users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $lokasiMesins = LokasiMesin::orderBy('namaLokasi', 'asc')->get();
        $mesins = Mesin::with('lokasiMesin')->orderBy('namaMesin', 'asc')->get();
        $roles = ['Operator', 'Teknisi', 'MaintenanceEngineer', 'Admin'];
        $title = 'Edit Pengguna: ' . $user->name;

        return view('admin.users.edit', compact('user', 'lokasiMesins', 'mesins', 'roles', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in(['Operator', 'Teknisi', 'MaintenanceEngineer', 'Admin'])],
            'lokasi_id' => ['nullable', 'exists:lokasi_mesins,lokasiID'],
            'machine_id' => ['nullable', 'exists:mesins,mesinID'],
            'nrp' => ['required', 'string', 'max:255', Rule::unique('users', 'nrp')->ignore($user->id, 'id')],
            'nomorTelepon' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->role = $validatedData['role'];
        $user->machine_id = ($validatedData['role'] === 'Operator') ? $validatedData['machine_id'] : null;
        $user->lokasi_id = ($validatedData['role'] === 'Teknisi') ? $validatedData['lokasi_id'] : null;
        $user->nrp = $validatedData['nrp'];
        $user->nomorTelepon = $validatedData['nomorTelepon'] ?? null;

        if (!empty($validatedData['password'])) {
            $user->password = Hash::make($validatedData['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        try {
            $userName = $user->name;
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', "Pengguna '{$userName}' berhasil dihapus.");
        } catch (\Exception $e) {
            Log::error("Error menghapus pengguna ID {$user->id}: " . $e->getMessage());
            return redirect()->route('admin.users.index')->with('error', 'Terjadi kesalahan saat mencoba menghapus pengguna.');
        }
    }

    public function getMachinesByLocation(Request $request)
    {
        // Validasi bahwa request memiliki lokasiID
        $validated = $request->validate([
            'lokasiID' => 'required|exists:lokasi_mesins,lokasiID'
        ]);

        $mesins = \App\Models\Mesin::where('lokasiID', $validated['lokasiID'])
                                    ->select('mesinID', 'namaMesin', 'kodeMesin')
                                    ->orderBy('namaMesin', 'asc')
                                    ->get();

        return response()->json($mesins);
    }
}