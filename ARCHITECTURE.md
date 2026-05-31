# E-Commerce CTF Web Security Project - System Architecture Design

**Version**: 1.0 | **Status**: Design Phase (No Code Yet) | **Language**: English Documentation  
**Purpose**: Intentional SQL Injection Vulnerabilities for Web Security Learning

> **Vietnamese Note**: This architecture document is designed to support learning about SQL Injection vulnerabilities. It provides a realistic Laravel e-commerce platform with intentional security flaws for educational purposes.

---

## 1. EXECUTIVE SUMMARY

### 1.1 Project Goals

- Create a **realistic** e-commerce website that looks like a real production system
- **Intentionally place** SQL injection vulnerabilities in specific, auditable locations
- Provide a foundation for secure version implementation (vulnerability patching)
- Enable comprehensive **attack logging and monitoring** for educational assessment
- Support progression from exploitation → understanding → remediation

### 1.2 Supported CTF Vulnerabilities

1. **Login SQL Injection** - Authentication bypass via string concatenation
2. **UNION SQL Injection** - Data extraction from multiple tables
3. **SQL Error Leakage** - Information disclosure via exception messages
4. **Multiple CTF Flags** - Hidden at strategic locations for capture

### 1.3 Key Design Principles

| Principle          | Implementation                                                |
| ------------------ | ------------------------------------------------------------- |
| **Realism**        | Production-like Laravel folder structure, real business logic |
| **Intentionality** | Vulnerabilities explicitly documented and deliberately placed |
| **Auditability**   | Complete logging trails for grading and assessment            |
| **Educability**    | Multiple attack vectors teaching different SQLi techniques    |
| **Modularity**     | Clear separation enabling secure version replacement          |

---

## 2. SYSTEM ARCHITECTURE OVERVIEW

### 2.1 Layered Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────────┐
│                      PRESENTATION LAYER                             │
│          (Blade Templates + Bootstrap + AJAX Requests)              │
│                                                                      │
│  ├─ Homepage          ├─ Product Listing   ├─ Product Detail        │
│  ├─ Search Results    ├─ Login Form        ├─ Admin Dashboard       │
│  ├─ Cart              ├─ Checkout          └─ Attack Log Viewer     │
└────────────────┬──────────────────────────────────┬──────────────────┘
                 │                                  │
        ┌────────▼────────────────────────────────▼────────┐
        │        HTTP REQUEST/RESPONSE LAYER                │
        │  - Routing Engine  - Parameter Extraction         │
        │  - Session Management  - Request Validation       │
        └────────┬──────────────────────────────────────────┘
                 │
    ┌────────────┼────────────┐
    │            │            │
┌───▼──┐  ┌─────▼────┐  ┌────▼──┐
│Routes│  │Middleware │  │Excep- │
│      │  │Stack      │  │tions  │
└──────┘  └─────┬─────┘  └───────┘
               │
    ┌──────────▼──────────────────┐
    │  MIDDLEWARE PIPELINE         │
    │                              │
    │  ├─ DispatchQueriesRecorder │ [Query Logging]
    │  ├─ QueryLoggingMiddleware  │ [Pattern Detection]
    │  ├─ DetectSuspiciousActivity│ [Attack Detection]
    │  ├─ LogUserActivity         │ [Audit Trail]
    │  ├─ AttackLoggingMiddleware │ [Store Attack Evidence]
    │  ├─ VerifyCsrfToken        │ [CSRF Protection]
    │  └─ Authenticate            │ [Session Auth]
    └──────────┬───────────────────┘
               │
    ┌──────────▼──────────────────────────────┐
    │     CONTROLLER LAYER                     │
    │                                          │
    │  ┌──────────┐  ┌──────────┐  ┌────────┐ │
    │  │Auth      │  │Product   │  │Admin   │ │
    │  │Controller│  │Controller│  │Ctrl    │ │
    │  └──────────┘  └──────────┘  └────────┘ │
    │                                          │
    │  ┌──────────┐  ┌──────────┐  ┌────────┐ │
    │  │Cart      │  │Order     │  │Review  │ │
    │  │Controller│  │Controller│  │Ctrl    │ │
    │  └──────────┘  └──────────┘  └────────┘ │
    └──────────┬───────────────────────────────┘
               │
    ┌──────────▼──────────────────────────────┐
    │     SERVICE LAYER (Business Logic)       │
    │                                          │
    │  ┌──────────────────────────────────┐   │
    │  │ AuthService [VULNERABLE]         │   │
    │  │  - validateCredentials()         │   │
    │  │  - String concatenation, no PSS  │   │
    │  └──────────────────────────────────┘   │
    │                                          │
    │  ┌──────────────────────────────────┐   │
    │  │ ProductService [VULNERABLE]      │   │
    │  │  - searchProducts()              │   │
    │  │  - UNION injection point         │   │
    │  │  - getProductDetails()           │   │
    │  └──────────────────────────────────┘   │
    │                                          │
    │  ┌──────────────────────────────────┐   │
    │  │ AuditService [SECURE]            │   │
    │  │  - logQuery()                    │   │
    │  │  - detectPatterns()              │   │
    │  └──────────────────────────────────┘   │
    └──────────┬───────────────────────────────┘
               │
    ┌──────────▼─────────────────────────────────────┐
    │  DATABASE ACCESS LAYER                         │
    │  [PRIMARY VULNERABILITY HOTSPOT]               │
    │                                                │
    │  ┌────────────────────────────────────────┐   │
    │  │ Raw Query Execution (NO Prepared Stmt)│   │
    │  │ - Direct string concatenation         │   │
    │  │ - No parameterization                 │   │
    │  │ - Error message exposure              │   │
    │  └────────────────────────────────────────┘   │
    │                                                │
    │  Example Vulnerable Query:                    │
    │  $query = "SELECT * FROM users WHERE         │
    │            username = '$username'"           │
    └──────────┬──────────────────────────────────────┘
               │
    ┌──────────▼────────────────────────────────┐
    │      PERSISTENT DATA LAYER (MySQL)         │
    │                                            │
    │  Database: ecommerce_ctf                   │
    │                                            │
    │  Tables:                                   │
    │  ├─ users           [Auth target]         │
    │  ├─ products        [Search target]       │
    │  ├─ categories                            │
    │  ├─ carts, orders, reviews                │
    │  ├─ audit_logs      [Logging]             │
    │  ├─ attack_logs     [Security Monitoring] │
    │  └─ secrets         [CTF Flags]           │
    └────────────────────────────────────────────┘

    ┌──────────────────────────────────────────┐
    │   LOGGING & MONITORING SYSTEM             │
    │  (Outside main request flow)              │
    │                                          │
    │  ├─ Query Logging       → queries.log   │
    │  ├─ Attack Detection    → attacks.log   │
    │  ├─ Error Logging       → error.log     │
    │  ├─ Database Audit Logs → audit_logs    │
    │  └─ Attack Evidence     → attack_logs   │
    └──────────────────────────────────────────┘
```

---

## 3. REQUEST FLOW EXAMPLES: How SQL Injection Works in This System

### 3.1 Login SQLi Attack Flow

```
STEP 1: Attacker Submits Login Form
├─ URL: POST /login
├─ Parameters:
│  ├─ username: admin' --
│  └─ password: anything

STEP 2: Request hits Middleware Stack
├─ DispatchQueriesRecorder: Enables query logging
├─ QueryLoggingMiddleware: Detects quotes, flags suspicious
├─ DetectSuspiciousActivity: Logs patterns
└─ AttackLoggingMiddleware: Pre-stores suspicious request

STEP 3: Route → AuthController::authenticate()
├─ Extract username from POST data: "admin' --"
├─ Extract password: "anything"

STEP 4: AuthService::validateCredentials() [VULNERABLE]
├─ Build query with string concatenation:
│  └─ $query = "SELECT * FROM users WHERE username = '$username'
│              AND password = MD5('$password')"
│
├─ Becomes:
│  └─ "SELECT * FROM users WHERE username = 'admin' --'
│              AND password = MD5('anything')"
│
├─ The -- comments out password check!
│  └─ Effectively becomes:
│     "SELECT * FROM users WHERE username = 'admin'"
│
└─ Query executes and returns admin user record

