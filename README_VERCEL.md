# Deploy ke Vercel (website publik)
1. Push folder ini ke GitHub (tanpa .env, tanpa vendor).
2. Buat MySQL gratis (TiDB Cloud / Aiven), lalu: import skema+data (`php artisan migrate --seed` dari laptop dengan .env diarahkan ke DB cloud).
3. Buat akun Cloudinary > Settings > Upload > buat *unsigned* upload preset.
4. Vercel > Add New Project > pilih repo > Framework: Other. Isi Environment Variables dari `.env.vercel.example` (APP_KEY: `php artisan key:generate --show`).
5. Deploy. Ganti password admin default setelah seed.
