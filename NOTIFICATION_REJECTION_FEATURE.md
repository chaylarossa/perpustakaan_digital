# Fitur Notifikasi Penolakan Peminjaman (Rejection Notification)

## Overview
Sistem sekarang akan otomatis mengirim notifikasi ke member ketika admin/librarian menolak (reject) permintaan peminjaman buku mereka. Fitur ini memastikan komunikasi yang jelas antara petugas perpustakaan dan anggota.

## Files Modified

### 1. **app/Http/Controllers/BorrowingController.php**
   - **Method**: `reject()`
   - **Changes**: 
     - Menambahkan validasi untuk `reason` (wajib diisi)
     - Membuat notifikasi baru dengan tipe `borrowing_rejected`
     - Mengirim notifikasi ke member yang permintaannya ditolak
     - Menyimpan alasan penolakan di field `rejection_reason`
     - Menampilkan pesan sukses yang lebih informatif

### 2. **app/Http/Controllers/LibrarianController.php** 
   - **Method**: `rejectBorrowing()`
   - **Status**: ✅ Sudah ada (tidak perlu modifikasi)
   - Sudah mengirim notifikasi rejection dengan field `librarian_notes`

## Implementasi Detail

### Controller Logic (BorrowingController)

```php
public function reject(Request $request, string $id)
{
    $borrowing = \App\Models\Borrowing::findOrFail($id);
    
    // Validasi status
    if ($borrowing->status !== 'pending') {
        return back()->with('error', 'This request has already been processed.');
    }
    
    // Validasi alasan penolakan (WAJIB)
    $request->validate([
        'reason' => 'required|string|max:1000'
    ], [
        'reason.required' => 'Please provide a reason for rejection.'
    ]);
    
    // Update status borrowing
    $borrowing->status = 'rejected';
    $borrowing->approved_by = auth()->id();
    $borrowing->approved_at = now();
    $borrowing->rejection_reason = $request->input('reason');
    $borrowing->save();
    
    // Kirim notifikasi ke member
    \App\Models\Notification::create([
        'user_id' => $borrowing->user_id,
        'type' => 'borrowing_rejected',
        'title' => 'Permintaan Peminjaman Ditolak',
        'message' => 'Permintaan peminjaman buku "' . $borrowing->book->title . '" ditolak. Alasan: ' . $borrowing->rejection_reason,
        'borrowing_id' => $borrowing->id,
    ]);
    
    return back()->with('success', 'Borrowing request rejected. Notification sent to member.');
}
```

### Controller Logic (LibrarianController)

```php
public function rejectBorrowing(Request $request, Borrowing $borrowing)
{
    if ($borrowing->status !== 'pending') {
        return back()->with('error', 'Only pending requests can be rejected.');
    }

    $request->validate([
        'librarian_notes' => 'required|string|max:1000'
    ], [
        'librarian_notes.required' => 'Please provide a reason for rejection.'
    ]);

    $borrowing->status = 'rejected';
    $borrowing->librarian_notes = $request->librarian_notes;
    $borrowing->save();
    
    // Kirim notifikasi ke member
    \App\Models\Notification::create([
        'user_id' => $borrowing->user_id,
        'type' => 'borrowing_rejected',
        'title' => 'Permintaan Peminjaman Ditolak',
        'message' => 'Permintaan peminjaman buku "' . $borrowing->book->title . '" ditolak. Alasan: ' . $borrowing->librarian_notes,
        'borrowing_id' => $borrowing->id,
    ]);

    return back()->with('success', 'Borrowing request has been rejected with notes. Notification sent to member.');
}
```

## Struktur Notifikasi

### Database Fields (notifications table)
- `user_id`: ID member yang menerima notifikasi
- `type`: 'borrowing_rejected'
- `title`: 'Permintaan Peminjaman Ditolak'
- `message`: Pesan lengkap dengan alasan penolakan
- `borrowing_id`: Referensi ke borrowing yang ditolak
- `is_read`: false (default)
- `read_at`: null (default)