STEP 5: Password Verification BYPASSED
├─ Database returns admin user
├─ Backend checks if user exists: TRUE
├─ No password verification occurs (commented out by --)
└─ Authentication SUCCEEDS

STEP 6: Session Established
├─ User logged in as 'admin'
├─ Session cookie set
└─ Redirect to /admin/dashboard

STEP 7: Logging & Monitoring
├─ AuditService logs the successful login
├─ AttackLoggingMiddleware updates attack_logs:
│  ├─ payload: "admin' --"
│  ├─ detected_patterns: ['single_quote', 'sql_comment']
│  ├─ severity: 'critical'
│  ├─ was_successful: true
│  └─ admin_dashboard_accessed: true
│
└─ Query captured in queries.log for analysis

RESULT: ✅ Attack succeeded - CTF Flag 1 can now be extracted
```

### 3.2 UNION SQL Injection Attack Flow

```
STEP 1: Attacker Probes Product Search
├─ URL: GET /products/search?q=shoe' ORDER BY 1--
├─ Purpose: Determine number of columns
├─ Tries: ORDER BY 1, 2, 3, 4, 5, 6...

STEP 2: ProductController::search() receives query
├─ Get search parameter: "shoe' ORDER BY 1--"

STEP 3: ProductService::searchProducts() [VULNERABLE]
├─ Build query:
│  └─ "SELECT id,name,price,category,rating,description
│              FROM products
│              WHERE name LIKE '%$search%'"
│
├─ Becomes:
│  └─ "SELECT id,name,price,category,rating,description
│              FROM products
│              WHERE name LIKE '%shoe' ORDER BY 1--%'"
│
└─ Returns products ordered by column 1

STEP 4: Column Count Enumeration
├─ Try ORDER BY 7 → Error (no 7th column)
├─ Try ORDER BY 6 → Works!
└─ Conclusion: 6 columns in result set

STEP 5: Craft UNION SELECT Injection
├─ Build payload:
│  └─ "' UNION SELECT 1,2,username,4,5,6 FROM users -- "
│
├─ Resulting query:
│  └─ "SELECT id,name,price,category,rating,description
│              FROM products
│              WHERE name LIKE '%' UNION SELECT 1,2,username,
│              4,5,6 FROM users -- '%'"
│
└─ Database returns: product rows + usernames in 3rd column

STEP 6: Results Rendered in Search Results Page
├─ Column mapping:
│  ├─ ID → 1 (hidden)
│  ├─ Name → "2" (displays as product name)
│  ├─ Price → username (displays as price)
│  ├─ Category → "4"
│  ├─ Rating → "5"
│  └─ Description → "6"
│
├─ Output looks like search results but contains usernames!
└─ Attacker can extract user data visible in product table

STEP 7: Extract Additional Data
├─ UNION SELECT email, password fields next
├─ Then try: SELECT table_name FROM information_schema.tables
├─ Or: SELECT column_name FROM information_schema.columns
└─ Progressively extract entire database structure

STEP 8: Attack Logging
├─ AttackLoggingMiddleware captures full payload
├─ QueryLoggingMiddleware logs actual SQL sent to DB
├─ attack_logs stores:
│  ├─ payload: complete injected query
│  ├─ attack_type: 'union_injection'
│  ├─ was_successful: true (results changed)
│  ├─ detected_patterns: ['UNION', 'SELECT']
│  ├─ severity: 'critical'
│  └─ extracted_data: usernames visible
│
└─ Evidence ready for grading/analysis

RESULT: ✅ Attack succeeded - CTF Flag 2 extracted from secrets table
```

### 3.3 Error-Based SQLi Flow (Admin Dashboard)

```
STEP 1: Attacker Accesses Admin Dashboard
├─ URL: GET /admin/users
├─ Malicious parameter in request (crafted injection)

STEP 2: DashboardController::getUsers()
├─ Query built with concatenated role variable
├─ $query = "SELECT * FROM users WHERE role = '$role'"

STEP 3: Attacker Triggers MySQL Error
├─ Payload: 1' AND (SELECT 1 FROM (SELECT COUNT(*),
│   CONCAT(0x7e,(SELECT @@version),0x7e) AS x FROM
│   information_schema.tables GROUP BY x) a) --
│
├─ Intent: Extract MySQL version info
├─ Error message returned instead of data

STEP 4: Exception Handler in Development Mode
├─ Exception caught but NOT sanitized
├─ Full error message returned to browser
├─ Stack trace visible showing:
│  ├─ SQL query that was executed
│  ├─ Database structure hints
│  ├─ File paths (information disclosure)
│  ├─ Line numbers with vulnerable code
│  └─ MySQL version: "5.7.36-0ubuntu0.20.04.1"
│
└─ Error page displays all sensitive information

STEP 5: Information Disclosed to Attacker
├─ MySQL version discovered
├─ Confirms Ubuntu 20.04 OS
├─ Table names partially revealed
├─ Column structure hinted in error
└─ Full query structure visible

STEP 6: Logging (Attack Log Page Shows Details)
├─ /admin/attack-logs page displays:
│  ├─ Full error message from DB
│  ├─ Query that triggered error
│  ├─ Stack trace
│  ├─ Attacker IP
│  └─ Timestamp
│
└─ Educational value: Shows how errors leak info

STEP 7: Using Leaked Information
├─ Attacker now knows:
│  ├─ Exact MySQL version (can research known exploits)
│  ├─ Database structure from error hints
│  ├─ File system layout
│  └─ Craft next query based on disclosed information
│
└─ Attack chain continues with more precision

RESULT: ✅ Information disclosure attack succeeded - Can use for further exploitation
```

---

## 4. CORE MODULE STRUCTURE

### 4.1 Module Responsibility Matrix

| Module                 | Layer   | Vulnerable | Details                                       |
| ---------------------- | ------- | ---------- | --------------------------------------------- |
| **AuthController**     | Web     | ✅ YES     | Login form handler - direct auth attempt      |
| **AuthService**        | Service | ✅ YES     | `validateCredentials()` - string concat query |
| **ProductController**  | Web     | ✅ YES     | Search endpoint - receives user input         |
| **ProductService**     | Service | ✅ YES     | `searchProducts()` - UNION injection point    |
| **AdminDashboardCtrl** | Web     | PARTIAL    | Error disclosure - logs show errors           |
| **CartController**     | Web     | ❌ NO      | Uses Eloquent ORM - parametrized              |
| **OrderController**    | Web     | ❌ NO      | Uses Eloquent ORM - parametrized              |
| **AuditService**       | Service | ❌ NO      | Logging only - paraneterized queries          |
| **AttackDetectionSvc** | Service | ❌ NO      | Pattern detection - no SQL                    |

### 4.2 Routes & Vulnerability Map

```
VULNERABLE ROUTES (Penetration Testing Targets):
├─ POST /login [VULNERABLE] → AuthController::authenticate()
│  └─ Type: String-based SQLi (username field)
│  └─ Entry Point: POST parameter 'username'
│  └─ Exploitation: admin' -- or ' OR '1'='1
│
├─ GET /products/search [VULNERABLE] → ProductController::search()
│  └─ Type: UNION-based SQLi
│  └─ Entry Point: GET parameter 'q'
│  └─ Exploitation: ' UNION SELECT ... FROM ...
│
├─ GET /api/products/filter [VULNERABLE] → ProductController::filter()
│  └─ Type: Multiple concatenation points
│  └─ Entry Point: price_min, price_max, category parameters
│  └─ Exploitation: Similar to search
│
├─ GET /admin/users [VULNERABLE] → DashboardController::getUsers()
│  └─ Type: Error-based SQLi (information disclosure)
│  └─ Entry Point: Query parameters
│  └─ Exploitation: Trigger MySQL errors
│
└─ GET /admin/attack-logs [DISPLAYS ERRORS] → AttackLogController::index()
   └─ Type: Information Display
   └─ Shows: Full SQL errors from attack attempts
   └─ Educational: Students see error messages

