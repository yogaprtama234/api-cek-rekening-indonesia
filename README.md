# Cek Rekening & E-Wallet API Indonesia (SDK & Contoh Integrasi)

Kumpulan contoh integrasi resmi **REST API Cek Rekening Bank & E-Wallet Indonesia** menggunakan layanan **[CekRekening.cloud](https://cekrekening.cloud/)**.

- **Website Utama:** https://cekrekening.cloud/
- **Dokumentasi REST API:** https://cekrekening.cloud/docs
- **Panduan Cek Rekening & E-Wallet:** https://cekrekening.cloud/panduan-cek-rekening

## Fitur Utama
- **API Cek Rekening Bank (126+ Bank BI-Fast):** BCA, BRI, Mandiri, BNI, BSI, SeaBank, Bank Jago, CIMB Niaga, Permata, dll.
- **API Cek E-Wallet:** DANA, OVO, GoPay, ShopeePay, LinkAja, i.Saku, Grab, Maxim, serta fitur Cek Semua E-Wallet.
- **API Cek ID Game & Tagihan PPOB:** Mobile Legends, Free Fire, PUBG, PLN, BPJS, PDAM, Indihome, Cicilan.

## Contoh Cepat (cURL)

### 1. Cek Rekening Bank
```bash
curl -X POST "https://cekrekening.cloud/api/check.php" \
  -H "Content-Type: application/json" \
  -H "X-API-KEY: API_KEY_ANDA" \
  -d '{"type":"bank","bank":"CENAIDJA","account_number":"1234567890"}'
```

### 2. Cek Akun E-Wallet (DANA / OVO / GoPay / ShopeePay)
```bash
curl -X POST "https://cekrekening.cloud/api/check.php" \
  -H "Content-Type: application/json" \
  -H "X-API-KEY: API_KEY_ANDA" \
  -d '{"type":"ewallet","product":"dana","phone":"081234567890"}'
```

### 3. Contoh Node.js (`fetch`)
```javascript
const res = await fetch('https://cekrekening.cloud/api/check.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-API-KEY': 'API_KEY_ANDA'
  },
  body: JSON.stringify({
    type: 'bank',
    bank: 'CENAIDJA',
    account_number: '1234567890'
  })
});
const data = await res.json();
console.log(data);
```

### 4. Contoh PHP (`cURL`)
```php
<?php
$ch = curl_init('https://cekrekening.cloud/api/check.php');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-API-KEY: API_KEY_ANDA'
    ],
    CURLOPT_POSTFIELDS => json_encode([
        'type' => 'ewallet',
        'product' => 'ovo',
        'phone' => '081234567890'
    ])
]);
$response = json_decode(curl_exec($ch), true);
curl_close($ch);
print_r($response);
```

Daftar lengkap kode bank & dokumentasi ada di [Dokumentasi REST API CekRekening.cloud](https://cekrekening.cloud/docs).

