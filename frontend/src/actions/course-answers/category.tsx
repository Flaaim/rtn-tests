"use server";

import { ApiResponse } from "@/interfaces/response.interface";
import { CategoryDTO, CategorySelectOption } from "@/interfaces/course-answers/category.interface";
import { apiFetch } from "@/lib/apiClient";
import { API } from "@/app/api";
import { handleApiResponse } from "@/lib/handleApiResponse";

export async function fetchCategoryToSelectOption(): Promise<ApiResponse<CategorySelectOption[]>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.lookup(), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });

    return handleApiResponse<CategorySelectOption[]>(response);
  } catch (error) {
    console.error("fetchCoursesToSelectAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchCategoryTreeAction(): Promise<ApiResponse<CategoryDTO[]>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.getAll(), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<CategoryDTO[]>(response);
  } catch (error) {
    console.error("fetchCategoryTreeAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}
