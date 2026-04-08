<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\walas;
use App\Models\nilai;
use App\Models\siswa;
use App\Models\kelas;

class NilaiController extends Controller
{
public function index() {
    $walas = walas::find(session('id'));
    if(!$walas){
        return back()->with('error', 'data walas tidak valid');
    }
    $data_nilai = nilai::whereHas('siswa', function ($query) use ($walas){
        $query->where('kelas_id', $walas->kelas_id);
    })->with('siswa')->get();
    $kelas = kelas::where('id', session('id'))->first();
    return view('nilai.index', compact('data_nilai', 'kelas'));
}

    // public function index()
    // {
    //     $walas = walas::find(session('id'));

    //     if (!$walas) {
    //         return back()->with('error', 'Data wali kelas tidak ditemukan');
    //     }

    //     $data_nilai = nilai::whereHas('siswa', function ($query) use ($walas){
    //         $query->where('kelas_id', $walas->kelas_id);
    //     })->with('siswa')->get();
    //     $kelas =  kelas::where('id', session('id'))->first();

    //     return view('nilai.index', compact(['data_nilai', 'kelas']));
    // }



public function create(){
    $walas = walas::find(session('id'));
    $nilai = nilai::pluck('siswa_id');

    $siswa = siswa::where('kelas_id', $walas->kelas_id)->whereNotIn('id', $nilai)->get();
    return view('nilai.create', [
        'siswa' =>$siswa
    ]);
}



    // public function create(){
    //     $walas = walas::find(session('id'));
    //     $nilai= nilai::pluck('siswa_id');

    //     $siswa = siswa::where('kelas_id', $walas->kelas_id)->whereNotIn('id', $nilai)->get();
    //     return view('nilai.create', [
    //         'siswa' => $siswa
    //     ]);

    // }






public function store(Request $request){
    $data_nilai = $request->validate([
        'siswa_id' => ['required'],
        'matematika' => ['required'],
        'indonesia' => ['required'],
        'inggris' => ['required'],
        'kejuruan' => ['required'],
        'pilihan' => ['required']
    ]);
    $data_nilai['walas_id'] = session('id');
    $data_nilai['siswa_id'] = $request->siswa_id;
    $data_nilai['rata_rata'] = round((
        $data_nilai['matematika'] +
        $data_nilai['indonesia'] +
        $data_nilai['inggris'] +
        $data_nilai['kejuruan'] +
        $data_nilai['pilihan']

    )/5);
    $cek_nilai = nilai::where('siswa_id', $request->siswa_id)->first();
    if($cek_nilai){
        return back()->with('error', 'data nilai sudah tersedia');
    }else{
        nilai::create($data_nilai);
}}
    // public function store(Request $request)
    // {
    //     $data_nilai = $request->validate([
    //         'siswa_id' => ['required'],
    //         'matematika' => ['required'],
    //         'indonesia' => ['required'],
    //         'inggris' => ['required'],
    //         'kejuruan' => ['required'],
    //         'pilihan' => ['required']

    //     ]);
    //     $data_nilai['walas_id'] = session('id');
    //     $data_nilai['siswa_id'] = $request->siswa_id;
    //     $data_nilai['rata_rata'] = round((
    //         $data_nilai['matematika'] +
    //         $data_nilai['indonesia'] +
    //         $data_nilai['inggris'] +
    //         $data_nilai['kejuruan'] +
    //         $data_nilai['pilihan']

    //     ) / 5);
    //     $cek_nilai = nilai::where('siswa_id', $request->siswa_id)->first();

    //     if($cek_nilai){
    //         return back()->with('error', 'Data nilai untuk siswa tersebut sudah ada');

    //     }else{
    //         nilai::create($data_nilai);
    //         return redirect("/nilai-raport/index")->with('success', 'Data nilai berhasil ditambahakan');
    //     }

