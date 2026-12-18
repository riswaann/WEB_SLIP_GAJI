<?php

namespace App\Controllers;

class MasterData extends BaseController
{
    private array $resources = [
        'lokasi' => [
            'table' => 'lokasi', 'pk' => 'id_lokasi', 'title' => 'Data Lokasi', 'singular' => 'Lokasi',
            'fields' => [
                'kode_lokasi' => ['label' => 'Kode Lokasi', 'required' => true],
                'nama_lokasi' => ['label' => 'Nama Lokasi', 'required' => true],
                'status_aktif' => ['label' => 'Status', 'type' => 'select', 'options' => [1 => 'Aktif', 0 => 'Nonaktif']],
            ], 'columns' => ['kode_lokasi' => 'Kode', 'nama_lokasi' => 'Nama Lokasi', 'status_aktif' => 'Status'],
        ],
        'koordinator' => [
            'table' => 'koordinator', 'pk' => 'id_koordinator', 'title' => 'Data Koordinator', 'singular' => 'Koordinator',
            'fields' => [
                'nama_koordinator' => ['label' => 'Nama Koordinator', 'required' => true],
                'status_aktif' => ['label' => 'Status', 'type' => 'select', 'options' => [1 => 'Aktif', 0 => 'Nonaktif']],
            ], 'columns' => ['nama_koordinator' => 'Nama Koordinator', 'status_aktif' => 'Status'],
        ],
        'toko' => [
            'table' => 'toko', 'pk' => 'id_toko', 'title' => 'Data Toko', 'singular' => 'Toko',
            'fields' => [
                'kode_toko' => ['label' => 'Kode Toko', 'required' => true],
                'nama_toko' => ['label' => 'Nama Toko', 'required' => true],
                'alamat' => ['label' => 'Alamat', 'type' => 'text'],
                'id_lokasi' => ['label' => 'Lokasi', 'type' => 'relation', 'table' => 'lokasi', 'key' => 'id_lokasi', 'value' => 'nama_lokasi', 'nullable' => true],
                'id_koordinator' => ['label' => 'Koordinator', 'type' => 'relation', 'table' => 'koordinator', 'key' => 'id_koordinator', 'value' => 'nama_koordinator', 'nullable' => true],
                'status_aktif' => ['label' => 'Status', 'type' => 'select', 'options' => [1 => 'Aktif', 0 => 'Nonaktif']],
            ], 'columns' => ['kode_toko' => 'Kode', 'nama_toko' => 'Nama Toko', 'id_lokasi' => 'Lokasi', 'status_aktif' => 'Status'],
        ],
        'jabatan' => [
            'table' => 'jabatan', 'pk' => 'id_jabatan', 'title' => 'Data Jabatan', 'singular' => 'Jabatan',
            'fields' => [
                'nama_jabatan' => ['label' => 'Nama Jabatan', 'required' => true],
                'tunjangan_jabatan_default' => ['label' => 'Tunjangan Jabatan Default', 'type' => 'number', 'step' => '0.01', 'nullable' => true],
                'status_aktif' => ['label' => 'Status', 'type' => 'select', 'options' => [1 => 'Aktif', 0 => 'Nonaktif']],
            ], 'columns' => ['nama_jabatan' => 'Nama Jabatan', 'tunjangan_jabatan_default' => 'Tunjangan Default', 'status_aktif' => 'Status'],
        ],
        'karyawan' => [
            'table' => 'karyawan', 'pk' => 'id_karyawan', 'title' => 'Data Karyawan', 'singular' => 'Karyawan',
            'fields' => [
                'nik' => ['label' => 'NIK', 'required' => true],
                'nama' => ['label' => 'Nama Lengkap', 'required' => true],
                'status_ptkp' => ['label' => 'Status PTKP', 'required' => true, 'type' => 'select', 'options' => ['TK/0'=>'TK/0','TK/1'=>'TK/1','TK/2'=>'TK/2','TK/3'=>'TK/3','K/0'=>'K/0','K/1'=>'K/1','K/2'=>'K/2','K/3'=>'K/3','K/I/0'=>'K/I/0','K/I/1'=>'K/I/1','K/I/2'=>'K/I/2','K/I/3'=>'K/I/3']],
                'bagian' => ['label' => 'Bagian', 'nullable' => true],
                'id_jabatan' => ['label' => 'Jabatan', 'required' => true, 'type' => 'relation', 'table' => 'jabatan', 'key' => 'id_jabatan', 'value' => 'nama_jabatan'],
                'id_toko' => ['label' => 'Toko', 'required' => true, 'type' => 'relation', 'table' => 'toko', 'key' => 'id_toko', 'value' => 'nama_toko'],
                'no_npwp' => ['label' => 'Nomor NPWP', 'nullable' => true],
                'tanggal_masuk' => ['label' => 'Tanggal Masuk', 'type' => 'date', 'nullable' => true],
                'tanggal_keluar' => ['label' => 'Tanggal Keluar', 'type' => 'date', 'nullable' => true],
                'status_aktif' => ['label' => 'Status Karyawan', 'type' => 'select', 'options' => [1 => 'Aktif', 0 => 'Nonaktif']],
            ], 'columns' => ['nik' => 'NIK', 'nama' => 'Nama', 'status_ptkp' => 'PTKP', 'id_jabatan' => 'Jabatan', 'id_toko' => 'Toko', 'status_aktif' => 'Status'],
        ],
        'komponen' => [
            'table' => 'komponen_gaji', 'pk' => 'id_komponen', 'title' => 'Komponen Gaji', 'singular' => 'Komponen Gaji',
            'fields' => [
                'kode_komponen' => ['label' => 'Kode Komponen', 'required' => true],
                'nama_komponen' => ['label' => 'Nama Komponen', 'required' => true],
                'jenis' => ['label' => 'Jenis', 'required' => true, 'type' => 'select', 'options' => ['PENDAPATAN' => 'Pendapatan', 'POTONGAN' => 'Potongan']],
                'wajib_diisi' => ['label' => 'Wajib Diisi', 'type' => 'select', 'options' => [1 => 'Ya', 0 => 'Tidak']],
                'urutan_tampil' => ['label' => 'Urutan Tampil', 'type' => 'number', 'step' => '1'],
                'status_aktif' => ['label' => 'Status', 'type' => 'select', 'options' => [1 => 'Aktif', 0 => 'Nonaktif']],
            ], 'columns' => ['kode_komponen' => 'Kode', 'nama_komponen' => 'Komponen', 'jenis' => 'Jenis', 'wajib_diisi' => 'Wajib', 'status_aktif' => 'Status'],
        ],
    ];

