export interface CekRekeningOptions {
  baseUrl?: string;
  timeoutMs?: number;
}

export class CekRekeningClient {
  constructor(apiKey: string, options?: CekRekeningOptions);
  check(payload: Record<string, unknown>): Promise<any>;
  checkBank(bank: string, accountNumber: string): Promise<any>;
  checkEwallet(product: string, phone: string): Promise<any>;
  checkAllEwallet(phone: string): Promise<any>;
  checkGetcontact(phone: string): Promise<any>;
  checkResi(courier: string, waybill: string): Promise<any>;
  checkBill(product: string, customerId: string): Promise<any>;
  checkGame(product: string, userId: string): Promise<any>;
}