    // }




public function edit(nilai $nilai){
    $walas = walas::find(session('id'));
    $siswa = siswa::where('id', $nilai->siswa_id)->first();
    return view('nilai.edit', [
        'nilai' => $nilai,'
        siswa
    ' =>$siswa]);
}

    // public function edit(nilai $nilai)
    // {
    //     $walas = walas::find(session('id'));
    //     $siswa = siswa::where('id', $nilai->siswa_id)->first();

    //     return view('nilai.edit', [
    //         'nilai' => $nilai,
    //         'siswa' => $siswa
    //     ]);
    // }








public function update (Request $request, nilai $nilai){
    $data_nilai = $request->validate([
        'siswa_id' => ['required', 'numeric'],
        'matematika' => ['required', 'numeric'],
        'indonesia' => ['required', 'numeric'],
        'inggris' => ['required', 'numeric'],
        'kejuruan' => ['required', 'numeric'],
        'pilihan' => ['required', 'numeric']
    ]);

    $data_nilai['walas_id'] = session('id');

    $data_nilai['rata_rata'] = round((
        $data_nilai['matematika'] +
        $data_nilai['indonesia'] +
        $data_nilai['inggris'] +
        $data_nilai['kejuruan'] +
        $data_nilai['pilihan']
    ));
        $nilai->update($data_nilai);
        return redirect('/nilai-raport/index')->with('succes', 'data nilai berhasil ditambahkan');


}






    // public function update(Request $request, nilai $nilai)
    // {
    //     $data_nilai = $request->validate([
    //         'siswa_id' =>['required'],
    //         'matematika' =>['required', 'numeric'],
    //         'indonesia' =>['required', 'numeric'],
    //         'inggris' =>['required', 'numeric'],
    //         'kejuruan' =>['required', 'numeric'],
    //         'pilihan' =>['required', 'numeric'],

    //     ]);
    //     $data_nilai['walas_id'] = session('id');
    //     $data_nilai['rata_rata']= round((
    //         $data_nilai['matematika'] +
    //         $data_nilai['indonesia'] +
    //         $data_nilai['inggris'] +
    //         $data_nilai['kejuruan'] +
    //         $data_nilai['pilihan']

    //     ) / 5);
    //     $nilai->update($data_nilai);
    //     return redirect("/nilai-raport/index")->with('success', 'Data nilai berhasil diubah');
    // }


public function shownilai($id){
    $siswa = siswa::with('nilai', 'kelas')->find($id);
    $nilai = optional($siswa->nilai)->first();
    $walas = walas::with('walas')->first();

    $data_nilai = [
        'matematika' => [
        'nilai' => $nilai->matematika ?? 'data tidak tersedia',
        'grade' => $nilai ? $this->grademapel($nilai->matematika) : 'N/A'
        ],
        'indonesia' => [
        'nilai' => $nilai->indonesia ?? 'data tidak tersedia',
        'grade' => $nilai ? $this->grademapel($nilai->indonesia) : 'N/A'
        ],
        'inggris' => [
        'nilai' => $nilai->inggris ?? 'data tidak tersedia',
        'grade' => $nilai ? $this->grademapel($nilai->inggris) : 'N/A'
        ],
        'kejuruan' => [
        'nilai' => $nilai->matematika ?? 'data tidak tersedia',
        'grade' => $nilai ? $this->grademapel($nilai->matematika) : 'N/A'
        ],
        'rata_rata' => [
        'nilai' => $nilai->rata_rata ?? 'data tidak tersedia',
        'grade' => $nilai ? $this->grademapel($nilai->rata_rata) : 'N/A'
        ],
    ];
    return view('nilai.show',[
        'siswa' => $siswa,
        'data_nilai' => $data_nilai,
        'walas' => $walas
    ]);
}
    // public function shownilai($id)
    // {


    //     $siswa = siswa::with(['kelas', 'nilai'])->find($id);

    //     $nilai = optional($siswa->nilai)->first();

    //     $walas = nilai::with('walas')->first();

    //     $data_nilai = [
    //         'matematika' => [
    //             'nilai' => $nilai->matematika ?? 'Data tidak tersedia',
    //             'grade' => $nilai ? $this->grademapel($nilai->matematika) : 'N/A'
    //         ],
    //         'indonesia' => [
    //             'nilai' => $nilai->indonesia ?? 'Data tidak tersedia',
    //             'grade' => $nilai ? $this->grademapel($nilai->indonesia) : 'N/A'
    //         ],
    //         'inggris' => [
    //             'nilai' => $nilai->inggris ?? 'Data tidak tersedia',
    //             'grade' => $nilai ? $this->grademapel($nilai->inggris) : 'N/A'
    //         ],
    //         'kejuruan' => [
    //             'nilai' => $nilai->kejuruan ?? 'Data tidak tersedia',
    //             'grade' => $nilai ? $this->grademapel($nilai->kejuruan) : 'N/A'
    //         ],
    //         'pilihan' => [
    //             'nilai' => $nilai->pilihan ?? 'Data tidak tersedia',
    //             'grade' => $nilai ? $this->grademapel($nilai->pilihan) : 'N/A'
    //         ],
    //         'rata_rata' => [
    //             'nilai' => $nilai->rata_rata ?? 'Data tidak tersedia',
    //             'grade' => $nilai ? $this->grademapel($nilai->rata_rata) : 'N/A'
    //         ]

    //         ];

    //         return view('nilai.show', [
    //             'siswa' => $siswa,
    //             'data_nilai' => $data_nilai,
    //             'walas' => $walas,
    //         ]);
    // }


    public function destroy(nilai $nilai){
        nilai::delete();
        return redirect('/nilai-raport/index')->with('succes', 'data berhasil dihapus');

    }
    public function grademape($nilai){
        if($nilai)
    }
// public function destroy(nilai $nilai)
//     {
//         $nilai->delete();
//         return redirect("/nilai-raport/index")->with('success', 'Data nilai berhasil dihapus');
//     }

//     public function grademapel($nilai){
//         if ($nilai >= 90){
//             return 'A';
//         }else if ($nilai >= 80){
//             return 'B';
//         }else if ($nilai >= 70){
//             return 'C';
//         }else if ($nilai >= 60){
//             return 'D';
//         }else {
//             return 'E';
//         }
//     }

    public function show(){
        $siswa = siswa::with(['kelas', 'nilai'])->find(session('id'));
        $nilai = optional($siswa->nilai)->first();

        if(!$nilai){
            return redirect()->back()->with('error', 'nilai tidak ditemukan');

        }

        $walas = nilai::with('walas')->first();

        $data_nilai = [
            'matematika' => [
                'nilai' => $nilai->matematika ?? 'Data tidak tersedia',
                'grade' => $nilai ? $this->grademapel($nilai->matematika) : 'N/A'
            ],
            'indonesia' => [
                'nilai' => $nilai->indonesia ?? 'Data tidak tersedia',
                'grade' => $nilai ? $this->grademapel($nilai->indonesia) : 'N/A'
            ],
            'inggris' => [
                'nilai' => $nilai->inggris ?? 'Data tidak tersedia',
                'grade' => $nilai ? $this->grademapel($nilai->inggris) : 'N/A'
            ],
            'kejuruan' => [
                'nilai' => $nilai->kejuruan ?? 'Data tidak tersedia',
                'grade' => $nilai ? $this->grademapel($nilai->kejuruan) : 'N/A'
            ],
            'pilihan' => [
                'nilai' => $nilai->pilihan ?? 'Data tidak tersedia',
                'grade' => $nilai ? $this->grademapel($nilai->pilihan) : 'N/A'
            ],
            'rata_rata' => [
                'nilai' => $nilai->rata_rata ?? 'Data tidak tersedia',
                'grade' => $nilai ? $this->grademapel($nilai->rata_rata) : 'N/A'
            ]

            ];

            return view('nilai.show' , [
                'siswa' => $siswa,
                'data_nilai' => $data_nilai,
                'walas' => $walas,
            ]);
    }

}
