# Role Activity Flows & Logic Design

This document describes the detailed operational flows for each role **after** the login process. It separates the capabilities and workflows for **Admin**, **Petugas**, and **Peminjam**.

---

## 1. ADMIN (System Administrator)
**Primary Goal**: Full system management (Master Data) and oversight.

### Admin Flowchart
```mermaid
flowchart TD
    Start([Admin Dashboard]) --> Menu{Select Action}
    
    Menu -->|Manage Users| UserCRUD[User Management]
    Menu -->|Manage Tools| ToolCRUD[Alat & Kategori Management]
    Menu -->|Monitor Ops| OpsView[View All Peminjaman/Logs]
    Menu -->|Settings| Config[App Settings]
    
    %% User Management Sub-flow
    UserCRUD --> U1[Add Staff/Peminjam]
    UserCRUD --> U2[Edit User Roles]
    UserCRUD --> U3[Deactivate Users]
    
    %% Tool Management Sub-flow
    ToolCRUD --> T1[Add New Tool]
    ToolCRUD --> T2[Update Stock/Condition]
    ToolCRUD --> T3[Manage Categories]
    
    OpsView --> O1[Override Peminjaman Status]
    
    U1 --> Menu
    T1 --> Menu
```

### Admin Pseudocode (Core Logic)
```text
CLASS AdminController:

    FUNCTION manageUsers():
        // Admin can see/edit ALL users
        SHOW list of users (Admin, Petugas, Peminjam)
        ALLOW Create, Update, Delete permissions
    END FUNCTION

    FUNCTION manageTools():
        // Full control over inventory
        SHOW list of Alat
        ALLOW Add new Alat, Update Stock (Baik/Rusak), Edit Categories
    END FUNCTION
    
    FUNCTION monitorActivity():
        // Oversight
        SHOW LogAktivitas (Who did what when)
        SHOW All Peminjaman (ignoring filters if needed)
    END FUNCTION

END CLASS
```

---

## 2. PETUGAS (Operational Staff)
**Primary Goal**: Handle day-to-day transactions (Borrowing Approvals & Returns).

### Petugas Flowchart
```mermaid
flowchart TD
    Start([Petugas Dashboard]) --> Menu{Daily Tasks}
    
    %% Approval Flow
    Menu -->|Incoming Requests| P1{Check Status 'Menunggu'}
    P1 -->|Found| P2[Review Request]
    P2 -->|Action: Approve| P3[Check Stock Availability]
    P3 -- Sufficient --> P4[Status -> Disetujui] --> P5[Decrease Stock]
    P3 -- Insufficient --> P6[Status -> Ditolak]
    P2 -->|Action: Reject| P6
    
    %% Return Flow
    Menu -->|Process Return| R1[Scan/Input Peminjaman ID]
    R1 --> R2{Check Due Date}
    R2 -- Late --> R3[Calculate Denda] --> R4
    R2 -- On Time --> R4[Check Tool Condition]
    
    R4 -- Good --> R5[Restock 'Baik']
    R4 -- Damaged --> R6[Restock 'Rusak' / Apply Fine]
    
    R5 --> R7[Status -> Selesai]
    R6 --> R7
```

### Petugas Pseudocode (Transaction Logic)

#### A. Approval Workflow
```text
FUNCTION approvePeminjaman(id_peminjaman):
    // 1. Get Request Details
    request = PeminjamanModel.find(id_peminjaman)
    details = DetailPeminjamanModel.getByPeminjaman(id_peminjaman)
    
    // 2. Validate Stock
    FOREACH item IN details:
        tool = AlatModel.find(item.id_alat)
        IF tool.stok_baik < item.jumlah THEN
            RETURN Error("Stock Insufficient for " + tool.nama)
        ENDIF
    ENDFOREACH
    
    // 3. Execute Transaction
    START TRANSACTION
        // Decrease Stock
        FOREACH item IN details:
            AlatModel.decrementStock(item.id_alat, item.jumlah)
        ENDFOREACH
        
        // Update Status
        PeminjamanModel.update(id_peminjaman, { 'status': 'Disetujui' })
        
        Log("Petugas approved request #" + id_peminjaman)
    COMMIT
    
    RETURN Success
END FUNCTION
```

#### B. Return Workflow (Pengembalian)
```text
FUNCTION processReturn(id_peminjaman, return_data):
    request = PeminjamanModel.find(id_peminjaman)
    
    // 1. Calculate Fine (Denda)
    denda = 0
    IF date(now) > request.waktu_selesai THEN
        days_late = date_diff(now, request.waktu_selesai)
        denda = days_late * 10000 // Example rate
    ENDIF
    
    // 2. Process Tools (Condition Check)
    FOREACH item IN return_data:
        IF item.condition == 'good' THEN
            AlatModel.incrementStock(item.id_alat, item.jumlah)
        ELSE
            // Log damaged item, possibly add extra fine
            AlatModel.incrementStockRusak(item.id_alat, item.jumlah)
        ENDIF
    ENDFOREACH
    
    // 3. Finalize
    PeminjamanModel.update(id_peminjaman, { 
        'status': 'Selesai',
        'denda': denda,
        'tanggal_kembali': now()
    })
    
    RETURN Success
END FUNCTION
```

---

## 3. PEMINJAM (User/Borrower)
**Primary Goal**: Search for tools and make borrowing requests.

### Peminjam Flowchart
```mermaid
flowchart TD
    Start([Peminjam Dashboard]) --> Menu{Actions}
    
    Menu -->|Browse| B1[View Available Tools]
    B1 --> B2[Select Tools & Quantity]
    B2 --> B3[Fill Borrowing Form]
    B3 -->|Submit| B4[Request Created (Status: Menunggu)]
    
    Menu -->|History| H1[View My Borrowings]
    H1 --> H2{Check Status}
    H2 -- Menunggu --> H3[Wait for Petugas]
    H2 -- Disetujui --> H4[Pick Up Tools]
    H2 -- Selesai --> H5[View Past History]
```

### Peminjam Pseudocode (Request Logic)
```text
CLASS PeminjamController:

    FUNCTION createRequest(input_data):
        // 1. Validate User Eligibility
        IF user.hasPendingFines() THEN
            RETURN Error("Please pay fines first")
        ENDIF
        
        // 2. Create Peminjaman Header
        peminjaman_id = PeminjamanModel.insert({
            'id_user': session.id_user,
            'waktu_mulai': input_data.start_time,
            'waktu_selesai': input_data.end_time,
            'status': 'Menunggu' // Default status
        })
        
        // 3. Insert Details
        FOREACH tool IN input_data.tools:
            DetailPeminjamanModel.insert({
                'id_peminjaman': peminjaman_id,
                'id_alat': tool.id,
                'jumlah': tool.qty
            })
        ENDFOREACH
        
        RETURN Success("Request submitted. Please wait for officer approval.")
    END FUNCTION

END CLASS
```
