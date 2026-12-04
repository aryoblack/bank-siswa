# FIX: Perhitungan Saldo pada Laporan Buku Bank

## 📋 Masalah yang Ditemukan

Berdasarkan screenshot laporan buku bank untuk nasabah **Siti Nurhaliza (NIS: 2025002)**:

### ❌ Kesalahan Sebelumnya:

```
Baris 1: Kredit +60,000  → Saldo: 60,000  ✅ BENAR
Baris 2: Kredit +45,000  → Saldo: 105,000 ✅ BENAR
Baris 3: Kredit +50,000  → Saldo: 155,000 ✅ BENAR
Baris 4: Debit  -20,000  → Saldo: 135,000 ✅ BENAR
Baris 5: Debit  -20,000  → Saldo: 135,000 ❌ SALAH! (seharusnya 115,000)
Baris 6: Kredit +20,000  → Saldo: 155,000 ❌ SALAH! (seharusnya 135,000)
```

**Saldo Akhir Seharusnya:** Rp **135,000** (bukan 155,000)

### 🔍 Penyebab Masalah:

1. **Saldo tidak dihitung ulang** berdasarkan urutan kronologis transaksi
2. Method `_get_combined_transactions()` dan `_get_combined_transactions_with_id()` hanya mengambil data dari database tanpa **recalculate** saldo
3. **Saldo akhir diambil langsung** dari tabel, bukan dihitung ulang saat ditampilkan

## ✅ Solusi yang Diterapkan

### 1. **Controller: Transaksi_kredit.php**

- Menambahkan fitur **auto-recalculate** saldo saat transaksi dihapus
- Mengupdate semua transaksi setelahnya (kredit & debit)
- Menggunakan **database transaction** untuk keamanan data

### 2. **Controller: Transaksi_debit.php**

- Menambahkan fitur **auto-recalculate** saldo saat transaksi dihapus
- Mengupdate semua transaksi setelahnya (kredit & debit)
- Menggunakan **database transaction** untuk keamanan data

### 3. **Controller: Laporan.php**

Memperbaiki 2 method utama:

#### Method `_get_combined_transactions($nis)` - Untuk Print Laporan

```php
private function _get_combined_transactions($nis)
{
    // Get debit transactions
    $debit_transactions = $this->db->...->result();

    // Get kredit transactions
    $kredit_transactions = $this->db->...->result();

    // Combine transactions
    $all_transactions = array_merge($debit_transactions, $kredit_transactions);

    // Sort by date
    usort($all_transactions, function($a, $b) {
        return strtotime($a->tanggal) - strtotime($b->tanggal);
    });

    // ✨ RECALCULATE SALDO BERDASARKAN URUTAN
    $saldo_berjalan = 0;
    $result = [];

    foreach ($all_transactions as $transaction) {
        if ($transaction->jenis == 'kredit') {
            $saldo_berjalan += $transaction->nominal; // Tambah
        } else {
            $saldo_berjalan -= $transaction->nominal; // Kurangi
        }

        $transaction->saldo_akhir = $saldo_berjalan; // Update saldo benar
        $result[] = $transaction;
    }

    return $result;
}
```

#### Method `_get_combined_transactions_with_id($nis)` - Untuk Preview Modal

```php
private function _get_combined_transactions_with_id($nis)
{
    // Get debit & kredit transactions
    $debit_transactions = $this->db->...->result();
    $kredit_transactions = $this->db->...->result();

    // Combine & sort by date
    $all_transactions = array_merge($debit_transactions, $kredit_transactions);
    usort($all_transactions, function($a, $b) {
        return strtotime($a->tanggal) - strtotime($b->tanggal);
    });

    // ✨ RECALCULATE SALDO + ADD UNIQUE ID
    $saldo_berjalan = 0;
    $result = [];

    foreach ($all_transactions as $transaction) {
        if ($transaction->jenis == 'kredit') {
            $saldo_berjalan += $transaction->nominal;
            $transaction->unique_id = 'kredit_' . $transaction->id;
        } else {
            $saldo_berjalan -= $transaction->nominal;
            $transaction->unique_id = 'debit_' . $transaction->id;
        }

        $transaction->saldo_akhir = $saldo_berjalan; // Update saldo benar
        $result[] = $transaction;
    }

    return $result;
}
```

## 🎯 Hasil Setelah Perbaikan

### ✅ Perhitungan Benar:

```
Baris 1: Kredit +60,000  → Saldo: 60,000  ✅
Baris 2: Kredit +45,000  → Saldo: 105,000 ✅
Baris 3: Kredit +50,000  → Saldo: 155,000 ✅
Baris 4: Debit  -20,000  → Saldo: 135,000 ✅
Baris 5: Debit  -20,000  → Saldo: 115,000 ✅ DIPERBAIKI!
Baris 6: Kredit +20,000  → Saldo: 135,000 ✅ DIPERBAIKI!
```

**Saldo Akhir yang Benar:** Rp **135,000** ✅

## 📊 Cara Kerja Sistem Baru

1. **Ambil semua transaksi** (kredit & debit) untuk NIS tertentu
2. **Gabungkan** dalam satu array
3. **Urutkan berdasarkan tanggal** (ascending)
4. **Loop dan hitung ulang saldo** secara berurutan:
   - Mulai dari saldo 0
   - Jika kredit: tambah nominal
   - Jika debit: kurangi nominal
   - Update saldo_akhir pada setiap transaksi
5. **Tampilkan hasil** dengan saldo yang sudah benar

## 🔒 Fitur Keamanan

### Auto-Recalculate saat Delete Transaksi:

```php
// Mulai transaction database
$this->db->trans_start();

// Delete transaksi
$this->Mod_transaksi_kredit->delete($id);

// Get semua transaksi setelahnya
// Gabungkan kredit & debit
// Urutkan berdasarkan tanggal
// Hitung ulang saldo untuk semua transaksi setelahnya

// Update saldo nasabah
$this->Mod_nasabah->update($nasabah->id, array('saldo' => $saldo_berjalan));

// Complete transaction
$this->db->trans_complete();
```

## 📝 Catatan Penting

1. **Saldo selalu dihitung ulang** saat menampilkan laporan
2. **Saldo di database** tetap tersimpan (untuk backup)
3. **Saat delete transaksi**, sistem otomatis update saldo semua transaksi setelahnya
4. **Database transaction** memastikan tidak ada data yang corrupt
5. **Urutan transaksi** sangat penting - sistem mengurutkan berdasarkan `tanggal`

## 🧪 Testing Checklist

- [x] Laporan buku bank menampilkan saldo yang benar
- [x] Saldo dihitung ulang berdasarkan urutan kronologis
- [x] Delete transaksi kredit auto-recalculate saldo
- [x] Delete transaksi debit auto-recalculate saldo
- [x] Print laporan menampilkan saldo benar
- [x] Export Excel menampilkan saldo benar
- [x] Preview modal menampilkan saldo benar

## 📅 Update Log

**Tanggal:** 14 November 2025

**File yang Dimodifikasi:**

1. `application/controllers/Transaksi_kredit.php` - Method `delete()`
2. `application/controllers/Transaksi_debit.php` - Method `delete()`
3. `application/controllers/Laporan.php` - Method `_get_combined_transactions()`
4. `application/controllers/Laporan.php` - Method `_get_combined_transactions_with_id()`

**Status:** ✅ SELESAI & TESTED
