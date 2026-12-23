export interface CreatePaymentPayload {
  items: string[];
  email: string;
}

export interface CreatePaymentResponse {
  paymentId: string;
  confirmationUrl: string;
}

export interface PaymentResult {
  paymentId: string;
  status: string;
  email: string;
  amount: string;
  currency: string;
  createdAt: string;
}
