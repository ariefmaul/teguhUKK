<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\KelompokKategori;
use App\Models\KelompokPelanggan;
use App\Models\Pelanggan;
use App\Models\Role;
use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // Roles
        Role::create([
            'nama_role' => 'super_admin',
        ]);
        Role::create([
            'nama_role' => 'admin_sekolah',
        ]);
        Role::create([
            'nama_role' => 'kasir',
        ]);

        // Sekolah
        $sekolah = Sekolah::create([
            'kode_sekolah' => 'SMK01',
            'nama_sekolah' => 'SMK Negeri 2 Tasikmalaya',
            'alamat_sekolah' => 'Tasikmalaya',
            'website' => 'https://smkn2tasik.sch.id',
            'is_active' => true,
        ]);

        // Supplier
        $supplier = \App\Models\Supplier::create([
            'id_sekolah' => $sekolah->id_sekolah,
            'nama' => 'PT. Indofood Sukses Makmur',
            'no_telepon' => '021-12345678',
            'alamat_supplier' => 'Jl. Raya Bogor KM 28, Cibinong, Bogor',
            'created_by' => 1,
        ]);

        // Super Admin
        User::create([
            'nama_lengkap' => 'Super Admin',
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'ariefmaulanarizky@gmail.com',
            'password' => Hash::make('123456'),
            'id_sekolah' => $sekolah->id_sekolah,
            'id_role' => 1,
            'is_active' => true,
        ]);

        // Kelompok Kategori
        KelompokKategori::create([
            'id_sekolah' => $sekolah->id_sekolah,
            'nama' => 'Makanan',
            'created_by' => 1,
        ]);

        // Kategori
        Kategori::create([
            'id_kelompok_kategori' => 1,
            'nama_kategori' => 'Makanan Ringan',
            'created_by' => 1,
        ]);

        // Barang
        Barang::create([
            'id_sekolah' => $sekolah->id_sekolah,
            'id_kategori' => 1,
            'id_supplier' => $supplier->id_supplier,
            'nama_barang' => 'Chitato',
            'harga_beli' => 5000,
            'harga_jual' => 8000,
            'satuan' => 'pcs',
            'barcode' => '1234567890123',
            'stok' => 100,
            'is_active' => true,
            'created_by' => 1,
        ]);

        // Kelompok Pelanggan
        KelompokPelanggan::create([
            'id_sekolah' => $sekolah->id_sekolah,
            'nama' => 'Siswa',
        ]);

        KelompokPelanggan::create([
            'id_sekolah' => $sekolah->id_sekolah,
            'nama' => 'Guru',
        ]);
        Pelanggan::create([
            'id_kelompok_pelanggan' => 1,
            'nama_pelanggan' => 'John Doe',
            'alamat_pelanggan' => 'Jl. Contoh Alamat No. 123',
            'no_telepon' => '081234567890',
            'created_by' => 1,
        ]);

        Pelanggan::create([
            'id_kelompok_pelanggan' => 2,
            'nama_pelanggan' => 'Jane Smith',
            'alamat_pelanggan' => 'Jl. Contoh Alamat No. 456',
            'no_telepon' => '081234567891',
            'created_by' => 1,
        ]);

    }
}
