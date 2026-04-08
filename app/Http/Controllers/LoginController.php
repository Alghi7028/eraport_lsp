<?php

namespace App\Http\Controllers;
// use App\Models\kelas;
// use App\Models\siswa;
// use App\Models\walas;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Hash;
use App\Models\walas;
use App\Models\siswa;
use App\Models\kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class LoginController extends Controller
{


public function index(){
    return view('login');

}

public function loginwalas(Request $request){
    $walas = walas::where('nig', $request->txt_nig)->first();
    if(!$walas || !Hash::check($request->txt_password, $walas->password)){
        return redirect()->back()->with('error', 'nig atau password salah');
    }

    $kelas = kelas::where('id', $walas->kelas_id)->first();
    session([
        'role' => 'walas',
        'id' => $walas->id,
        'nig' => $walas->nig,
        'nama' => $walas->nama_walas,
        'kelas_id' => $walas->kelas_id,
        'nama_kelas' => $kelas ? $kelas->nama_kelas : 'kelas tidak ditemukan'
    ]);

    return redirect('/nilai-raport/index');

}

public function loginsiswa(Request $request){
    $siswa = siswa::where('nis', $request->txt_nis)->first();
    if(!$siswa || !Hash::check($request->txt_password, $siswa->password)){
        return redirect()->back()->with('error', 'nis atau password salah');
    }

    $kelas = kelas::where('id', $siswa->kelas_id)->first();
    session([
        'role' => 'murid',
        'id' => $siswa->id,
        'nis' => $siswa->nis,
        'nama' => $siswa->nama_siswa,
        'kelas_id' => $siswa->kelas_id,
        'nama_kelas' => $kelas ? $kelas->nama_kelas : 'kelas tidak ditemukan'
    ]);

return redirect('/nilai-raport/show');

}

public function logout(){
    session()->flush();
    return redirect('/');
}
    //  public function index()
    // {
    //     return view('login');

    // }

    //     public function loginwalas(Request $request)
    //     {

    //         $walas = walas::where('nig', $request->txt_nig)->first();

    //         if (!$walas || !Hash::check($request->txt_password, $walas->password)){
    //             return redirect()->back()->with('error', 'NIG atau password salah');
    //         }

    //         $kelas = kelas::where('id', $walas->kelas_id)->first();

    //         session([
    //             'role' => 'walas',
    //             'id' => $walas->id,
    //             'nig' => $walas->nig,
    //             'nama' => $walas->nama_walas,
    //             'kelas_id' => $walas->kelas_id,
    //             'nama_kelas' => $kelas ? $kelas->nama_kelas : 'Kelas Belum ditentukan'

    //         ]);
    //         return redirect('nilai-raport/index');

    //     }
    //     public function loginsiswa(Request $request)
    //     {

    //         $siswa = siswa::where('nis', $request->txt_nis)->first();
    //         if(!$siswa || !Hash::check($request->txt_password, $siswa->password)){
    //             return redirect()->back()->with('error', 'NIS atau Password salah');
    //         }

    //         $kelas = kelas::where('id', $siswa->kelas_id)->first();
    //         session([
    //             'role' => 'murid',
    //             'id' => $siswa->id,
    //             'nis' => $siswa->nis,
    //             'nama' => $siswa->nama_siswa,
    //             'kelas_id' => $siswa->kelas_id,
    //             'nama_kelas' => $siswa ? $kelas->nama_kelas : 'Kelas Belum Ditentukan',
    //         ]);
    //         return redirect('nilai-raport/show');
    //     }

    //     public function logout(){
    //         session()->flush();
    //         return redirect('/');
    //     }
}