    public function index(string $type)
    {
        $config = $this->getConfig($type);
        if (! $config) return redirect()->to(site_url('dashboard'))->with('error', 'Menu master data tidak ditemukan.');
        $rows = $this->db->table($config['table'])->orderBy($config['pk'], 'DESC')->get()->getResultArray();
        foreach ($rows as &$row) {
            if ($type === 'toko') {
                $location = $row['id_lokasi'] ? $this->db->table('lokasi')->where('id_lokasi', $row['id_lokasi'])->get()->getRowArray() : null;
                $row['lokasi_label'] = $location['nama_lokasi'] ?? 'Belum dipetakan';
            } elseif ($type === 'karyawan') {
                $job = $this->db->table('jabatan')->where('id_jabatan', $row['id_jabatan'])->get()->getRowArray();
                $store = $this->db->table('toko')->where('id_toko', $row['id_toko'])->get()->getRowArray();
                $row['jabatan_label'] = $job['nama_jabatan'] ?? '-';
                $row['toko_label'] = $store['nama_toko'] ?? '-';
            }
        }
        unset($row);
        $unmappedStores = $type === 'toko'
            ? (int) $this->db->table('toko')->where('status_aktif', 1)->where('id_lokasi', null)->countAllResults()
            : 0;
        return view('master/index', ['config' => $config, 'type' => $type, 'rows' => $rows, 'unmappedStores' => $unmappedStores]);
    }

    public function form(string $type, ?int $id = null)
    {
        $config = $this->getConfig($type);
        if (! $config) return redirect()->to(site_url('dashboard'))->with('error', 'Menu master data tidak ditemukan.');
        $record = $id ? $this->db->table($config['table'])->where($config['pk'], $id)->get()->getRowArray() : [];
        if ($id && ! $record) return redirect()->to(site_url('master/' . $type))->with('error', 'Data tidak ditemukan.');
        $options = [];
        foreach ($config['fields'] as $field => $meta) {
            if (($meta['type'] ?? '') === 'relation') {
                $options[$field] = $this->db->table($meta['table'])->where('status_aktif', 1)->orderBy($meta['value'])->get()->getResultArray();
            }
        }
        return view('master/form', ['config' => $config, 'type' => $type, 'record' => $record, 'options' => $options]);
    }