### Contoh Data Notifikasi
```php
[
    'user_id' => 5,
    'type' => 'borrowing_rejected',
    'title' => 'Permintaan Peminjaman Ditolak',
    'message' => 'Permintaan peminjaman buku "Laravel Programming" ditolak. Alasan: Buku sedang dalam proses perbaikan.',
    'borrowing_id' => 123,
    'is_read' => false,
    'read_at' => null,
    'created_at' => '2025-10-16 10:30:00'
]
```

## UI/UX Display

### Halaman Notifikasi Member (`resources/views/notifications/index.blade.php`)

**Icon Rejection**: ❌ (Red X icon in red circle)
```blade
<div class="flex-shrink-0 h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
    </svg>
</div>
```

**Badge Status**: Ditampilkan dengan warna merah untuk rejected
```blade
<span class="font-semibold capitalize text-red-600">
    rejected
</span>
```

**Informasi Lengkap**:
- Judul notifikasi
- Timestamp (berapa lama yang lalu)
- Pesan lengkap dengan alasan penolakan
- Detail buku yang ditolak
- Status borrowing (rejected)
- Tombol "Mark as Read" atau "View Borrowing"

### Halaman My Borrowings (`resources/views/borrowings/user.blade.php`)

**Status Badge untuk Rejected**:
```blade
<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
    Rejected
</span>
```

**Librarian Notes Display**:
```blade
@if($borrowing->librarian_notes)
    <div class="mt-2 text-xs text-gray-600 bg-red-50 border border-red-200 rounded p-2 max-w-xs">
        <strong class="text-red-800">Librarian Note:</strong>
        <p class="mt-1">{{ $borrowing->librarian_notes }}</p>
    </div>
@endif
```

## Flow Penolakan Peminjaman

### Dari Sisi Librarian/Admin:

1. **Librarian** masuk ke halaman Borrowing Requests
2. Melihat permintaan pending dari member
3. Klik tombol **"Reject"** pada borrowing tertentu
4. Modal muncul meminta alasan penolakan (WAJIB diisi)
5. Librarian mengisi alasan, contoh:
   - "Buku sedang dalam proses perbaikan"
   - "Stok habis, buku semua sedang dipinjam"
   - "Buku tidak tersedia sementara"
6. Klik **"Reject Request"**
7. Sistem:
   - Update status borrowing menjadi `rejected`
   - Simpan alasan di `librarian_notes`
   - Buat notifikasi baru untuk member
   - Tampilkan pesan sukses: "Borrowing request has been rejected with notes. Notification sent to member."

### Dari Sisi Member:

1. **Member** menerima notifikasi otomatis
2. Bell icon di navbar menampilkan badge notifikasi baru
3. Member klik bell icon atau pergi ke halaman Notifications
4. Notifikasi tampil dengan:
   - Icon merah (X)
   - Judul: "Permintaan Peminjaman Ditolak"
   - Badge "Baru" (jika belum dibaca)
   - Pesan lengkap: "Permintaan peminjaman buku "[Judul Buku]" ditolak. Alasan: [Alasan dari Librarian]"
   - Detail buku dan status
5. Member dapat:
   - Klik "Mark as Read" untuk menandai sudah dibaca
   - Klik "View Borrowing" untuk melihat detail di halaman My Borrowings
6. Di halaman **My Borrowings** (tab History):
   - Borrowing ditampilkan dengan status badge "Rejected"
   - Librarian notes ditampilkan dalam box merah muda
   - Member dapat melihat alasan penolakan

## Notifikasi Types

Sistem mendukung beberapa tipe notifikasi:

| Type | Icon | Color | Triggered By |
|------|------|-------|--------------|
| `borrowing_approved` | ✓ Check | Green | Librarian approve request |
| `borrowing_rejected` | ✗ X | Red | Librarian reject request |
| `delivery_ready` | 📦 Box | Blue | Delivery status update |
| (other types) | ℹ Info | Blue | Various actions |

## Validasi & Error Handling

