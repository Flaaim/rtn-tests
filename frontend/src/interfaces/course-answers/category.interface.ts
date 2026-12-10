export interface CategorySelectOption {
  categoryId: string;
  name: string;
}

export interface CategoryDTO {
  id: string;
  name: string;
  slug: string;
  description: string;
  parentId: string | null;
  children?: CategoryDTO[];
}