    public function save(string $type)
    {
        $config = $this->getConfig($type);
        if (! $config) return redirect()->to(site_url('dashboard'))->with('error', 'Menu tidak ditemukan.');
        $id = (int) $this->request->getPost($config['pk']);
        $data = [];
        $rules = [];
        foreach ($config['fields'] as $field => $meta) {
            $value = $this->request->getPost($field);
            $data[$field] = ($value === '' && ($meta['nullable'] ?? false)) ? null : $value;
            if ($meta['required'] ?? false) $rules[$field] = 'required|max_length[255]';
        }
        if ($type === 'karyawan') $rules['nik'] = 'required|max_length[30]';
        if ($rules && ! $this->validate($rules)) return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        try {
            if ($id) {
                $this->db->table($config['table'])->where($config['pk'], $id)->update($data);
                $message = $config['singular'] . ' berhasil diperbarui.';
            } else {
                $this->db->table($config['table'])->insert($data);
                $message = $config['singular'] . ' berhasil ditambahkan.';
            }
            return redirect()->to(site_url('master/' . $type))->with('success', $message);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menyimpan master {type}: {error}', ['type' => $type, 'error' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Data gagal disimpan. Pastikan kode/NIK tidak duplikat dan relasi sudah benar.');
        }
    }

    public function delete(string $type, int $id)
    {
        $config = $this->getConfig($type);
        if (! $config) return redirect()->to(site_url('dashboard'))->with('error', 'Menu tidak ditemukan.');
        try {
            $this->db->table($config['table'])->where($config['pk'], $id)->delete();
            return redirect()->to(site_url('master/' . $type))->with('success', 'Data berhasil dihapus.');
        } catch (\Throwable $e) {
            log_message('warning', 'Penghapusan master ditolak: {error}', ['error' => $e->getMessage()]);
            return redirect()->to(site_url('master/' . $type))->with('error', 'Data tidak dapat dihapus karena masih digunakan. Nonaktifkan data bila sudah tidak dipakai.');
        }
    }


    public function employeeImportForm()
    {
        $counts = [
            'employees' => (int) $this->db->table('karyawan')->countAllResults(),
            'jobs' => (int) $this->db->table('jabatan')->where('status_aktif', 1)->countAllResults(),
            'stores' => (int) $this->db->table('toko')->where('status_aktif', 1)->countAllResults(),
        ];
        return view('master/import_employees', compact('counts'));
    }

    public function employeeTemplate()
    {
        $directory = WRITEPATH . 'downloads';
        if (! is_dir($directory)) mkdir($directory, 0775, true);
        $path = $directory . DIRECTORY_SEPARATOR . 'template_import_karyawan.csv';
        $fp = fopen($path, 'wb');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, ['nik', 'nama', 'status_ptkp', 'bagian', 'nama_jabatan', 'kode_toko', 'no_npwp', 'tanggal_masuk', 'tanggal_keluar', 'status_aktif']);
        fputcsv($fp, ['000123', 'CONTOH NAMA', 'TK/0', 'OPERASIONAL', 'Crew', 'AP07', '', '2026-01-01', '', '1']);
        fclose($fp);
        return $this->response->download($path, null)->setFileName('template_import_karyawan.csv');
    }

    public function importEmployees()
    {
        $file = $this->request->getFile('file_csv');
        if (! $file || ! $file->isValid() || $file->hasMoved() || strtolower($file->getExtension()) !== 'csv') {
            return redirect()->to(site_url('master/karyawan/import'))->with('error', 'Pilih file CSV yang valid. Simpan file Excel sebagai CSV UTF-8 terlebih dahulu.');
        }
        $handle = fopen($file->getTempName(), 'rb');
        if (! $handle) return redirect()->to(site_url('master/karyawan/import'))->with('error', 'File CSV tidak dapat dibaca.');
        $firstLine = fgets($handle);
        $delimiter = substr_count((string) $firstLine, ';') > substr_count((string) $firstLine, ',') ? ';' : ',';
        rewind($handle);
        $headers = fgetcsv($handle, 0, $delimiter);
        if (! $headers) { fclose($handle); return redirect()->to(site_url('master/karyawan/import'))->with('error', 'Header CSV kosong.'); }
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
        $headers = array_map(static fn($v) => strtolower(trim((string) $v)), $headers);
        $required = ['nik', 'nama', 'status_ptkp', 'nama_jabatan', 'kode_toko'];
        foreach ($required as $field) {
            if (! in_array($field, $headers, true)) { fclose($handle); return redirect()->to(site_url('master/karyawan/import'))->with('error', 'Kolom wajib tidak ditemukan: ' . $field); }
        }
        $jobs = [];
        foreach ($this->db->table('jabatan')->where('status_aktif', 1)->get()->getResultArray() as $job) $jobs[mb_strtolower(trim($job['nama_jabatan']))] = (int) $job['id_jabatan'];
        $stores = [];
        foreach ($this->db->table('toko')->where('status_aktif', 1)->get()->getResultArray() as $store) $stores[strtoupper(trim($store['kode_toko']))] = (int) $store['id_toko'];
        $validPtkp = ['TK/0','TK/1','TK/2','TK/3','K/0','K/1','K/2','K/3','K/I/0','K/I/1','K/I/2','K/I/3'];
        $inserted = 0; $duplicates = 0; $failed = 0; $line = 1; $errors = [];
        $this->db->transBegin();
        while (($record = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;
            if ($record === [null] || (count($record) === 1 && trim((string) $record[0]) === '')) continue;
            $record = array_pad($record, count($headers), '');
            $row = [];
            foreach ($headers as $index => $header) $row[$header] = trim((string) ($record[$index] ?? ''));
            $nik = $row['nik'] ?? ''; $name = $row['nama'] ?? '';
            $jobId = $jobs[mb_strtolower($row['nama_jabatan'] ?? '')] ?? null;
            $storeId = $stores[strtoupper($row['kode_toko'] ?? '')] ?? null;
            $ptkp = strtoupper($row['status_ptkp'] ?? '');
            $dateIn = $row['tanggal_masuk'] ?? '';
            $dateOut = $row['tanggal_keluar'] ?? '';
            $dateValid = static function ($value) { if ($value === '') return true; $d = \DateTime::createFromFormat('!Y-m-d', $value); return $d && $d->format('Y-m-d') === $value; };
            if ($nik === '' || $name === '' || ! $jobId || ! $storeId || ! in_array($ptkp, $validPtkp, true) || ! $dateValid($dateIn) || ! $dateValid($dateOut)) {
                $failed++; $errors[] = 'Baris ' . $line . ': data wajib, PTKP, jabatan, toko, atau tanggal tidak valid.'; continue;
            }
            if ($this->db->table('karyawan')->where('nik', $nik)->countAllResults() > 0) { $duplicates++; continue; }
            try {
                $this->db->table('karyawan')->insert([
                    'nik' => $nik, 'nama' => $name, 'status_ptkp' => $ptkp,
                    'bagian' => ($row['bagian'] ?? '') !== '' ? $row['bagian'] : null,
                    'id_jabatan' => $jobId, 'id_toko' => $storeId,
                    'no_npwp' => ($row['no_npwp'] ?? '') !== '' ? $row['no_npwp'] : null,
                    'tanggal_masuk' => $dateIn ?: null, 'tanggal_keluar' => $dateOut ?: null,
                    'status_aktif' => isset($row['status_aktif']) && $row['status_aktif'] !== '' ? (int) ((int) $row['status_aktif'] === 1) : 1,
                ]);
                $inserted++;
            } catch (\Throwable $e) {
                $failed++; $errors[] = 'Baris ' . $line . ': gagal disimpan (periksa NIK duplikat atau relasi).';
                log_message('error', 'Import karyawan baris {line}: {error}', ['line' => $line, 'error' => $e->getMessage()]);
            }
        }
        fclose($handle);
        if ($this->db->transStatus() === false) { $this->db->transRollback(); return redirect()->to(site_url('master/karyawan/import'))->with('error', 'Import dibatalkan karena transaksi database gagal.'); }
        $this->db->transCommit();
        $summary = "Import selesai: {$inserted} ditambahkan, {$duplicates} NIK sudah ada/dilewati, {$failed} baris gagal.";
        $redirect = redirect()->to(site_url('master/karyawan/import'))->with($failed ? 'warning' : 'success', $summary);
        if ($errors) $redirect->with('import_errors', array_slice($errors, 0, 20));
        return $redirect;
    }

    private function getConfig(string $type): ?array
    {
        return $this->resources[$type] ?? null;
    }
}
