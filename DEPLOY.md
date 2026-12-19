# Deploying SBCA Clinic Management System (Render + Cloud MySQL)

This project is pre-configured to run in Docker (`PHP 8.2 + Apache`) on **Render** with a free cloud MySQL database (**TiDB Cloud Serverless** or **Aiven for MySQL**).

---

## 1. Push your updated code to GitHub

From `C:\Users\akuji\SBCA_ClinicManagementSystem`:

```powershell
git status
git add .
git commit -m "Prepare app for Render Docker deployment with env-based DB config"
git push origin main
```

---

## 2. Create a free cloud MySQL database

### Option A: TiDB Cloud Serverless (Recommended — no credit card required)
1. Sign up at [tidbcloud.com](https://tidbcloud.com/) and create a **Serverless** cluster.
2. Open the cluster and click **Connect** -> select **PHP** or **General**.
3. Copy the connection values:
   - `DB_HOST` (e.g. `gateway01.<region>.prod.aws.tidbcloud.com`)
   - `DB_PORT` (`4000`)
   - `DB_NAME` (create a database like `sbca_cms` or use `test`)
   - `DB_USER` (your TiDB username prefix)
   - `DB_PASS` (generated password)
4. Keep `DB_SSL=true`. (Optional: leave `DB_SSL_CA` blank to use the container's system CA bundle, or paste the TiDB CA cert.)

### Option B: Aiven for MySQL
1. Sign up at [aiven.io](https://aiven.io/) and create a free **MySQL** service.
2. Copy `Host`, `Port`, `Database name`, `User`, and `Password` (or copy the `Service URI` into `DATABASE_URL`).
3. Keep `DB_SSL=true`.

> **Manual schema import (optional):** With `AUTO_INIT_DB=true`, tables and the initial admin account are created automatically when Render starts the container. If you prefer to import manually, run `database/schema.sql` against your database.

---

## 3. Deploy on Render

### Option A: Blueprint (`render.yaml`) — Fastest
1. Go to [dashboard.render.com](https://dashboard.render.com/).
2. Click **New +** -> **Blueprint**.
3. Connect your GitHub repo (`chaeyy6/SBCA_ClinicManagementSystem`).
4. Fill in the prompted environment variables:
   - `DB_HOST`, `DB_PORT` (`4000` for TiDB or your Aiven port), `DB_NAME`, `DB_USER`, `DB_PASS`
   - `ADMIN_PASSWORD` (choose a strong password for the initial `admin` account)
5. Click **Apply** and wait for the Docker build to finish.

### Option B: Manual Web Service
1. Click **New +** -> **Web Service** -> select your GitHub repo.
2. Set **Language / Runtime** to **Docker** and **Instance Type** to **Free**.
3. Set **Health Check Path** to `/health.php`.
4. Add environment variables:
   - `DB_HOST`
   - `DB_PORT`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
   - `DB_SSL=true`
   - `AUTO_INIT_DB=true`
   - `ADMIN_USERNAME=admin`
   - `ADMIN_PASSWORD=<your-strong-password>`
5. Click **Create Web Service**.

---

## 4. Verify & Log In

1. Check `https://<your-render-url>/health.php` -> should return `{"status":"ok"}`.
2. Check `https://<your-render-url>/health.php?db=1` -> should return `{"status":"ok","db":"connected"}`.
3. Open `https://<your-render-url>/` -> redirects to the login page.
4. Sign in with:
   - **Username:** value of `ADMIN_USERNAME` (default: `admin`)
   - **Password:** value of `ADMIN_PASSWORD` (or `ClinicAdmin123!` if imported manually via `database/schema.sql` — **change it right away**).

> **Note on Render Free Tier:** Free services spin down after 15 minutes of inactivity and take ~30–60 seconds to wake up on the next request.
