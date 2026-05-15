<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        return view('mahasiswa_view');
    }

    public function getData()
    {
        try {
            $data = $this->mahasiswaModel->findAll();
            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function save()
    {
        $rules = $this->mahasiswaModel->validationRules ?? [];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = $this->request->getPost(['nama', 'nim', 'jurusan', 'email', 'alamat']);

        if ($this->mahasiswaModel->save($data)) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Data berhasil disimpan'
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Gagal menyimpan data'
        ]);
    }

    public function update($id = null)
    {
        if (!$id) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID tidak valid']);
        }

        $rules = $this->mahasiswaModel->validationRules ?? [];
        $rules['nim'] = 'required|min_length[8]'; // Untuk update

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = $this->request->getPost(['nama', 'nim', 'jurusan', 'email', 'alamat']);

        if ($this->mahasiswaModel->update($id, $data)) {
            return $this->response->setJSON(['status' => true, 'message' => 'Data berhasil diupdate']);
        }

        return $this->response->setJSON(['status' => false, 'message' => 'Gagal mengupdate data']);
    }

    public function delete($id = null)
    {
        if (!$id) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID tidak valid']);
        }

        if ($this->mahasiswaModel->delete($id)) {
            return $this->response->setJSON(['status' => true, 'message' => 'Data berhasil dihapus']);
        }

        return $this->response->setJSON(['status' => false, 'message' => 'Gagal menghapus data']);
    }
}