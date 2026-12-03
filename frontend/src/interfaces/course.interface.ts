export interface AddCoursePayload {
  name: string;
  cipher: string;
  draft: string;
}

export interface RenameCoursePayload {
  id: string;
  name: string;
  cipher: string;
}
export interface UpdateQuestionCoursePayload {
  id: string;
  rawJson: string;
}
export interface PaginatedCourses {
  items: CourseItem[];
  totalCount: number;
  totalPages: number;
}

export interface CourseItem {
  courseId: string;
  status: string;
  name: string;
  cipher: string;
  createdAt: string;
  product?: ProductShortDTO | null;
}

interface ProductShortDTO {
  productId: string;
  amount: string;
  addedAt: string;
}

export interface CourseFull {
  courseId: string;
  status: string;
  name: string;
  cipher: string;
  isProtected: boolean;
  createdAt: string;
  questions: Question[];
  product: ProductDTO | null;
}

export interface ProductDTO {
  amount: string;
  currency: string;
  filePath: string;
  addedAt: string;
}

export interface Question {
  id: string;
  text: string;
  questionImg: string;
  answers: Answer[];
  form: string;
}

export interface Answer {
  id: string;
  text: string;
  isCorrect: boolean;
  answerImg: string;
}

export interface CourseSelectOption {
  id: string;
  name: string;
  cipher: string;
}

export interface CourseRenderPayload {
  id: string;
  amount: string;
}
