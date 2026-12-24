"use server";

import { ApiResponse } from "@/interfaces/response.interface";
import { ListOrdersDTO } from "@/interfaces/course-answers/order.interface";
import { apiFetch } from "@/lib/apiClient";
import { API } from "@/app/api";
import { handleApiResponse } from "@/lib/handleApiResponse";

export async function fetchOrdersPagination(
  page: number,
  perPage: number
): Promise<ApiResponse<ListOrdersDTO>> {
  try {
    const response = await apiFetch(API.courseAnswers.order.getPaginated(page, perPage), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<ListOrdersDTO>(response);
  } catch (error) {
    console.error("fetchOrdersPagination Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}
