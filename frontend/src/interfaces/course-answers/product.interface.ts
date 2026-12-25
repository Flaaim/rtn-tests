export interface ListProductsDTO {
  items: ProductDTO[];
  totalCount: number;
  totalPages: number;
  categories: CategorySelectOption[];
}

interface CategorySelectOption {
  name: string;
  categoryId: string;
}

export interface ProductDTO {
  productId: string;
  name: string;
  cipher: string;
  amount?: string | null;
  addedAt: string;
  status: string;
  categoryName: string;
}

export interface ProductFull {
  productId: string;
  name: string;
  cipher: string;
  courseId: string;
  amount: string;
  status: string;
  addedAt: string;
  filePath: string;
  category: { name: string; id: string } | null;
}

export interface ChangeAmountPayload {
  id: string;
  amount: string;
}

export interface ChangeCategoryProductPayload {
  id: string;
  categoryId: string;
}

export interface SendProductPayload {
  id: string;
  email: string;
}

export interface ProductItemPublic {
  productId: string;
  name: string;
  slug: string;
  amount: string;
  cipher: string;
  status: string;
  addedAt: string;
}

export interface ProductPublicDTO {
  productId: string;
  name: string;
  slug: string;
  amount: string;
  cipher: string;
  status: string;
  addedAt: string;
}

export interface RenameProductPayload {
  id: string;
  name: string;
  cipher: string;
}
