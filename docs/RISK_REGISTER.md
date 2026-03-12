# Risk Register

| ID | Risk | Impact | Likelihood | Mitigation | Verification |
|---|---|---:|---:|---|---|
| R1 | AlAdhan API outage | High | Medium | DB cache + local fallback | force invalid city => local_fallback |
| R2 | Wrong timezone/lat/lng | Medium | High | Admin validation + helper text | settings save + generate |
| R3 | Shared hosting limits | High | Medium | no workers; minimal queries | staging load test |
| R4 | XSS/CSRF | High | Medium | escape output + nonce | security checklist |
| R5 | Secrets leakage | High | Low | scan_secrets + GitHub Secrets | scans pass |