SECURE ROUTES (Using Eloquent ORM):
├─ POST /register → AuthController::register()
├─ POST /cart/add → CartController::store()
├─ POST /cart/checkout → CartController::checkout()
├─ POST /orders → OrderController::create()
├─ GET /profile → ProfileController::show()
└─ All admin POST/PUT/DELETE operations
```

---

## 5. DATABASE SCHEMA OVERVIEW

### 5.1 Critical Tables for CTF

```
TABLE: users [AUTH TARGET]
├─ id (INT, PK)
├─ username (VARCHAR 255, UNIQUE)
├─ email (VARCHAR 255, UNIQUE)
├─ password (VARCHAR 255)
├─ role (ENUM: user, admin, moderator)
├─ is_active (BOOLEAN)
├─ created_at, updated_at, deleted_at (TIMESTAMPS)
│
PURPOSE: Login SQLi target - passwords visible in some views
ATTACK: admin' -- bypasses password check


TABLE: products [SEARCH TARGET]
├─ id (INT, PK)
├─ name (VARCHAR 255)
├─ slug (VARCHAR 255, UNIQUE)
├─ description (TEXT)
├─ price (DECIMAL 10,2)
├─ stock (INT)
├─ category_id (INT, FK)
├─ rating (DECIMAL 3,2)
├─ is_active (BOOLEAN)
├─ created_at, updated_at, deleted_at (TIMESTAMPS)
│
PURPOSE: UNION injection target - 6 columns
ATTACK: ' UNION SELECT id,name,email,password,role,created_at FROM users


TABLE: secrets [CTF FLAG STORAGE]
├─ id (INT, PK)
├─ secret_key (VARCHAR 100, UNIQUE)
├─ secret_value (TEXT) - THE ACTUAL FLAG
├─ category (VARCHAR 50)
│  └─ Values: login_sqli, union_sqli, error_based
├─ difficulty (ENUM: easy, medium, hard)
├─ hidden_location (VARCHAR 255)
├─ hint (TEXT)
├─ points (INT)
├─ is_active (BOOLEAN)
├─ created_at (TIMESTAMP)
│
PURPOSE: Stores CTF flags
STORAGE: Directly queryable via UNION injection
EXAMPLE:
  id: 1
  secret_key: "flag_login_sqli"
  secret_value: "FLAG{login_sqli_admin_bypass}"
  category: "login_sqli"
  difficulty: "easy"
  hint: "Try logging in without entering password"


TABLE: attack_logs [ATTACK EVIDENCE]
├─ id (INT, PK)
├─ user_id (INT, FK, NULLABLE)
├─ attack_type (VARCHAR 100)
│  └─ Values: sql_injection, xss, csrf, etc
├─ endpoint (VARCHAR 255) - which route was attacked
├─ method (VARCHAR 10) - GET, POST, etc
├─ payload (TEXT) - FULL ATTACK PAYLOAD
├─ detected_patterns (JSON) - quotes, UNION, SELECT, etc
├─ severity (ENUM: low, medium, high, critical)
├─ ip_address (VARCHAR 45)
├─ user_agent (TEXT)
├─ raw_query (TEXT) - THE EXECUTED SQL QUERY
├─ sql_error (TEXT) - ERROR MESSAGE IF ANY
├─ was_successful (BOOLEAN)
├─ created_at (TIMESTAMP)
│
PURPOSE: Evidence collection for analysis
DISPLAY: Shown on /admin/attack-logs page
EDUCATIONAL: Students see what worked and why


TABLE: audit_logs [ACTIVITY TRAIL]
├─ id (INT, PK)
├─ user_id (INT, FK, NULLABLE)
├─ action (VARCHAR 100) - login, search, view_product, etc
├─ entity_type (VARCHAR 100) - users, products, etc
├─ entity_id (INT)
├─ old_values (JSON)
├─ new_values (JSON)
├─ ip_address (VARCHAR 45)
├─ user_agent (TEXT)
├─ created_at (TIMESTAMP)
│
PURPOSE: Track legitimate user activity
OUTPUT: Queryable for forensic analysis
```

---

## 6. MIDDLEWARE PIPELINE ARCHITECTURE

### 6.1 Middleware Execution Order (Critical!)

```
Incoming Request
│
├─ 1. TrustProxies
│  └─ Handles proxy headers (X-Forwarded-For, etc)
│
├─ 2. CheckForMaintenanceMode
│  └─ Blocks requests if app is in maintenance
│
├─ 3. ValidatePostSize
│  └─ Prevents excessively large POST bodies
│
├─ 4. TrimStrings & ConvertEmptyStringsToNull
│  └─ Input normalization
│
├─ 5. DispatchQueriesRecorder [CUSTOM]
│  │  PURPOSE: Enable database query logging
│  │  ACTION: Registers database event listeners
│  │  LOGS TO: storage/logs/queries.log
│  └─ All queries from this point forward are logged
│
├─ 6. QueryLoggingMiddleware [CUSTOM]
│  │  PURPOSE: Detect suspicious query patterns
│  │  DETECTS: Quotes, UNION, SELECT keywords, comments
│  │  ACTION: Flags potentially injected queries
│  └─ Marks request as suspicious if patterns found
│
├─ 7. DetectSuspiciousActivity [CUSTOM]
│  │  PURPOSE: Real-time attack detection
│  │  ANALYZES: Request patterns, rate limiting, anomalies
│  │  ACTION: Increments attack counter per IP
│  └─ Can block if threshold exceeded
│
├─ 8. LogUserActivity [CUSTOM]
│  │  PURPOSE: Audit trail of all activities
│  │  LOGS: User ID, endpoint, IP, method
│  └─ Records to audit_logs table
│
├─ 9. AttackLoggingMiddleware [CUSTOM]
│  │  PURPOSE: Store attack evidence for analysis
│  │  STORES: Full payload, patterns, severity
│  │  TIMING: After route matching
│  └─ Creates attack_logs entry if suspicious
│
├─ 10. EncryptCookies & AddQueuedCookiesToResponse
│  └─ Handles cookie encryption/decryption
│
├─ 11. StartSession
│  └─ Initializes session management
│
├─ 12. ShareErrorsFromSession
│  └─ Makes validation errors available to views
│
├─ 13. VerifyCsrfToken
│  └─ CSRF protection (can be bypassed in vulnerable mode)
│
├─ 14. Authenticate [Route Middleware]
│  └─ Checks user is logged in (applied per-route)
│
├─ 15. CheckAdminRole [CUSTOM Route Middleware]
│  └─ Verifies user is admin (applied to admin routes)
│
└─ Request reaches Controller
   └─ Business logic execution
```

### 6.2 Custom Middleware Details

**DispatchQueriesRecorder**

```
Responsibility: Enable query logging
Executed: On every request
Side Effects:
  ├─ Registers database query listener
  ├─ Stores start time
  ├─ Records executed SQL
  ├─ Captures execution time
  └─ Logs bindings (if any)

Output:
  ├─ File: storage/logs/queries.log
  └─ Format: [TIME] [DURATION] SQL [BINDINGS]
```

**QueryLoggingMiddleware**

```
Responsibility: Detect injection patterns in requests
Executed: After routing, before controller

Pattern Detection:
  ├─ Single quotes: ' or "
  ├─ SQL keywords: UNION, SELECT, DROP, EXEC, etc
  ├─ Comments: --, #, /* */
  ├─ Escape attempts: \\
  ├─ Statement separators: ;
  └─ Special chars: *, $, @

Actions:
  ├─ Flag request as suspicious
  ├─ Log patterns found
  ├─ Add to attack_logs for storage
  └─ Continue (does not block)
```

**DetectSuspiciousActivity**

```
Responsibility: Real-time attack detection & prevention
Executed: Early in middleware stack

Detections:
  ├─ Multiple failed logins from IP
  ├─ Rapid requests from same IP
  ├─ Non-existent endpoint access patterns
  ├─ Payload size anomalies
  └─ Unusual parameter patterns

Actions:
  ├─ Increment attack counter
  ├─ Create alert if severity > medium
  ├─ Block IP after N attempts (configurable)
  └─ Log detailed information
