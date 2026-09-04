<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; 
use Image;

class UploadController extends Controller
{
    public function upload()
    {
        return view('upload'); // Menampilkan view form upload
    }

    public function proses_upload(Request $request)
    {
        $this->validate($request, [
            'file' => 'required',
            'keterangan' => 'required',
        ]); // Validasi wajib diisi 

        $file = $request->file('file'); // Mengambil data file

        // Menampilkan informasi detail file 
        echo 'File Name: ' . $file->getClientOriginalName() . '<br>';
        echo 'File Extension: ' . $file->getClientOriginalExtension() . '<br>';
        echo 'File Real Path: ' . $file->getRealPath() . '<br>';
        echo 'File Size: ' . $file->getSize() . '<br>';
        echo 'File Mime Type: ' . $file->getMimeType();

        $tujuan_upload = 'data_file'; // Nama folder tujuan di 'public/data_file' [cite: 103, 104, 106]
        $file->move($tujuan_upload, $file->getClientOriginalName()); // Memindahkan file [cite: 105, 107]
    }

    public function resize_upload(Request $request)
{
    $this->validate($request, [
        'file' => 'required',
        'keterangan' => 'required',
    ]);

    // TENTUKAN PATH LOKASI UPLOAD
    $path = public_path('img/logo');

    // JIKA FOLDERNYA BELUM ADA
    if (!File::isDirectory($path)) {
        // MAKA FOLDER TERSEBUT AKAN DIBUAT
        File::makeDirectory($path, 0777, true);
    }

    // MENGAMBIL FILE IMAGE DARI FORM
    $file = $request->file('file');

    // MEMBUAT NAMA FILE DARI GABUNGAN logo_ DAN UNIQID()
    $fileName = 'logo_' . uniqid() . '.' . $file->getClientOriginalExtension();

    // MEMBUAT CANVAS IMAGE SEBESAR DIMENSI
    $canvas = \Intervention\Image\Facades\Image::canvas(200, 200);

    // RESIZE IMAGE SESUAI DIMENSI DENGAN MEMPERTAHANKAN RATIO
    $resizeImage = \Intervention\Image\Facades\Image::make($file)->resize(null, 200, function($constraint) {
    $constraint->aspectRatio();
    });
    // MEMASUKKAN IMAGE YANG TELAH DIRESIZE KE DALAM CANVAS
    $canvas->insert($resizeImage, 'center');

    // SIMPAN IMAGE KE FOLDER
    if ($canvas->save($path . '/' . $fileName)) {
        return redirect(route('upload'))->with('success', 'Data berhasil ditambahkan!');
    } else {
        return redirect(route('upload'))->with('error', 'Data gagal ditambahkan!');
    }
}
    public function dropzone()
{
    return view('dropzone');
}

    public function dropzone_store(Request $request)
{
    $image = $request->file('file');

    $imageName = time() . '.' . $image->extension();
    $image->move(public_path('images'), $imageName);

    return response()->json(['success' => $imageName]);
}
    public function pdf_upload()
{
    return view('pdf_upload');
}

    public function pdf_store(Request $request)
{
    $pdf = $request->file('file');

    $pdfName = 'pdf_' . time() . '.' . $pdf->extension();
    $pdf->move(public_path('pdf/dropzone'), $pdfName);

    return response()->json(['success' => $pdfName]);
}
}