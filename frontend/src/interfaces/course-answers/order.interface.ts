export interface ListOrdersDTO {
  items: OrderDTO[];
  totalCount: number;
  totalPages: number;
}

export interface OrderDTO {
  id: string;
  email: string;
  status: string;
  createdAt: string;
  userId?: string | null;
}