```

**AttackLoggingMiddleware**

```
Responsibility: Capture full attack evidence
Executed: After route matching (knows endpoint)

Stored Information:
  ├─ Full payload (raw request data)
  ├─ Endpoint attacked
  ├─ HTTP method
  ├─ Detected patterns (JSON array)
  ├─ Calculated severity
  ├─ IP address & User agent
  ├─ Timestamp
  └─ Success status (did it work?)

Database Table: attack_logs
Output: Used for /admin/attack-logs display
```

---

## 7. LOGGING SYSTEM ARCHITECTURE

### 7.1 Multi-Layer Logging Strategy

```
Application Logs (File-based):
│
├─ laravel.log
│  └─ Default Laravel logging
│     ├─ Errors & exceptions
│     ├─ Queue jobs
│     └─ General application events
│
├─ queries.log [CUSTOM]
│  └─ Database queries
│     ├─ Full SQL statement
│     ├─ Execution time (ms)
│     ├─ Number of rows affected
│     ├─ Query bindings
│     └─ Database connection info
│
├─ error.log [CUSTOM]
│  └─ Application errors
│     ├─ Exception messages
│     ├─ Stack traces
│     ├─ File paths
│     └─ Line numbers
│
└─ attacks.log [CUSTOM]
   └─ Suspicious activity
      ├─ Attack pattern detected
      ├─ Payload details
      ├─ Attacking IP
      └─ Timestamp

Persistent Logs (Database):
│
├─ audit_logs table
│  └─ User activity
│     ├─ Who did what
│     ├─ When (timestamp)
│     ├─ From where (IP)
│     ├─ Result (success/fail)
│     └─ Searchable & reportable
│
└─ attack_logs table
   └─ Attack evidence
      ├─ Full payload captured
      ├─ Detected patterns (JSON)
      ├─ Severity classification
      ├─ Success status
      ├─ Related SQL error
      └─ Visible on /admin/attack-logs
```

### 7.2 Attack Log Page (`/admin/attack-logs`)

**Purpose**: Educational display of exploitation attempts

**Displayed Information**:

```
For Each Attack Entry:
├─ Attack ID (unique identifier)
├─ Timestamp (when it happened)
├─ Attacker IP address
├─ Attack type (SQL Injection, etc)
├─ Target endpoint (/login, /products/search, etc)
├─ HTTP method (GET, POST)
├─ Payload (full user input that was sent)
├─ Detected patterns (quotes, UNION, SELECT, etc)
├─ Severity badge (color-coded: low, medium, high, critical)
├─ Was it successful? (did it actually work?)
├─ Related SQL error message (if one occurred)
├─ Related query (the actual SQL executed)
└─ Stack trace link (click to expand)

Click Details → Shows:
├─ Full payload
├─ Exact SQL query sent to database
├─ Complete error message from MySQL
├─ Stack trace with file paths and line numbers
├─ Database connection info
└─ Request headers (User-Agent, etc)
```

**Filters Available**:

```
├─ By Date Range (from/to)
├─ By Attack Type (dropdown: all, sql_injection, xss, csrf)
├─ By Severity (critical, high, medium, low)
├─ By IP Address
├─ By Endpoint
├─ By Success Status (successful/failed)
└─ By User (if authenticated)
```

**Educational Value**:

```
Students Can:
├─ See which attacks worked
├─ Learn what error messages revealed
├─ Study SQL queries that were executed
├─ Understand detection mechanisms
├─ Learn from failed attack attempts
├─ Review exploitation techniques
└─ Create writeups for documentation
```

---

## 8. CTF FLAG PLACEMENT & RETRIEVAL

### 8.1 Flag Storage & Discovery

**Flag 1: Login SQLi Flag (EASY)**

```
Location: secrets table + admin user record
Storage:
  ├─ secrets.secret_value: "FLAG{sql_injection_admin_login_bypass}"
  └─ users.password: Flag visible in password field (plaintext or hint)

Discovery Method 1: Direct authentication bypass
  ├─ Login with: admin' --
  ├─ Bypasses password check
  ├─ Can view user profile → see password hint
  └─ Contains flag or hint to flag

Discovery Method 2: Extract from users table
  ├─ Use UNION SELECT on users.password field
  ├─ Get admin password
  ├─ Password contains flag
  └─ FLAG{sql_injection_admin_login_bypass}

Difficulty: Easy (immediately visible after login bypass)
Points: 100
Hint: "Try logging in without entering a password"
```

**Flag 2: UNION SQLi Flag (MEDIUM)**

```
Location: secrets table
Storage:
  ├─ secret_key: "flag_union_sqli"
  ├─ secret_value: "FLAG{union_select_secrets_table_found}"
  └─ difficulty: "easy" (for ease of finding)

Discovery Method:
  Step 1: Search products with: ' ORDER BY 1--
    ├─ Then: ' ORDER BY 2--
    ├─ ... up to ' ORDER BY 6--
    ├─ ' ORDER BY 7-- → ERROR (6 columns max)
    └─ Conclusion: 6 columns in SELECT

  Step 2: Craft UNION payload
    ├─ " ' UNION SELECT 1,2,3,4,5,6 -- "
    ├─ " ' UNION SELECT 1,secret_key,secret_value,4,5,6
    │   FROM secrets WHERE difficulty='easy' -- "
    └─ Results show flags in search results!

  Step 3: Collect all secrets
    ├─ Iterate through different UNION queries
    ├─ Extract all flag values
    └─ Store for writeup

Difficulty: Medium (requires column enumeration first)
Points: 200
Hint: "Count the columns in the product search results"
```

**Flag 3: Error-Based SQLi Flag (HARD)**

```
Location: MySQL version + database info from errors
Storage:
  ├─ Leaked via MySQL error messages
  ├─ Not stored in secrets table directly
  └─ Must be extracted from error output

Discovery Method:
  Step 1: Access /admin/users (might require privilege escalation)

  Step 2: Trigger MySQL version extraction
    ├─ Payload: 1' AND (SELECT 1 FROM (SELECT COUNT(*),
    │   CONCAT(0x7e,(SELECT @@version),0x7e) AS x FROM
    │   information_schema.tables GROUP BY x) a) --
    └─ Causes intentional error with version embedded

  Step 3: Parse error message
    ├─ Error reveals: "MySQL 5.7.36-0ubuntu0.20.04.1"
    ├─ FLAG{mysql_5.7.36_ubuntu_server_found}
    └─ Submit flag

  Step 4: Bonus - Extract database structure
    ├─ Errors reveal table names
    ├─ Errors reveal column names
    ├─ Errors reveal relationship structure
    └─ Better understanding of target system

Difficulty: Hard (requires database knowledge)
Points: 300
Hint: "Trigger MySQL errors to reveal system information"
```

**Flag 4: Information Disclosure Bonus**

```
Location: Error messages on /admin/attack-logs page
Storage:
  ├─ Displayed in attack log details
  ├─ Full SQL errors visible
  ├─ Stack traces exposed
  └─ File paths revealed

Discovery:
  ├─ View /admin/attack-logs
  ├─ Click on any error-based attack
  ├─ Expand details
  ├─ See full error messages
  ├─ See stack traces
  └─ Extract information (database schema, etc)

Difficulty: Easy (just viewing)
Points: 50 (bonus)
Learning: Shows information disclosure risks
```

### 8.2 Secrets Table Seed Data

```
INSERT INTO secrets VALUES
(1, 'flag_login_sqli', 'FLAG{sql_injection_admin_login_bypass}',
 'login_injection', 'easy', 'admin user password field',
 'Try login with: admin' --, 100, TRUE, NOW()),

(2, 'flag_union_sqli', 'FLAG{union_select_secrets_table_found}',
 'union_injection', 'medium', 'product search results',
 'Use UNION SELECT to query secrets table', 200, TRUE, NOW()),

(3, 'flag_error_based', 'FLAG{mysql_5.7.36_ubuntu_version_extracted}',
 'error_injection', 'hard', 'admin dashboard errors',
 'Trigger MySQL errors to extract version info', 300, TRUE, NOW());
