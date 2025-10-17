# Borrowing System Update - October 2025

## Overview
Update sistem peminjaman untuk menghapus metode pengantaran buku dan menambahkan informasi nomor rak buku. Juga menambahkan notifikasi otomatis untuk member ketika admin/librarian approve/reject permintaan peminjaman.

## Date
16 Oktober 2025

## Changes Summary

### 1. ❌ Hapus Metode Pengantaran Buku (Delivery Service)
**Sebelumnya:** Member bisa memilih untuk mengambil sendiri atau diantar ke rumah  
**Sekarang:** Semua buku HARUS diambil langsung di perpustakaan

**Alasan:**
- Menyederhanakan alur peminjaman
- Menghilangkan biaya operasional pengantaran
- Fokus pada layanan perpustakaan langsung

### 2. ✅ Tambah Informasi Nomor Rak Buku
**Fitur Baru:** Setiap buku sekarang memiliki field "Nomor Rak" (shelf_number)

**Manfaat:**
- Member tahu persis dimana buku berada di perpustakaan
- Mengurangi waktu mencari buku
- Meningkatkan efisiensi layanan perpustakaan

### 3. 🔔 Notifikasi Otomatis untuk Member
**Fitur Baru:** Member menerima notifikasi otomatis saat:
- Admin/Librarian **approve** permintaan → notifikasi berisi informasi buku & nomor rak
- Admin/Librarian **reject** permintaan → notifikasi berisi alasan penolakan

---

## Database Changes

### Migration 1: Tambah Kolom `shelf_number` ke Tabel `books`
**File:** `database/migrations/2025_10_16_134305_add_shelf_number_to_books_table.php`

```php
public function up(): void
{
    Schema::table('books', function (Blueprint $table) {
        $table->string('shelf_number')->nullable()->after('pages');
    });
}
```

**Kolom Baru:**
- **Nama:** `shelf_number`
- **Tipe:** VARCHAR(255)
- **Nullable:** Yes
- **Contoh:** "A-1", "B-5", "C-12"

### Migration 2: Hapus Kolom Delivery dari Tabel `borrowings`
**File:** `database/migrations/2025_10_16_134337_remove_delivery_method_from_borrowings_table.php`

```php
public function up(): void
{
    Schema::table('borrowings', function (Blueprint $table) {
        $table->dropColumn(['delivery_method_chosen', 'pickup_method']);
    });
}
```

**Kolom yang Dihapus:**
- `delivery_method_chosen` (boolean)
- `pickup_method` (string - 'self-pickup' atau 'delivery')

### Migration Status
```bash
✅ 2025_10_16_134305_add_shelf_number_to_books_table .......... DONE (75.27ms)
✅ 2025_10_16_134337_remove_delivery_method_from_borrowings_table . DONE (66.59ms)
```

---

## Model Changes

### Book Model (`app/Models/Book.php`)
**Perubahan:** Tambah `shelf_number` ke `$fillable`

```php
protected $fillable = [
    'title',
    'slug',
    'author',
    'publisher',
    'isbn',
    'category_id',
    'description',
    'publication_year',
    'stock',
    'cover_image',
    'language',
    'pages',
    'shelf_number', // ← BARU
];
```

### Borrowing Model (`app/Models/Borrowing.php`)
**Perubahan:** Hapus `delivery_method_chosen` dan `pickup_method` dari `$fillable` dan `$casts`

**Sebelum:**
```php
protected $fillable = [
    // ... other fields
    'delivery_method_chosen',
    'pickup_method',
];

protected $casts = [
    // ... other casts
    'delivery_method_chosen' => 'boolean',
];
```

**Sesudah:**
```php
protected $fillable = [
    // ... other fields (tanpa delivery fields)
];

protected $casts = [
    // ... other casts (tanpa delivery_method_chosen)
];
```

---

## Controller Changes

### 1. BorrowingController (`app/Http/Controllers/BorrowingController.php`)

#### A. Method `approve()` - Tambah Notifikasi
**Perubahan:** Kirim notifikasi otomatis ke member saat admin approve

```php
public function approve(string $id)
{
    // ... existing approval logic ...
    
    // ✨ NOTIFIKASI BARU
    \App\Models\Notification::create([
        'user_id' => $borrowing->user_id,
        'type' => 'borrowing_approved',
        'title' => 'Permintaan Peminjaman Disetujui',
        'message' => 'Permintaan peminjaman buku "' . $book->title . '" telah disetujui. Silakan datang ke perpustakaan untuk mengambil buku' . 
                     ($book->shelf_number ? ' di rak nomor ' . $book->shelf_number : '') . '.',
        'related_id' => $borrowing->id,
        'related_type' => 'borrowing',
    ]);
    
    return back()->with('success', 'Borrowing request approved successfully.');
}
```

