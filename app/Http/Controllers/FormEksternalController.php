<?php

namespace App\Http\Controllers;

use App\Models\FormEksternal;
use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormEksternalController extends Controller
{
    public function show($slug)
    {
        $form = FormEksternal::where('slug', $slug)->firstOrFail();

        // 🟣 Cek kalau form belum aktif
        if ($form->status !== 'ACTIVE') {
            return view('form-externals.inactive', compact('form'));
        }

        // ✅ Kalau aktif, tampilkan form
        return view('form-externals.show', compact('form'));
    }


    public function submit(Request $request, $slug)
    {
        $form = FormEksternal::where('slug', $slug)
            ->where('status', 'ACTIVE')
            ->firstOrFail();

        // 🧠 Buat aturan validasi dinamis
        $rules = [];

        foreach ($form->fields as $field) {
            $name = $field['name'];

            // Hapus [] di akhir name biar validasi Laravel ngerti
            $key = str_replace('[]', '', $name);

            if (!empty($field['required'])) {
                // Checkbox & Select Multiple harus array
                if (in_array($field['type'], ['checkbox', 'select_multiple'])) {
                    $rules[$key] = 'required|array|min:1';
                    $rules[$key . '.*'] = [Rule::in(array_map('trim', explode(',', $field['options'] ?? '')))];
                } 
                // File upload
                elseif ($field['type'] === 'file') {
                    $rules[$key] = 'required|file|max:5120|mimes:pdf,jpg,jpeg,png';
                } 
                // Email format
                elseif ($field['type'] === 'email') {
                    $rules[$key] = 'required|email|max:255';
                } 
                // Default (text, number, dll)
                else {
                    $rules[$key] = $field['type'] === 'number'
                        ? 'required|numeric'
                        : 'required|string|max:10000';
                }
            } else {
                // Jika gak required tapi file/email ada format
                if (in_array($field['type'], ['checkbox', 'select_multiple'])) {
                    $rules[$key] = 'nullable|array';
                    $rules[$key . '.*'] = [Rule::in(array_map('trim', explode(',', $field['options'] ?? '')))];
                } elseif (in_array($field['type'], ['select', 'radio'])) {
                    $rules[$key] = ['nullable', Rule::in(array_map('trim', explode(',', $field['options'] ?? '')))];
                } elseif ($field['type'] === 'file') {
                    $rules[$key] = 'nullable|file|max:5120|mimes:pdf,jpg,jpeg,png';
                } elseif ($field['type'] === 'email') {
                    $rules[$key] = 'nullable|email|max:255';
                } elseif ($field['type'] === 'number') {
                    $rules[$key] = 'nullable|numeric';
                } elseif (in_array($field['type'], ['text', 'textarea', 'tel', 'url'])) {
                    $rules[$key] = 'nullable|string|max:10000';
                }
            }
        }

        // ✅ Validasi request sesuai aturan
        $validated = $request->validate($rules);

        // 🧩 Proses data form sesuai field type
        $data = [];

        foreach ($form->fields as $field) {
            $name = $field['name'];
            $key = str_replace('[]', '', $name);

            if ($field['type'] === 'file' && $request->hasFile($key)) {
                $data[$key] = $request->file($key)->store('uploads/form_files', 'public');
            } 
            elseif (in_array($field['type'], ['checkbox', 'select_multiple'])) {
                $data[$key] = $request->input($key, []); // array of values
            } 
            else {
                $data[$key] = $request->input($key);
            }
        }

        // 💾 Simpan ke database
        FormSubmission::create([
            'form_id' => $form->id,
            'data' => $data,
        ]);

        return redirect()->back()->with('success', 'Form berhasil dikirim!');
    }

}