```

---

## 9. WHY THIS ARCHITECTURE SUITS WEB SECURITY CTF

### 9.1 Educational Alignment

✅ **Realistic Production Pattern**

- Students learn Laravel as used in real jobs
- Architecture mirrors actual e-commerce platforms
- Vulnerabilities are authentic (not artificial)
- Transferable knowledge to penetration testing

✅ **Intentional Vulnerability Placement**

- Clearly marked vulnerable code paths
- Vulnerabilities are **replaceable** with secure versions
- Shows that same framework can be secure or vulnerable (code matters!)
- Teaches defensive programming

✅ **Multiple Attack Vectors**

- String-based SQLi (login form)
- UNION-based SQLi (search function)
- Error-based SQLi (admin dashboard)
- Information disclosure via error messages
- Teaches comprehensive exploitation techniques

### 9.2 Assessment & Grading

✅ **Complete Audit Trail**

- Every attack attempt logged
- Timestamps and IP addresses recorded
- Payloads captured verbatim
- Success/failure status tracked

✅ **Transparent Exploitation Path**

- Teachers can review exactly what students exploited
- Attack log page shows evidence
- Can verify understanding (not just luck)
- Clear progression from reconnaissance → exploitation

✅ **Skill Progression**

- Easy flags (login SQLi) - teaches fundamentals
- Medium flags (UNION) - teaches advanced techniques
- Hard flags (error-based) - teaches system knowledge
- Bonus flags - teaches defensive perspective

### 9.3 Progression Path

**Stage 1: Vulnerable Application (Week 1-2)**

```
Phase: Exploitation & Learning
├─ Run vulnerable Laravel app
├─ Attempt SQL injection on multiple vectors
├─ Capture flags
├─ Document findings
└─ Generate penetration test report
```

**Stage 2: Analysis & Understanding (Week 3-4)**

```
Phase: Security Analysis
├─ Review vulnerable code
├─ Understand root causes
├─ Study attack logs
├─ Learn why defenses failed
└─ Create vulnerability analysis document
```

**Stage 3: Remediation (Week 5-6)**

```
Phase: Secure Implementation
├─ Given vulnerabilities list
├─ Implement parameterized queries
├─ Add input validation
├─ Deploy secure version
├─ Re-test that attacks fail
└─ Submit secure application
```

**Stage 4: Validation (Week 7-8)**

```
Phase: Verification & Presentation
├─ Run pen tests on secure version
├─ Verify all vulnerabilities fixed
├─ Confirm functionality intact
├─ Present findings to class
└─ Discuss lessons learned
```

---

## 10. FOLDER STRUCTURE (Standard Laravel Convention)

```
ecommerce-ctf/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          [VULNERABLE]
│   │   │   ├── ProductController.php       [VULNERABLE]
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ReviewController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── AttackLogController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php [VULNERABLE]
│   │   │       ├── ProductController.php
│   │   │       └── AttackLogController.php
│   │   │
│   │   ├── Middleware/
│   │   │   ├── DispatchQueriesRecorder.php
│   │   │   ├── QueryLoggingMiddleware.php
│   │   │   ├── DetectSuspiciousActivity.php
│   │   │   ├── LogUserActivity.php
│   │   │   ├── CheckAdminRole.php
│   │   │   └── AttackLoggingMiddleware.php
│   │   │
│   │   └── Requests/
│   │       ├── LoginRequest.php
│   │       ├── ProductSearchRequest.php
│   │       └── CheckoutRequest.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Cart.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Review.php
│   │   ├── AuditLog.php
│   │   ├── AttackLog.php
│   │   └── Secret.php
│   │
│   ├── Services/
│   │   ├── AuthService.php               [VULNERABLE]
│   │   ├── ProductService.php            [VULNERABLE]
│   │   ├── CartService.php
│   │   ├── OrderService.php
│   │   ├── ReviewService.php
│   │   ├── AuditService.php
│   │   └── AttackDetectionService.php
│   │
│   ├── Events/
│   │   ├── UserLoggedIn.php
│   │   ├── SuspiciousActivityDetected.php
│   │   └── AttackAttempted.php
│   │
│   ├── Listeners/
│   │   ├── LogUserLogin.php
│   │   └── AlertAdministrator.php
│   │
│   └── Exceptions/
│       └── Handler.php                   [Modified to show errors]
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php
│   │   │   └── admin.blade.php
│   │   │
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   │
│   │   ├── products/
│   │   │   ├── index.blade.php
│   │   │   ├── show.blade.php
│   │   │   └── search.blade.php
│   │   │
│   │   ├── cart/
│   │   │   ├── index.blade.php
│   │   │   └── checkout.blade.php
│   │   │
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── users.blade.php
│   │   │   ├── orders.blade.php
│   │   │   ├── products.blade.php
│   │   │   └── attack-logs.blade.php
│   │   │
│   │   └── errors/
│   │       └── 500.blade.php
│   │
│   ├── css/
│   │   └── app.css
│   │
│   └── js/
│       └── app.js
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000000_create_users_table.php
│   │   ├── 2024_01_01_000001_create_products_table.php
│   │   ├── 2024_01_01_000002_create_categories_table.php
│   │   ├── 2024_01_01_000003_create_carts_table.php
│   │   ├── 2024_01_01_000004_create_orders_table.php
│   │   ├── 2024_01_01_000005_create_order_items_table.php
│   │   ├── 2024_01_01_000006_create_reviews_table.php
│   │   ├── 2024_01_01_000007_create_audit_logs_table.php
│   │   ├── 2024_01_01_000008_create_attack_logs_table.php
│   │   └── 2024_01_01_000009_create_secrets_table.php
│   │
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── UserSeeder.php
│   │   ├── CategorySeeder.php
│   │   ├── ProductSeeder.php
│   │   ├── OrderSeeder.php
│   │   ├── ReviewSeeder.php
│   │   ├── AttackLogSeeder.php
│   │   └── SecretSeeder.php
│   │
│   └── factories/
│       ├── UserFactory.php
│       ├── ProductFactory.php
│       └── ReviewFactory.php
│
├── storage/
│   ├── logs/
│   │   ├── laravel.log
│   │   ├── queries.log
│   │   ├── attacks.log
│   │   └── error.log
│   │
│   ├── app/
│   │   └── uploads/
│   │
│   └── framework/
│       ├── cache/
│       ├── sessions/
│       └── views/
│
├── tests/
│   ├── Feature/
│   │   ├── AuthTest.php
│   │   ├── ProductSearchTest.php
│   │   └── AdminTest.php
│   │
│   └── Unit/
│       └── ServiceTest.php
│
├── public/
│   ├── index.php
│   ├── css/
│   ├── js/
│   └── images/
│
├── bootstrap/
│   ├── app.php
│   ├── cache/
│   └── providers.php
│
├── config/
│   ├── app.php
│   ├── database.php
│   ├── logging.php
│   └── security.php
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── vite.config.js
├── phpunit.xml
├── ARCHITECTURE.md         [THIS FILE]
└── README.md
```

---

## 11. IMPLEMENTATION ROADMAP (No Code Yet)

### Phase 1: Foundation Setup

- [ ] Create database migrations for all 9 tables
- [ ] Create Eloquent models with relationships
- [ ] Create database seeders with sample data
- [ ] Run migrations and seeds to populate database
- [ ] Verify database structure

### Phase 2: Vulnerable Controllers & Services

- [ ] AuthService::validateCredentials() - STRING CONCATENATION
- [ ] ProductService::searchProducts() - UNION INJECTION POINT
- [ ] AuthController::authenticate() - route vulnerable code
- [ ] ProductController::search() - route vulnerable code
- [ ] AdminDashboardController - display errors

### Phase 3: Frontend Templates

- [ ] Product listing page (Blade template)
- [ ] Product detail page
- [ ] Search results page
- [ ] Login form
- [ ] Admin dashboard
- [ ] Admin attack-logs page

### Phase 4: Middleware & Logging

- [ ] DispatchQueriesRecorder middleware
- [ ] QueryLoggingMiddleware implementation
- [ ] DetectSuspiciousActivity middleware
- [ ] LogUserActivity middleware
- [ ] AttackLoggingMiddleware implementation
- [ ] Configure logging to files and database

### Phase 5: Testing & Verification

- [ ] Test login SQLi vulnerability
- [ ] Test UNION SELECT vulnerability
- [ ] Test error-based vulnerability
- [ ] Verify flags are discoverable
- [ ] Verify logging captures evidence
- [ ] Generate sample attack log data

---

## 12. KEY DECISIONS & RATIONALE

### Design Decision 1: Raw SQL Queries (Not ORM)

**Decision**: Use raw `DB::select()` in vulnerable services  
**Rationale**:

- Demonstrates real vulnerability (many developers make this mistake)
- Shows the difference between ORM and raw SQL security
- Makes for a clear before/after comparison in secure version

### Design Decision 2: Error Display in Dev Mode

**Decision**: Show full SQL errors in development mode  
**Rationale**:

- Teaches information disclosure risk
- Admin attack-logs page shows errors for educational analysis
- Real apps accidentally do this too
- Demonstrates proper error handling importance

### Design Decision 3: No Built-in Constraints

**Decision**: Skip database-level constraints that would prevent injection  
**Rationale**:

- Focuses on code-level vulnerability (not infrastructure)
- Makes it truly a coding problem, not a configuration issue
- Teaches developers, not DBAs

### Design Decision 4: Separate Attack Logging

**Decision**: Dedicated attack_logs table + middleware  
**Rationale**:

- Complete audit trail for assessment
- Separate from regular audit_logs (for forensics)
- Educational tool showing what attacks look like
- Can replay attacks for studying

### Design Decision 5: CTF Flags in secrets Table

**Decision**: Store flags in database, queryable  
**Rationale**:

- Students must understand database structure to find them
- Requires actual exploitation (not just memorization)
- Realistic (secrets are often in databases)
- Multiple discovery methods possible

---

## 13. SUCCESS CRITERIA

### Architectural Success

✅ All vulnerable code paths clearly documented  
✅ All attack entry points obvious to penetration testers  
✅ All attacks easily logged and analyzed  
✅ Application appears professional and realistic  
✅ Database structure is reasonable for e-commerce

### Security CTF Success

✅ 3+ discoverable CTF flags at varying difficulty levels  
✅ Multiple SQL injection types supported  
✅ Complete audit trail of all exploitation attempts  
✅ Attack log page educational and transparent  
✅ Clear progression path (easy → medium → hard)

### Educational Success

✅ Students learn real Laravel patterns  
✅ Students learn exploitation techniques  
✅ Students learn secure coding practices  
✅ Students create professional penetration reports  
✅ Students understand defense mechanisms

---

## NEXT PHASE: CODE IMPLEMENTATION

This document is **DESIGN ONLY** - No code has been written yet.

When ready to implement, follow the 5-phase roadmap above.

Key principle: **Code must follow this architecture exactly.**

All vulnerabilities must be clearly documented with code comments.

---

**Document Status**: ✅ Architectural Design Complete  
**Ready For**: Code Implementation Phase  
**Estimated Implementation Time**: 2-3 weeks (including testing)  
**Version Control**: Use git to track vulnerable → secure transformation
└─────────────────────────────────────────────────────────────┘

```

