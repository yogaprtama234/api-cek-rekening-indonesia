# cekrekening-cloud

SDK resmi JavaScript / TypeScript untuk **[CekRekening.cloud](https://cekrekening.cloud/)** — Platform validasi rekening bank, e-wallet, GetContact, dan pelacakan resi Indonesia secara real-time.

- **Website Utama:** https://cekrekening.cloud/
- **Dokumentasi REST API:** https://cekrekening.cloud/docs
- **Cek Rekening Bank (126+ Bank):** https://cekrekening.cloud/cek-rekening-bank
- **Cek E-Wallet (13 Layanan):** https://cekrekening.cloud/cek-ewallet
- **Cek GetContact Online:** https://cekrekening.cloud/cek-getcontact
- **Cek Resi 37 Kurir:** https://cekrekening.cloud/cek-resi

## Instalasi

```bash
npm install cekrekening-cloud
```

## Contoh Penggunaan

```javascript
const { CekRekeningClient } = require('cekrekening-cloud');

const client = new CekRekeningClient('API_KEY_ANDA');

// 1. Cek Rekening Bank (BCA, BRI, Mandiri, BNI, BSI, dll.)
const bank = await client.checkBank('bca', '1234567890');

// 2. Cek E-Wallet (DANA, OVO, GoPay, ShopeePay, LinkAja, dll.)
const dana = await client.checkEwallet('dana', '081234567890');

// 3. Cek Semua 13 E-Wallet sekaligus
const allEw = await client.checkAllEwallet('081234567890');

// 4. Cek GetContact (Nama, Tag, E-Wallet, Analisa)
const gc = await client.checkGetcontact('081234567890');

// 5. Lacak Resi (JNE, J&T, SiCepat, SPX, dll.)
const resi = await client.checkResi('jne', 'JNE1234567890');
```

## Dokumentasi Lengkap

Daftar kode bank, kode e-wallet, format response, dan rate limit tersedia di [Dokumentasi REST API CekRekening.cloud](https://cekrekening.cloud/docs).