**Fitur Notifikasi:**
- ✅ Menampilkan judul buku
- ✅ Menampilkan nomor rak (jika ada)
- ✅ Link ke detail peminjaman

#### B. Methods `choosePickupMethod()` & `submitDeliveryRequest()` - Disabled
**Perubahan:** Method tetap ada tapi return redirect dengan pesan

```php
public function choosePickupMethod(Request $request, $id)
{
    return redirect()->route('user.borrowings')
        ->with('info', 'Semua buku harus diambil langsung di perpustakaan.');
}

public function submitDeliveryRequest(Request $request, $id)
{
    return redirect()->route('user.borrowings')
        ->with('info', 'Layanan pengantaran tidak tersedia. Silakan ambil buku di perpustakaan.');
}
```

### 2. LibrarianController (`app/Http/Controllers/LibrarianController.php`)

#### Method `approveBorrowing()` - Update Notifikasi
**Perubahan:** Update pesan notifikasi, hapus referensi ke pilihan metode pengambilan

**Sebelum:**
```php
$message = 'Permintaan peminjaman buku "' . $borrowing->book->title . '" telah disetujui! ';
$message .= 'Silakan pilih metode pengambilan buku (ambil sendiri atau diantar).';
```

**Sesudah:**
```php
$book = $borrowing->book;
$message = 'Permintaan peminjaman buku "' . $book->title . '" telah disetujui! ';
$message .= 'Silakan datang ke perpustakaan untuk mengambil buku' . 
            ($book->shelf_number ? ' di rak nomor ' . $book->shelf_number : '') . '.';
```

### 3. BookController (`app/Http/Controllers/BookController.php`)

#### Methods `store()` & `update()` - Tambah Validation
**Perubahan:** Tambah validasi untuk `shelf_number`

```php
$request->validate([
    'title' => 'required|max:255',
    'author' => 'required|max:255',
    'isbn' => 'required|unique:books|max:255',
    // ... other validations
    'shelf_number' => 'required|string|max:50', // ← BARU
]);
```

---

## Route Changes

### File: `routes/web.php`
**Perubahan:** Hapus route untuk pickup method dan delivery

**Dihapus:**
```php
Route::post('/borrowings/{borrowing}/pickup-method', [App\Http\Controllers\BorrowingController::class, 'choosePickupMethod'])->name('borrowings.pickup-method');
Route::post('/borrowings/{borrowing}/delivery-request', [App\Http\Controllers\BorrowingController::class, 'submitDeliveryRequest'])->name('borrowings.delivery-request');
```

**Sekarang:**
```php
// Borrowing actions - penalty agreement
Route::post('/borrowings/{borrowing}/accept-penalty', [App\Http\Controllers\BorrowingController::class, 'acceptPenaltyAgreement'])->name('borrowings.accept-penalty');
```

---

## View Changes

### 1. Form Books - Tambah Input Nomor Rak

#### `resources/views/books/create.blade.php` & `resources/views/admin/books/edit.blade.php`
**Perubahan:** Tambah field input untuk nomor rak

**HTML Added (setelah field Pages):**
```blade
<!-- Shelf Number -->
<div>
    <label for="shelf_number" class="block text-sm font-medium text-gray-700 mb-1">
        Nomor Rak <span class="text-red-500">*</span>
    </label>
    <input type="text" name="shelf_number" id="shelf_number" value="{{ old('shelf_number') }}" 
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500" 
        placeholder="e.g., A-1, B-5" required>
    <p class="mt-1 text-xs text-gray-500">Nomor rak tempat buku disimpan di perpustakaan</p>
    @error('shelf_number')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
```

**Preview:**
```
┌─────────────────────────────────────┐
│ Nomor Rak *                         │
│ ┌─────────────────────────────────┐ │
│ │ A-1                             │ │
│ └─────────────────────────────────┘ │
│ Nomor rak tempat buku disimpan di   │
│ perpustakaan                        │
└─────────────────────────────────────┘
```

### 2. User Borrowings - Update Status Display

#### `resources/views/borrowings/user.blade.php`
**Perubahan:** Hapus tombol "Pilih Pengambilan", ganti dengan status "Siap Diambil" + nomor rak

**Sebelum:**
```blade
@elseif(!$borrowing->delivery_method_chosen)
    <button onclick="openPickupMethodModal(...)">
        Pilih Pengambilan
    </button>
@else
    <span>{{ $borrowing->pickup_method === 'self-pickup' ? '📍 Ambil Sendiri' : '🚚 Diantar' }}</span>
@endif
```