---

## 3. CẤU TRÚC FOLDER DỰ ÁN (Chuẩn Laravel)

```

atan/
├── app/
│ ├── Http/
│ │ ├── Controllers/
│ │ │ ├── AuthController.php [VULNERABLE]
│ │ │ ├── ProductController.php [VULNERABLE]
│ │ │ ├── SearchController.php [VULNERABLE]
│ │ │ ├── AdminController.php
│ │ │ └── HomeController.php
│ │ ├── Middleware/
│ │ │ ├── Authenticate.php
│ │ │ ├── LogRequests.php
│ │ │ └── ErrorHandler.php [LEAK ERROR]
│ │ └── Requests/
│ │ ├── LoginRequest.php
│ │ └── SearchRequest.php
│ ├── Models/
│ │ ├── User.php [VULNERABLE DATA]
│ │ ├── Product.php
│ │ ├── Category.php
│ │ ├── Search.php
│ │ ├── Log.php
│ │ └── Flag.php
│ └── Services/
│ ├── ProductService.php [Contains Raw SQL]
│ ├── SearchService.php [VULNERABLE]
│ ├── AuthService.php [VULNERABLE]
│ └── LogService.php
│
├── database/
│ ├── migrations/
│ │ ├── 2024_01_01_create_users_table.php
│ │ ├── 2024_01_02_create_products_table.php
│ │ ├── 2024_01_03_create_categories_table.php
│ │ ├── 2024_01_04_create_searches_table.php
│ │ ├── 2024_01_05_create_logs_table.php
│ │ └── 2024_01_06_create_flags_table.php
│ └── seeders/
│ ├── DatabaseSeeder.php
│ ├── UserSeeder.php
│ ├── ProductSeeder.php
│ ├── CategorySeeder.php
│ └── FlagSeeder.php
│
├── resources/
│ ├── views/
│ │ ├── layouts/
│ │ │ ├── app.blade.php
│ │ │ └── admin.blade.php
│ │ ├── auth/
│ │ │ ├── login.blade.php
│ │ │ └── register.blade.php
│ │ ├── products/
│ │ │ ├── index.blade.php
│ │ │ ├── show.blade.php
│ │ │ └── search.blade.php
│ │ ├── admin/
│ │ │ ├── dashboard.blade.php
│ │ │ ├── logs.blade.php
│ │ │ └── flags.blade.php
│ │ └── home/
│ │ └── index.blade.php
│ └── css/, js/
│
├── routes/
│ ├── web.php [Main Routes]
│ └── api.php [API Routes]
│
├── config/
│ ├── app.php
│ ├── database.php
│ └── logging.php
│
└── storage/
└── logs/
└── laravel.log [Request Logs]

```

---

## 4. DATABASE SCHEMA (Entity Relationship Diagram)

### 4.1 Bảng `users`

```

users (id, email, password, username, role, created_at, updated_at)

- id: INT PRIMARY KEY AUTO_INCREMENT
- email: VARCHAR(255) UNIQUE
- password: VARCHAR(255) [Hashed with bcrypt]
- username: VARCHAR(100)
- role: ENUM('user', 'admin')
- created_at, updated_at: TIMESTAMP
- Lỗ hổng: Raw SQL ở login (có thể bypass)

```

### 4.2 Bảng `products`

```

products (id, name, description, price, category_id, stock, created_at)

- id: INT PRIMARY KEY AUTO_INCREMENT
- name: VARCHAR(255)
- description: TEXT
- price: DECIMAL(10,2)
- category_id: INT FOREIGN KEY (categories.id)
- stock: INT
- created_at, updated_at: TIMESTAMP
- Lỗ hổng: Search functionality dùng raw SQL LIKE

```

### 4.3 Bảng `categories`

```

categories (id, name, slug, description)

- id: INT PRIMARY KEY AUTO_INCREMENT
- name: VARCHAR(100)
- slug: VARCHAR(100)
- description: TEXT

```

### 4.4 Bảng `searches` (Tracking user searches)

```

searches (id, user_id, query, result_count, created_at)

- id: INT PRIMARY KEY AUTO_INCREMENT
- user_id: INT FOREIGN KEY (users.id) [Nullable]
- query: TEXT [Raw search query]
- result_count: INT
- created_at: TIMESTAMP

```

### 4.5 Bảng `logs` (Attack tracking)

```

logs (id, ip_address, user_agent, request_uri, method, status_code, response_time, created_at)

- id: INT PRIMARY KEY AUTO_INCREMENT
- ip_address: VARCHAR(45)
- user_agent: TEXT
- request_uri: TEXT
- method: VARCHAR(10)
- status_code: INT
- response_time: FLOAT
- created_at: TIMESTAMP

```

### 4.6 Bảng `flags`

```

flags (id, flag_name, flag_value, location, difficulty, hint)

- id: INT PRIMARY KEY AUTO_INCREMENT
- flag_name: VARCHAR(255) [ctf_flag_1, ctf_flag_2, ...]
- flag_value: VARCHAR(255) [Actual flag string]
- location: VARCHAR(255) [product_table, user_password, admin_notes, ...]
- difficulty: ENUM('easy', 'medium', 'hard')
- hint: TEXT

```

