/**
 * CekRekening.cloud Official Node.js / Browser SDK
 * Docs: https://cekrekening.cloud/docs
 */

class CekRekeningClient {
  /**
   * @param {string} apiKey
   * @param {{ baseUrl?: string, timeoutMs?: number }} [options]
   */
  constructor(apiKey, options = {}) {
    if (!apiKey || typeof apiKey !== 'string') {
      throw new Error('CekRekeningClient requires a valid X-API-KEY.');
    }
    this.apiKey = apiKey.trim();
    this.baseUrl = (options.baseUrl || 'https://cekrekening.cloud/api').replace(/\/+$/, '');
    this.timeoutMs = options.timeoutMs || 30000;
  }

  /**
   * @param {Record<string, any>} payload
   */
  async check(payload) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), this.timeoutMs);
    try {
      const res = await fetch(`${this.baseUrl}/check.php`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-API-KEY': this.apiKey,
        },
        body: JSON.stringify(payload),
        signal: controller.signal,
      });
      const data = await res.json();
      if (!res.ok) {
        const err = new Error(data?.message || `HTTP ${res.status}`);
        err.status = res.status;
        err.response = data;
        throw err;
      }
      return data;
    } finally {
      clearTimeout(timer);
    }
  }

  checkBank(bank, accountNumber) {
    return this.check({ type: 'bank', bank, account_number: accountNumber });
  }

  checkEwallet(product, phone) {
    return this.check({ type: 'ewallet', product, phone });
  }

  checkAllEwallet(phone) {
    return this.check({ type: 'all_ewallet', phone });
  }

  checkGetcontact(phone) {
    return this.check({ type: 'getcontact', phone });
  }

  checkResi(courier, waybill) {
    return this.check({ type: 'resi', courier, waybill });
  }

  checkBill(product, customerId) {
    return this.check({ type: 'bill', product, phone: customerId });
  }

  checkGame(product, userId) {
    return this.check({ type: 'game', product, phone: userId });
  }
}

module.exports = { CekRekeningClient };