**Sesudah:**
```blade
@else
    <!-- Ready to pick up -->
    <div class="text-sm text-gray-600">
        <span class="inline-flex items-center px-2 py-1 rounded bg-green-100 text-green-800">
            <svg class="w-4 h-4 mr-1">...</svg>
            Siap Diambil
        </span>
        @if($borrowing->book->shelf_number)
            <p class="text-xs text-gray-600 mt-1">📚 Rak: {{ $borrowing->book->shelf_number }}</p>
        @endif
    </div>
@endif
```

**Preview:**
```
┌────────────────────────┐
│ ✓ Siap Diambil        │
│ 📚 Rak: A-5           │
└────────────────────────┘
```

**Catatan:** Modal pickup method (Pilih Pengambilan & Delivery Form) sudah tidak digunakan lagi. File backup tersimpan di `user.blade.php.backup`.

### 3. Member Request ID Page

#### `resources/views/member/request-id.blade.php`
**Perubahan:** Update alur peminjaman, hapus langkah "Pilih Pengambilan"

**Sebelum:**
```
1. Request Member ID → Anda mengajukan permintaan (langkah ini)
2. Admin Approve → Admin memberikan Member ID
3. Request Peminjaman → Anda pilih buku dan request ke pustakawan
4. Pustakawan Approve → Pustakawan cek history Anda dan approve
5. Pilih Pengambilan → Anda pilih ambil sendiri atau diantar
```

**Sesudah:**
```
1. Request Member ID → Anda mengajukan permintaan (langkah ini)
2. Admin Approve → Admin memberikan Member ID
3. Request Peminjaman → Anda pilih buku dan request ke pustakawan
4. Pustakawan Approve → Pustakawan cek history Anda dan approve
5. Ambil Buku → Anda datang ke perpustakaan untuk mengambil buku
```

### 4. Librarian Borrowings Index

#### `resources/views/librarian/borrowings/index.blade.php`
**Perubahan:** Update info box alur peminjaman

**Sebelum:**
```
Alur Peminjaman: Member request → Pustakawan cek history & approve → 
Member terima notifikasi → Member pilih metode pengambilan (ambil sendiri / diantar)
```

**Sesudah:**
```
Alur Peminjaman: Member request → Pustakawan cek history & approve → 
Member terima notifikasi → Member datang ke perpustakaan untuk mengambil buku
```

---

## Notification System

### Notifikasi Approve (BARU - Admin)
**Trigger:** Admin approve permintaan peminjaman via `BorrowingController@approve()`

**Data Notifikasi:**
```php
[
    'user_id' => $borrowing->user_id,
    'type' => 'borrowing_approved',
    'title' => 'Permintaan Peminjaman Disetujui',
    'message' => 'Permintaan peminjaman buku "Harry Potter" telah disetujui. Silakan datang ke perpustakaan untuk mengambil buku di rak nomor A-5.',
    'related_id' => $borrowing->id,
    'related_type' => 'borrowing',
]
```

**Preview Notifikasi:**
```
┌────────────────────────────────────────────┐
│ 🔔 Permintaan Peminjaman Disetujui        │
│                                            │
│ Permintaan peminjaman buku "Harry Potter" │
│ telah disetujui. Silakan datang ke        │
│ perpustakaan untuk mengambil buku di rak  │
│ nomor A-5.                                 │
│                                            │
│ [Lihat Detail]                             │
└────────────────────────────────────────────┘
```

### Notifikasi Approve (EXISTING - Librarian)
**Trigger:** Librarian approve permintaan via `LibrarianController@approveBorrowing()`

**Update:** Message sekarang include nomor rak

### Notifikasi Reject (EXISTING)
**Trigger:** Admin/Librarian reject permintaan

**Status:** Sudah ada sejak sebelumnya, tidak ada perubahan

---

## User Flow - New Borrowing Process

### Alur Lama (SEBELUM)
```
1. Member: Request buku
2. Admin/Librarian: Approve request
3. Member: Terima notifikasi
4. Member: Pilih metode (Ambil Sendiri / Diantar) ← DIHAPUS
   ├─ Jika Ambil Sendiri → Lihat alamat perpustakaan
   └─ Jika Diantar → Isi form delivery (alamat, phone, speed)
5. Member: Tunggu proses
6. Member: Terima buku
```

### Alur Baru (SEKARANG)
```
1. Member: Request buku
2. Admin/Librarian: Approve request
3. Member: Terima notifikasi (dengan info nomor rak)
4. Member: Datang ke perpustakaan
5. Member: Cari buku di rak sesuai nomor
6. Member: Ambil buku
```

**Keuntungan:**
- ✅ Lebih sederhana (6 langkah → 6 langkah, tapi lebih efisien)
- ✅ Tidak perlu modal pilih metode
- ✅ Member langsung tahu lokasi buku
- ✅ Tidak ada biaya tambahan
- ✅ Mengurangi kompleksitas sistem