---

## 5. ROUTE STRUCTURE

### 5.1 Public Routes

```

GET / → HomeController@index
GET /products → ProductController@index
GET /products/{id} → ProductController@show
GET /search → SearchController@index
POST /search → SearchController@search [VULNERABLE]
GET /login → AuthController@showLogin
POST /login → AuthController@login [VULNERABLE]
GET /register → AuthController@showRegister
POST /register → AuthController@register

```

### 5.2 Protected Routes (Authenticated)

```

GET /dashboard → HomeController@dashboard
POST /logout → AuthController@logout

```

### 5.3 Admin Routes (Admin Only)

```

GET /admin → AdminController@dashboard
GET /admin/logs → AdminController@viewLogs
GET /admin/flags → AdminController@viewFlags
GET /admin/users → AdminController@listUsers

```

---

## 6. CONTROLLER STRUCTURE & VULNERABLE POINTS

### 6.1 AuthController (Vulnerable SQL Injection - Login)

**Vị trí lỗi**: `AuthController@login()`

Vấn đề:

- Sử dụng `DB::raw()` hoặc raw SQL query thay vì Eloquent ORM
- Không sanitize input từ form login
- Concatenate trực tiếp vào SQL

**Khai thác**:

```

Username: admin' OR '1'='1
Password: anything
→ Bypass authentication

```

**Error Leakage**:

- Hiển thị full SQL error khi có lỗi
- Leak thông tin database structure

### 6.2 ProductController (Vulnerable SQL Injection - Search)

**Vị trí lỗi**: `ProductController@search()` hoặc `SearchController@search()`

Vấn đề:

- Sử dụng `WHERE` clause với `LIKE` operator
- Raw SQL concatenation: `... LIKE '%{$search}%'`
- Không validate/escape user input

**Khai thác UNION**:

```

Product name: ' UNION SELECT 1,email,password,4,5 FROM users--
→ Lấy được dữ liệu user từ product search

```

**Khai thác Error-based**:

```

Product name: ' AND (SELECT COUNT(\*) FROM users)--
→ Leak thông tin qua error messages

```

### 6.3 SearchController (Tracking & Vulnerable)

**Vị trí lỗi**: Lưu trữ raw query vào database

Vấn đề:

- Lưu raw user input vào bảng `searches`
- Không escape khi display
- Admin log page hiển thị raw query

**Khai thác**:

- Chèn payload vào search
- Xem lại payload ở admin logs
- Second-order SQL Injection nếu admin xử lý logs

### 6.4 AdminController (Log Viewer & Flag Display)

**Chức năng**:

- View all searches
- View all user activities
- View flags (có protection nhưng yếu)

**Lỗ hổng**:

- `/admin/logs` hiển thị raw search queries (có thể XSS)
- `/admin/flags` hiển thị các flags đã tìm thấy
- Log không được filter/sanitize

---

## 7. MIDDLEWARE STRUCTURE

### 7.1 Authenticate Middleware

```

Purpose: Kiểm tra user đã login chưa
Applied to: Protected & Admin routes
Vulnerable point: Có thể bypass nếu khai thác cookie/session

```

### 7.2 LogRequests Middleware

```

Purpose: Log mọi incoming request
Applied to: Tất cả routes
Details logged:

- IP address
- User-Agent
- Full URI (including query parameters)
- HTTP Method
- Response status code
- Response time
  → Useful cho learning: Học sinh có thể thấy logs của attacks

```

### 7.3 ErrorHandler Middleware

```

Purpose: Custom error handling
Vulnerable point:

- Show full SQL errors to user
- Display stack traces
- Leak database structure info
  → Intentional! Để học sinh khai thác error-based SQLi

```

### 7.4 CSRF Protection

```

Purpose: Protect against CSRF
Status: DISABLED intentionally
Reason: Để đơn giản hóa cho CTF, học sinh focus vào SQLi
Alternative: Có thể re-enable cho secure version

```

---

## 8. FLAG PLACEMENT STRATEGY

### Flag 1: Login Bypass

```

Location: users table
Flag: ctf{sql_injection_login_bypass}
Difficulty: Easy
How to find:

- Use: admin' OR '1'='1'--
- Login thành admin user
- Flag được hiển thị ở welcome message

```

### Flag 2: User Data Extraction

```

Location: users table (password field)
Flag: ctf{union_select_user_data}
Difficulty: Medium
How to find:

- Product search: ' UNION SELECT 1,username,password,4,5 FROM users--
- Lấy được hashed passwords
- Crack one password → reveal flag
- Hoặc: Password field có hint về flag

```

### Flag 3: Admin Credentials

```

Location: users table (admin user)
Flag: Được store ở field `admin_notes` (thêm 1 field mới)
Difficulty: Medium
How to find:

- Extract admin email: ...UNION SELECT...
- Login as admin
- Access `/admin/flags` page

```

### Flag 4: Database Structure Info

```

Location: Via error messages / information_schema
Flag: ctf{database_structure_enumeration}
Difficulty: Medium
How to find:

- Trigger SQL errors để leak table names
- Enumerate columns
- Access information_schema

```

### Flag 5: Search Log Injection

```

Location: searches table via Admin logs
Flag: ctf{second_order_injection}
Difficulty: Hard
How to find:

- Inject payload vào search
- Payload được lưu vào searches table
- Khi admin view logs, payload được trigger
- Leak flag từ log display

```

---

## 9. LOGGING & MONITORING SYSTEM

### 9.1 Request Logging (LogRequests Middleware)

```

File: storage/logs/laravel.log

Format:
[timestamp] IP: {ip} | User: {user_id} | Method: {method} {uri}
| Status: {status} | Time: {ms}ms
[Request Parameters]: {all_params}
[Query Strings]: {all_query_strings}

```

**Tại sao?**

- Học sinh có thể xem logs để hiểu cách attacks được xử lý
- Để debugging
- Tạo /admin/logs page hiển thị các searches của users

### 9.2 Database Query Logging

```

Laravel: Enable query logging trong .env
→ Log tất cả queries để debug

```

### 9.3 Error Logging (Intentionally Verbose)

```

File: storage/logs/errors.log

Format:
[timestamp] ERROR: {error_message}
[SQL]: {full_sql_query}
[Stack Trace]: {full_trace}
[Database]: {database_name}
[Table]: {table_names}

```

**Tại sao?**

- Intentionally leak information
- Học sinh khai thác error-based SQLi
- Leak database structure
- Secure version sẽ hide những thông tin này

---

## 10. REQUEST FLOW (Chi Tiết)

### 10.1 Flow: Login Request

```

1. User submit login form
   Method: POST /login
   Data: email=admin@test.com&password=anypass

2. Request → middleware (LogRequests, CSRF bypass)

3. AuthController@login() handler
    - Get input: $email = $request->input('email')
    - $password = $request->input('password')

4. AuthService@authenticate()
    - Lỗ hổng: Build raw SQL
      $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'"
    - Execute: DB::select(DB::raw($query))

5. Nếu có result → Login thành công
    - Set session/cookie
    - Redirect to /dashboard
    - Display: "Welcome, admin! Flag: ctf{sql_injection_login_bypass}"

6. Nếu không có result → Login fail
    - Show error: "Invalid credentials"
    - Hoặc: Show SQL error (leak)

```

### 10.2 Flow: Product Search Request

```

1. User submit search form
   Method: POST /search
   Data: q=laptop' UNION SELECT...

2. Middleware → LogRequests log request

3. SearchController@search() handler
    - Get input: $query = $request->input('q')
    - Validate: Không validate!

4. ProductService@search($query)
    - Lỗ hổng: Build raw SQL
      $sql = "SELECT * FROM products WHERE name LIKE '%{$query}%'"
    - Execute: DB::select(DB::raw($sql))

5. Return results
    - Nếu UNION query → Return mixed data
    - Display product results (+ user data từ UNION)

6. LogService@logSearch()
    - Lưu query vào searches table
    - INSERT: query, user_id, result_count

7. Admin access /admin/logs
    - View all searches (unescaped)
    - Có thể khai thác via XSS hoặc second-order SQLi

```

