# Auth Flow & Logic Design

This document details the login process flow and logic, separated by role branching, adhering to the project's coding structure and best practices.

## 1. Flowchart
### System Entry & Auth Flow

```mermaid
flowchart TD
    Start([Start]) --> CheckAuth{Has Account?}
    
    %% Branch: No Account (Register)
    CheckAuth -- No --> RegisterPage[Access /register]
    RegisterPage --> RegForm[Display Register Form]
    RegForm --> RegInput[Input Name, Email, Password]
    RegInput --> RegSubmit[Submit Register]
    RegSubmit --> RegVal{Validate Input}
    
    RegVal -- Invalid --> RegError[Show Errors] --> RegForm
    RegVal -- Valid --> Unique{Email Unique?}
    
    Unique -- No --> EmailErr[Error: Email Exists] --> RegForm
    Unique -- Yes --> HashPass[Hash Password] --> SaveUser[Save to DB]
    SaveUser --> RegSuccess[Redirect to Login] --> LoginPage
    
    %% Branch: Have Account (Login)
    CheckAuth -- Yes --> LoginPage[Access /login]
    
    LoginPage --> LoForm[Display Login Form]
    LoForm --> LoInput[Input Email & Password]
    LoInput --> LoSubmit[Submit Login]
    
    LoSubmit --> LoVal{Validate Input}
    LoVal -- Invalid --> LoError[Show Errors] --> LoForm
    LoVal -- Valid --> CheckUser{Find User}
    
    CheckUser -- Not Found --> AuthErr[Error: Credentials Invalid] --> LoForm
    CheckUser -- Found --> VerifyPass{Verify Password}
    
    VerifyPass -- Invalid --> AuthErr
    VerifyPass -- Valid --> SetSession[Set Session & Log Activity]
    
    %% Role Redirection
    SetSession --> CheckRole{Check Role}
    
    CheckRole -- Admin --> AdminDash([Admin Dashboard])
    CheckRole -- Petugas --> PetugasDash([Petugas Dashboard])
    CheckRole -- Peminjam --> PeminjamDash([Peminjam Dashboard])
```

## 2. Pseudocode
The following pseudocode details the logic for the Authentication process, focusing on security best practices (e.g., password hashing, input validation) and role segregation.

### Shared Authentication Logic (Controller: `Auth.php`)

```text
FUNCTION login():
    IF session has 'isLoggedIn' THEN
        CALL redirectByRole(session.role)
    ENDIF
    RETURN View('auth/login')
END FUNCTION

FUNCTION loginProcess(request):
    // 1. Input Validation
    SET rules = {
        'email': 'required|valid_email',
        'password': 'required|min_length[6]'
    }

    IF NOT validate(rules) THEN
        RETURN View('auth/login', errors)
    ENDIF

    // 2. Database Lookup
    SET user = UserModel.findByEmail(request.email)
    SET inputPassword = request.password

    // 3. Authentication Verification
    SET loginValid = FALSE
    
    IF user EXISTS THEN
        IF inputPassword EQUALS user.password THEN
            // Handle legacy plain-text passwords (Auto-migration)
            SET newHash = password_hash(inputPassword)
            UserModel.update(user.id, {'password': newHash})
            SET loginValid = TRUE
        
        ELSE IF password_verify(inputPassword, user.password) THEN
            // Verify hashed password
            SET loginValid = TRUE
        ENDIF
    ENDIF

    // 4. Session & Redirection
    IF loginValid IS TRUE THEN
        SET session_data = {
            'id_user': user.id,
            'name': user.name,
            'email': user.email,
            'role': user.role,
            'isLoggedIn': TRUE
        }
        Session.set(session_data)
        
        CALL logAktivitas('Login', 'User berhasil login')
        
        RETURN redirectByRole(user.role)
    ELSE
        Session.setFlashdata('error', 'Email atau password salah.')
        RETURN Redirect('/auth/login')
    ENDIF
END FUNCTION

FUNCTION registerProcess(request):
    // 1. Input Validation
    SET rules = {
        'name': 'required|min_length[3]',
        'email': 'required|valid_email|is_unique[users.email]',
        'password': 'required|min_length[6]',
        'confirm_password': 'matches[password]'
    }

    IF NOT validate(rules) THEN
        RETURN View('auth/register', errors)
    ENDIF

    // 2. Prepare Data
    SET name = request.name
    SET email = request.email
    SET raw_password = request.password
    
    // 3. Security: Hash Password
    // Best Practice: Always hash before saving
    SET password_hash = password_hash(raw_password, PASSWORD_DEFAULT)

    // 4. Save to Database
    UserModel.save({
        'name': name,
        'email': email,
        'password': password_hash,
        'role': 'peminjam' // Default role for public registration
    })

    // 5. Logging & Redirection
    CALL logAktivitas('Register', 'User melakukan pendaftaran akun')
    
    Session.setFlashdata('success', 'Registrasi berhasil. Silakan login.')
    RETURN Redirect('auth/login')
END FUNCTION
```

### Role-Specific Routing Logic

The system strictly separates destination paths based on the user's role.

#### Admin Flow
```text
FUNCTION redirectByRole('admin'):
    // Admin has full access to system management
    RETURN Redirect to '/admin/dashboard'
    // Dashboard loads:
    // - Statistics (Users, Borrowings)
    // - Management Menus (Users, Tools, Categories)
END FUNCTION
```

#### Petugas (Officer) Flow
```text
FUNCTION redirectByRole('petugas'):
    // Petugas manages operations
    RETURN Redirect to '/petugas/dashboard'
    // Dashboard loads:
    // - Operational Tasks (Approvals, Returns)
    // - Operational Logs
END FUNCTION
```

#### Peminjam (Borrower) Flow
```text
FUNCTION redirectByRole('peminjam'):
    // Peminjam makes requests
    RETURN Redirect to '/peminjam/dashboard'
    // Dashboard loads:
    // - Available Tools Catalog
    // - Personal Borrowing History
    // - Status Tracking
END FUNCTION
```
