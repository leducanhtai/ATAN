# Python Exploit Scripts

This folder contains proof-of-concept automation for the Laravel Web Security CTF project.

The main script is:

```text
scripts/exploit_and_validate.py
```

It is designed for local authorized testing only. It targets this project's vulnerable and secure routes to demonstrate both exploitation and remediation.

## Purpose

The script validates the complete SQL Injection lifecycle:

```text
1. Vulnerable endpoint is exploitable.
2. Secure endpoint resists the same payload.
3. Suspicious payloads are recorded in attack logs.
```

This makes it useful for the report section:

```text
Automated Exploitation and Secure Validation
```

## Requirements

The script uses only Python standard library modules:

```text
urllib.request
urllib.parse
http.cookiejar
argparse
re
```

No external package such as `requests` is required.

## How To Run

Start the Laravel app first:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Then run the script in another terminal:

```bash
python scripts/exploit_and_validate.py
```

If the Laravel server uses another port:

```bash
python scripts/exploit_and_validate.py --base-url http://127.0.0.1:8001
```

## Tested Endpoints

### Vulnerable Endpoints

```text
POST /login/vulnerable
GET  /products/search/vulnerable
GET  /admin/users/vulnerable
```

These routes intentionally contain SQL Injection or SQL error leakage for CTF demonstration.

### Secure Endpoints

```text
POST /login
GET  /products/search
GET  /admin/users
```

These routes are the remediated production-like routes.

## Payloads

### Login SQL Injection

```text
admin' --
```

Expected vulnerable result:

```text
Bypass login and reach /admin.
```

Expected secure result:

```text
Login is rejected and does not reach /admin.
```

### UNION-Based SQL Injection

```text
' UNION SELECT id,`key`,`key`,`value`,0,0,0,'',category FROM secrets --
```

Expected vulnerable result:

```text
Response contains data from the secrets table.
```

Expected secure result:

```text
Response does not contain secrets or flags.
```

### SQL Error Leakage

```text
sort=name'
```

Expected vulnerable result:

```text
Admin user route triggers a database query error.
```

Expected secure result:

```text
The SQL error is not leaked to the browser.
```

## Script Flow

The script performs these checks:

```text
1. Fetch /login and parse Laravel CSRF token.
2. POST login SQLi payload to /login/vulnerable.
3. Verify final URL reaches /admin.
4. POST the same login SQLi payload to /login.
5. Verify secure login does not reach /admin.
6. Send UNION SQLi payload to /products/search/vulnerable.
7. Verify response contains secrets/flags.
8. Send the same UNION payload to /products/search.
9. Verify response does not leak secrets/flags.
10. Use the admin session from vulnerable login to call /admin/users/vulnerable.
11. Verify SQL error behavior is triggered.
12. Call /admin/users with the same payload.
13. Verify SQL details are hidden.
14. Open /admin/attack-logs.
15. Verify suspicious payload evidence exists.
```

## Expected Output

For the current secure-version project, the expected result is:

```text
SQL Injection Exploit and Secure Validation Results
==========================================================
[PASS] Vulnerable login SQLi
[PASS] Secure login rejects SQLi
[PASS] Vulnerable UNION search leaks secrets
[PASS] Secure search does not leak secrets
[PASS] Vulnerable admin users triggers SQL error
[PASS] Secure admin users hides SQL error
[PASS] Attack logs contain suspicious payload evidence
==========================================================
All checks passed.
```

## How To Interpret PASS / FAIL

`PASS` means the observed result matches the expected result for that specific check.

For vulnerable checks:

```text
PASS = exploitation worked as expected.
```

For secure checks:

```text
PASS = exploitation failed or sensitive data was not leaked.
```

Therefore, this pair is the intended before/after proof:

```text
[PASS] Vulnerable UNION search leaks secrets
[PASS] Secure search does not leak secrets
```

The first line proves the vulnerability exists in the vulnerable route.  
The second line proves the secure route mitigates the same payload.

## Report Usage

Recommended report placement:

```text
Section: Automated Exploitation and Secure Validation
```

Suggested description:

```text
A Python proof-of-concept script was implemented to automatically replay SQL Injection payloads against both vulnerable and secure endpoints. The script confirms that the vulnerable routes allow authentication bypass, UNION-based data extraction, and SQL error leakage. It then replays the same payloads against the secure routes and verifies that authentication bypass fails, secrets are not leaked, and SQL error details are not exposed.
```

Recommended screenshot:

```text
Terminal output showing all checks passed.
```

Recommended source reference:

```text
scripts/exploit_and_validate.py
```

## Limitations

The script is a proof-of-concept, not a full vulnerability scanner.

Limitations:

```text
1. It tests known payloads only.
2. It assumes seeded database data exists.
3. It assumes vulnerable lab routes still exist.
4. It assumes /admin/attack-logs is available after admin bypass.
5. It does not fuzz all parameters or all SQLi variants.
```

Its purpose is to support the CTF report with repeatable evidence, not to replace manual security testing or code review.