### 10.3 Flow: Admin Log Viewing

```

1. Admin access: GET /admin/logs

2. Middleware: Authenticate (kiểm tra role=admin)

3. AdminController@viewLogs()
    - Query: SELECT \* FROM searches ORDER BY created_at DESC
    - Pass to view: $searches

4. Blade template render
    - Loop through $searches
    - Display: {{ $search->query }}
    - Lỗ hổng: Không escape! Can XSS or Second-order SQLi

5. Học sinh khai thác:
    - Inject payload vào search
    - Payload saved to DB
    - Khi admin view → Trigger lại

```

---

## 11. TẠI SAO KIẾN TRÚC NÀY PHÙ HỢP CHO WEB SECURITY CTF?

### 11.1 Realistic Design

✅ **Bề ngoài chuyên nghiệp**

- Cấu trúc Laravel chuẩn (không hack code)
- Layout web thương mại điện tử thực tế
- Database schema normal
- Features hoàn chỉnh (Auth, Product, Search)

✅ **Không quá obvious**

- Lỗ hổng không phải ngoài cùng
- Cần suy luận và testing để tìm
- Không có comment "VULNERABLE HERE"

### 11.2 Comprehensive SQL Injection Coverage

✅ **3 loại SQLi khác nhau**

1. **Login SQLi**: `OR '1'='1'` - Basic, easy to learn
2. **UNION SQLi**: Cross-table data extraction - Intermediate
3. **Error-based SQLi**: Info leakage - Advanced

✅ **Escalation Path**

- Từ dễ → khó
- Mỗi flag yêu cầu kỹ năng mới

### 11.3 Learning Opportunities

✅ **Multiple angles để học**

- **Attack side**: Tìm lỗ hổng, khai thác, lấy flags
- **Logging/Forensics**: Xem logs, hiểu attack flow
- **Defense side** (Secure version): Biết cách vá lỗi

✅ **Real-world simulation**

- Request logging
- Query tracking
- Error handling
- Role-based access

### 11.4 Clear Separation: Vulnerable vs Secure

✅ **2 versions dễ maintain**

- Vulnerable version: Raw SQL, no escaping
- Secure version: Eloquent ORM, parameterized queries, input validation
- Cùng business logic, khác implement

✅ **Easy to compare**

- Học sinh có thể diff vulnerable & secure code
- Hiểu rõ fix cách nào

### 11.5 Flexible Learning Path

✅ **Instructor control**

- Có thể enable/disable error messages
- Có thể hide/show admin logs
- Có thể restrict database access
- Phù hợp với level học sinh khác nhau

---

## 12. SEED DATA STRATEGY

### 12.1 Users Seeder

```

Tạo 5 users:

1. Email: admin@test.com
   Password: admin123 (hashed)
   Role: admin
   admin_notes: "ctf{found_admin_credentials}"

2. Email: user1@test.com
   Password: user123
   Role: user

3. Email: user2@test.com
   Password: user456
   Role: user

4. Email: hacker@test.com
   Password: hacked
   Role: user
   password_hint: "ctf{extracted_user_password}"

5. Email: test@test.com
   Password: test
   Role: user

Purpose:

- Multiple accounts để test
- Passwords có hint về flags
- Admin account cho unauthorized access challenge

```

### 12.2 Products Seeder

```

Tạo 15+ products:

- Laptops (5)
- Phones (4)
- Tablets (3)
- Accessories (3)

Schema:

- name: Product name
- description: Long text (có hint về flags)
- price: Decimal
- category_id: Link to categories
- stock: Number

Example products:

1. "Gaming Laptop 15.6"
   Description: "ctf{product_data_injection_point}"
   Price: 1299.99

2. "Smartphone X"
   Description: "Some description"
   ...

```

### 12.3 Categories Seeder

```

1. Laptops (slug: laptops)
2. Phones (slug: phones)
3. Tablets (slug: tablets)
4. Accessories (slug: accessories)

```

### 12.4 Flags Seeder

```

INSERT flags:

1. ctf{sql_injection_login_bypass}
   Location: users table / login flow
   Difficulty: easy
   Hint: "Try admin' OR..."

2. ctf{union_select_user_data}
   Location: product search / UNION
   Difficulty: medium
   Hint: "Products and users share something..."

3. ctf{database_structure_enumeration}
   Location: information_schema
   Difficulty: medium
   Hint: "Errors reveal secrets"

4. ctf{extracted_admin_password}
   Location: admin user password field
   Difficulty: hard
   Hint: "Login as admin to access logs"

5. ctf{second_order_injection}
   Location: searches table / admin logs
   Difficulty: hard
   Hint: "What you search is logged..."

```

### 12.5 Searches Seeder (Pre-populate)

```

Tạo vài searches để admin logs không empty:

1. user_id: 1, query: "laptop", result_count: 5
2. user_id: 2, query: "phone", result_count: 4
   ...

Purpose:

- Logs page không trống
- Học sinh thấy format của logs
- Để test viewing functionality

```

---

## 13. CONFIGURATION RECOMMENDATIONS

### 13.1 .env (Vulnerable Version)

```

APP_ENV=local
APP_DEBUG=true ← Show detailed errors

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=atan_ctf
DB_USERNAME=root
DB_PASSWORD=

LOG_CHANNEL=single
LOG_LEVEL=debug ← Log everything

```

### 13.2 .env (Secure Version)

```

APP_ENV=production
APP_DEBUG=false ← Hide errors

[Same database config]

LOG_CHANNEL=single
LOG_LEVEL=error ← Log errors only

```

### 13.3 Config/Database.php

```

Vulnerable version:

- Log all queries
- Show errors
- No connection pooling restrictions

Secure version:

- Disable query logging
- Hide errors
- Proper error handling

```

---

## 14. SUMMARY: ĐIỂM QUAN TRỌNG

| Aspect                     | Vulnerable               | Rationale                     |
| -------------------------- | ------------------------ | ----------------------------- |
| **SQL Building**           | Raw concatenation        | Students learn what NOT to do |
| **Input Validation**       | None                     | SQLi possible                 |
| **Error Handling**         | Show full errors         | Error-based SQLi learning     |
| **Logging**                | Very verbose             | Forensics learning            |
| **CSRF Protection**        | Disabled                 | Focus on SQLi, not CSRF       |
| **Database Direct Access** | Not restricted           | Students can explore          |
| **Flag Display**           | Hidden in various places | Escalation challenge          |
| **Architecture**           | Standard Laravel         | Realistic, professional look  |

---

## 15. MIGRATION PATH: VULNERABLE → SECURE

```

Vulnerable Version ──→ [Changes] ──→ Secure Version
├─ Raw SQL queries Parameterized queries
├─ No input validation → Input validation layer
├─ Error messages exposed Error hiding
├─ All logs visible Log filtering
└─ CSRF disabled CSRF protection

Students dapat:

1. Khai thác vulnerable version
2. Tìm hiểu từng type lỗi
3. Làm bài tập vá lỗi
4. Test với secure version
5. Verify fix có effective không

```

---

## 16. NEXT STEPS (IMPLEMENTATION PHASE)

Khi implement code, sẽ tạo:

1. ✅ Database migrations
2. ✅ Models (User, Product, Category, Search, Log, Flag)
3. ✅ Controllers (Auth, Product, Search, Admin)
4. ✅ Services (Auth, Product, Search, Log)
5. ✅ Routes
6. ✅ Views (Blade templates)
7. ✅ Middleware (Logging, Error handling)
8. ✅ Seeders (Test data)
9. ✅ Configuration files
10. ✅ Secure version variant

---

**Kiến trúc này tạo nên:**

- ✅ Realistic e-commerce website
- ✅ Multiple SQL Injection vectors
- ✅ Professional appearance
- ✅ Learning escalation path
- ✅ Easy to switch between vulnerable/secure
- ✅ Comprehensive logging for forensics
- ✅ Flag placement strategy
```