### Validasi Form Rejection:
```php
$request->validate([
    'librarian_notes' => 'required|string|max:1000'
], [
    'librarian_notes.required' => 'Please provide a reason for rejection.'
]);
```

### Error Cases:
1. **Borrowing sudah diproses**: "Only pending requests can be rejected."
2. **Alasan kosong**: Validasi error - "Please provide a reason for rejection."
3. **Borrowing tidak ditemukan**: 404 error

## Database Schema

### Borrowings Table Fields Terkait:
```sql
- status: ENUM('pending', 'approved', 'rejected', 'borrowed', 'returned', 'overdue')
- librarian_notes: TEXT (nullable) -- Catatan dari librarian
- rejection_reason: TEXT (nullable) -- Alasan penolakan (untuk admin route)
- approved_by: foreign_key (users) -- User yang approve/reject
- approved_at: TIMESTAMP -- Waktu approve/reject
```

### Notifications Table:
```sql
- id: BIGINT (primary key)
- user_id: BIGINT (foreign key to users)
- type: VARCHAR -- 'borrowing_rejected'
- title: VARCHAR
- message: TEXT
- borrowing_id: BIGINT (nullable, foreign key to borrowings)
- is_read: BOOLEAN (default: false)
- read_at: TIMESTAMP (nullable)
- created_at: TIMESTAMP
- updated_at: TIMESTAMP
```

## Routes

### Librarian Routes:
```php
Route::post('/borrowings/{borrowing}/reject', [LibrarianController::class, 'rejectBorrowing'])
    ->name('librarian.borrowings.reject');
```

### Admin Routes:
```php
Route::post('/admin/borrowings/{id}/reject', [BorrowingController::class, 'reject'])
    ->name('admin.borrowings.reject');
```

## Testing Checklist

- [ ] Librarian dapat reject borrowing dengan alasan
- [ ] Member menerima notifikasi rejection
- [ ] Notifikasi tampil di halaman notifications member
- [ ] Bell icon menampilkan badge untuk notifikasi baru
- [ ] Alasan penolakan ditampilkan di notifikasi
- [ ] Status borrowing berubah menjadi "rejected"
- [ ] Borrowing rejected muncul di tab History (My Borrowings)
- [ ] Librarian notes ditampilkan dengan benar
- [ ] Validasi alasan penolakan berfungsi (tidak boleh kosong)
- [ ] Tidak dapat reject borrowing yang sudah diproses
- [ ] Success message ditampilkan setelah reject
- [ ] Mark as Read berfungsi untuk notifikasi
- [ ] Email notifikasi terkirim (jika diaktifkan)

## Future Enhancements

1. **Email Notification**: Kirim email otomatis ke member saat request ditolak
2. **Push Notification**: Notifikasi real-time menggunakan WebSocket/Pusher
3. **Rejection Templates**: Template alasan penolakan yang umum digunakan
4. **Re-request Option**: Tombol untuk member mengajukan ulang setelah ditolak
5. **Rejection Analytics**: Dashboard untuk melihat alasan penolakan yang paling sering
6. **Auto-suggest Alternative**: Sarankan buku alternatif saat rejection
7. **Notification Settings**: Member dapat mengatur preferensi notifikasi
8. **SMS Notification**: Kirim SMS untuk penolakan penting

## Notes

- Notifikasi rejection bersifat **otomatis** dan **tidak dapat dimatikan** untuk memastikan transparansi
- Alasan penolakan **wajib diisi** untuk memberikan informasi yang jelas ke member
- Member dapat melihat riwayat semua borrowing yang ditolak di tab History
- Notifikasi akan tetap tersimpan meskipun borrowing dihapus (cascade: set null)
- Bell icon di navbar menampilkan jumlah notifikasi yang belum dibaca

## Related Documentation

- `IMPLEMENTATION_SUMMARY.md` - Dokumentasi sistem approval borrowing
- `USER_GUIDE.md` - Panduan lengkap untuk member dan librarian
- `database/migrations/*_create_notifications_table.php` - Schema notifikasi
- `database/migrations/*_add_approval_fields_to_borrowings_table.php` - Schema borrowing approval
