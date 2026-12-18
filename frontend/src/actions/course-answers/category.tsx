"use server";

import { ApiResponse } from "@/interfaces/response.interface";
import {
  AddCategoryPayload,
  CategoryDTO,
  CategoryFull,
  CategorySelectOption,
  ChangeDescriptionPayload,
  MoveCategoryPayload,
  RenameCategoryPayload,
} from "@/interfaces/course-answers/category.interface";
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

export async function fetchPublicCategoryTreeAction(): Promise<ApiResponse<CategoryDTO[]>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.getAll(), {
      method: "GET",
      next: { revalidate: 3600 },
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

export async function addCategoryAction(payload: AddCategoryPayload): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.add(), {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        name: payload.name,
        description: payload.description,
        parentId: payload.parentId,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("fetchCategoryTreeAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchCategoryAction(id: string): Promise<ApiResponse<CategoryFull>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.get(id), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<CategoryFull>(response);
  } catch (error) {
    console.error("fetchCategoryAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function renameCategoryAction(
  payload: RenameCategoryPayload
): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.rename(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        name: payload.name,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("renameCategoryAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function changeDescriptionCategoryAction(
  payload: ChangeDescriptionPayload
): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.changeDescription(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        description: payload.description,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("changeDescriptionCategoryAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function moveCategoryAction(payload: MoveCategoryPayload): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.category.move(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        parentId: payload.parentId,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("changeDescriptionCategoryAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}
