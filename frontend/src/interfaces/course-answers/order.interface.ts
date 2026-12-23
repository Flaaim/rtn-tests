export interface OrderDTO {
  orderId: string;
  status: string;
  paidAt?: string | null;
}