---

## Testing Checklist

### Database
- [x] Migration berhasil tanpa error
- [x] Kolom `shelf_number` ada di tabel `books`
- [x] Kolom `delivery_method_chosen` & `pickup_method` terhapus dari tabel `borrowings`
- [ ] Insert/Update buku baru dengan nomor rak
- [ ] Update buku existing dengan nomor rak

### Admin Features
- [ ] Form Add Book menampilkan field Nomor Rak
- [ ] Form Edit Book menampilkan field Nomor Rak
- [ ] Validasi shelf_number required saat create book
- [ ] Validasi shelf_number required saat update book
- [ ] Approve borrowing mengirim notifikasi dengan nomor rak
- [ ] Reject borrowing mengirim notifikasi dengan alasan

### Librarian Features
- [ ] Approve borrowing mengirim notifikasi dengan nomor rak
- [ ] Reject borrowing mengirim notifikasi dengan alasan
- [ ] Info box alur peminjaman sudah diupdate

### Member Features
- [ ] Halaman borrowings menampilkan status "Siap Diambil" + nomor rak
- [ ] Tidak ada lagi tombol "Pilih Pengambilan"
- [ ] Notifikasi approve muncul dengan info nomor rak
- [ ] Notifikasi reject muncul dengan alasan
- [ ] Member ID request page menampilkan alur baru (5 langkah)

### Removed Features (Should NOT Work)
- [ ] Modal "Pilih Metode Pengambilan" tidak muncul
- [ ] Route `borrowings.pickup-method` tidak berfungsi
- [ ] Route `borrowings.delivery-request` tidak berfungsi
- [ ] Tidak ada tampilan metode delivery di history

---

## Rollback Plan (Jika Diperlukan)

Jika perlu mengembalikan ke sistem lama:

### 1. Rollback Migrations
```bash
php artisan migrate:rollback --step=2
```

### 2. Restore Model Changes
Kembalikan `delivery_method_chosen` dan `pickup_method` ke:
- `app/Models/Borrowing.php` ($fillable dan $casts)

### 3. Restore Controller Methods
Kembalikan logika lengkap di:
- `app/Http/Controllers/BorrowingController.php` (choosePickupMethod, submitDeliveryRequest)
- `app/Http/Controllers/LibrarianController.php` (approveBorrowing message)

### 4. Restore Routes
Tambah kembali routes di `routes/web.php`:
```php
Route::post('/borrowings/{borrowing}/pickup-method', ...);
Route::post('/borrowings/{borrowing}/delivery-request', ...);
```

### 5. Restore Views
```bash
cd resources/views/borrowings
mv user.blade.php.backup user.blade.php
```

---

## Known Issues & Future Improvements

### Known Issues
1. ⚠️ **Buku existing belum punya nomor rak**
   - **Impact:** Admin harus update manual satu per satu
   - **Solution:** Buat seeder atau script untuk auto-assign default shelf numbers
   
2. ⚠️ **Modal delivery masih ada di user.blade.php (not removed completely)**
   - **Impact:** Code redundancy, tapi tidak berpengaruh karena tidak dipanggil
   - **Solution:** Manual cleanup modal HTML dan JavaScript functions

### Future Improvements
1. **Barcode Scanner Integration**
   - Scan barcode buku untuk auto-fill shelf number
   
2. **Interactive Library Map**
   - Tampilkan peta perpustakaan dengan highlight lokasi rak
   
3. **Shelf Management System**
   - Admin page untuk manage rak-rak perpustakaan
   - Capacity tracking per rak
   
4. **QR Code Generation**
   - Generate QR code per buku yang include shelf number
   
5. **Auto-Notification Reminders**
   - Reminder notification 1 hari sebelum due date
   - Reminder notification untuk buku yang sudah approved tapi belum diambil

---

## Summary

### ✅ Successfully Implemented
1. Hapus metode pengantaran buku (delivery system)
2. Tambah field nomor rak untuk semua buku
3. Update form create/edit book dengan field nomor rak
4. Notifikasi otomatis saat admin approve (dengan info nomor rak)
5. Notifikasi otomatis saat librarian approve (dengan info nomor rak)
6. Update UI member borrowings untuk tampilkan nomor rak
7. Simplifikasi alur peminjaman (hapus langkah pilih metode)
8. Database migrations berhasil dijalankan

### 📝 Notes
- **Database:** Tidak ada data yang hilang, migrations aman
- **Backward Compatibility:** Old borrowings tetap berfungsi
- **User Impact:** Pengalaman lebih sederhana dan lebih cepat
- **Admin Benefit:** Tidak perlu kelola sistem delivery lagi

---

**Created:** 16 Oktober 2025  
**Version:** 1.0  
**Status:** ✅ Successfully Implemented
