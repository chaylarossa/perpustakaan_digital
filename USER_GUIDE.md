# Quick Reference Guide - Updated Library System

## Admin Features

### 1. Admin Cannot Borrow Books
- When admin views a book, they see an informational message
- Instead of "Borrow" button, they see "Edit Book Details" button
- This ensures admins focus on management, not borrowing

### 2. Edit Books (Admin Only)
**Access**: Admin Dashboard → Manage Books → Click "Edit" on any book

**Features**:
- Edit all book information
- Update cover image
- Change stock levels
- Update category, publication details, etc.

**Route**: `/admin/books/{id}/edit`

### 3. Borrowing Approval System (Admin Only)
**Access**: Navbar → "Borrowing Requests"

**Pending Requests**:
- Filter by "Pending Approval" to see new requests
- Each request shows:
  - Member name and email
  - Book details with cover
  - Borrow date and due date
  - "Approve" and "Reject" buttons

**Actions**:
- **Approve**: Click "Approve" button
  - Stock decreases automatically
  - Status changes to "approved"
  - Member can now pick up the book
  
- **Reject**: Click "Reject" button
  - Modal appears to enter rejection reason
  - Status changes to "rejected"
  - Member is notified

**Route**: `/admin/borrowings`

## Member Features

### 1. Request to Borrow Books
**Process**:
1. Browse Book Catalog
2. Click on a book
3. Click "Request to Borrow" button
4. Request is created with status "Pending"
5. Wait for admin approval

**Note**: Stock is only decreased AFTER admin approves

### 2. View My Borrowings
**Access**: Navbar → "My Borrowings"

**Active Borrowings Tab**:
- Shows both pending and approved requests
- Pending requests show yellow "Pending Approval" badge
- Approved requests show green badge with return button

**Status Badges**:
- 🟡 **Pending Approval**: Waiting for admin
- 🟢 **Approved**: Can be returned
- 🔴 **Rejected**: Request was denied (shows in history)

**Route**: `/borrowings`

## Navigation Structure

### Admin Navigation (Navbar)
- Home
- Admin Dashboard
- Manage Books
- Categories
- Borrowing Requests ← **NEW**
- Reports
- About

### Member Navigation (Navbar)
- Home
- Book Catalog
- My Borrowings
- About

### User Dropdown Menu (Both Roles)
- Dashboard
- Profile Settings
- Logout

**Note**: All duplicate links have been removed!

## Workflow Example

### Complete Borrowing Workflow:

**Step 1: Member Requests Book**
```
Member → Book Catalog → "Laravel Programming" → Request to Borrow
✓ Request created with status: pending
```

**Step 2: Admin Receives Notification**
```
Admin → Borrowing Requests → Filter: Pending Approval
Sees: John Doe wants to borrow "Laravel Programming"
```

**Step 3: Admin Approves**
```
Admin → Click "Approve"
✓ Stock: 5 → 4
✓ Status: pending → approved
✓ Approved by: Admin User
✓ Approved at: 2025-10-01 10:30:00
```

**Step 4: Member Sees Approval**
```
Member → My Borrowings
Sees: "Laravel Programming" - Status: Approved
Can now: Click "Return Book" when done
```

**Alternative Step 3: Admin Rejects**
```
Admin → Click "Reject" → Enter reason: "Book is reserved for class"
✓ Stock: unchanged (5)
✓ Status: pending → rejected
✓ Rejection reason saved
```

**Alternative Step 4: Member Sees Rejection**
```
Member → My Borrowings → History Tab
Sees: "Laravel Programming" - Status: Rejected
Reason: "Book is reserved for class"
```

## Status Flow Diagram

```
[Request Created] → pending
                      ↓
         ┌───────────┴────────────┐
         ↓                        ↓
    [Admin Approves]       [Admin Rejects]
         ↓                        ↓
     approved                 rejected
         ↓                        ↓
    [Member Returns]        [Show in History]
         ↓
     returned
         
Overdue Status:
approved + past due date = overdue
```

## Filter Options

### Admin Borrowings View Filters:
- All Status
- Pending Approval
- Approved
- Rejected
- Borrowed (legacy)
- Returned
- Overdue

### Search:
- Search by member name/email
- Search by book title/author/ISBN

## Important Notes

1. **Stock Management**:
   - Stock is NOT decreased when request is created
   - Stock is decreased ONLY when admin approves
   - Stock is increased when book is returned

2. **Admin Restrictions**:
   - Admins cannot create borrow requests
   - Admins can only manage and approve requests
   - Admins have edit access to all books

3. **Member Permissions**:
   - Members can only request books
   - Members cannot edit books
   - Members can return their own approved books

4. **Pending Requests**:
   - Members can have multiple pending requests
   - Pending requests don't affect stock
   - Admins can see all pending requests in one place

## Troubleshooting

**Q: I don't see the "Borrowing Requests" link**
A: Make sure you're logged in as admin (admin@library.com)

**Q: Approve button doesn't work**
A: Check if the book still has stock available

**Q: Member sees "Request to Borrow" instead of "Borrow This Book"**
A: This is correct - the new system uses approval workflow

**Q: Navigation shows duplicate items**
A: Clear browser cache and refresh the page

**Q: Rejected requests still show in active borrowings**
A: Rejected requests should show in History tab, not Active tab
