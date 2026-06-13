# NeonVault — CTF Challenge

A self-contained, HTB-style web challenge in a single Docker image.
Difficulty: **Easy/Medium**. Theme: a corporate "secure file vault".

Intended kill chain:

```
recon (robots.txt + HTML comment)
   → source leak (login.php.bak)
   → SQL injection auth bypass  (foothold as admin)
   → LFI via php://filter        (leak config.php token + admin.php source)
   → OS command injection        (authenticated diagnostics panel)
   → printenv FLAG
```

## Build & run

```bash
# from this directory
docker build -t neonvault-ctf .
docker run -d --rm -p 8080:80 -e FLAG='HTB{your_custom_flag}' neonvault-ctf

# or with compose (FLAG comes from your host env)
FLAG='HTB{your_custom_flag}' docker compose up --build -d
```

Then browse to <http://localhost:8080>.

The flag is supplied **only** via the `FLAG` environment variable. **No default
is baked into the image** — the container refuses to start unless you pass
`-e FLAG=...`. The flag is never written to any file; it must be recovered by
executing code in the running container.

## Files

| Path | Role |
|------|------|
| `src/index.php`        | Landing page; HTML comment hints at the backup file |
| `src/robots.txt`       | Leaks `/login.php.bak`, `/dashboard.php`, `/admin.php` |
| `src/login.php`        | Auth — **SQL injection** sink |
| `src/login.php.bak`    | Leaked source backup (served as text) |
| `src/dashboard.php`    | Authenticated; **LFI** sink (`?page=`) |
| `src/admin.php`        | Admin diagnostics; **command injection** sink |
| `src/config.php`       | Holds `ADMIN_TOKEN` (recovered via LFI) |
| `init_db.php`          | Seeds the SQLite users table (outside webroot) |
| `entrypoint.sh`        | Seeds DB, exports `FLAG`, starts Apache |
| `WRITEUP.md`           | Full step-by-step solution |

See [`WRITEUP.md`](WRITEUP.md) for the complete walkthrough.
