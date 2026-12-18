"use server";

import { ApiResponse } from "@/interfaces/response.interface";
import {
  AddTestPayload,
  ChangeCategoryTestPayload,
  ChangeCipherTestPayload,
  CompetencyMatrix,
  PaginatedTests,
  PopularTestsDTO,
  RenameTestPayload,
  TestFull,
  TestItemPublic,
  TestPublicDTO,
  UpdateSettingsTestPayload,
  UpdateTestPayload,
} from "@/interfaces/test.interface";
import { apiFetch } from "@/lib/apiClient";
import { API } from "@/app/api";
import { handleApiResponse } from "@/lib/handleApiResponse";

export async function fetchTestsPaginatedAction(
  page: number,
  perPage: number,
  search?: string,
  categoryId?: string,
  status?: string
): Promise<ApiResponse<PaginatedTests>> {
  try {
    const response = await apiFetch(
      API.test.getPaginated(page, perPage, search, categoryId, status),
      {
        method: "GET",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
      }
    );

    return handleApiResponse<PaginatedTests>(response);
  } catch (error) {
    console.error("fetchTestsPaginatedAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function addTestAction(payload: AddTestPayload): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.test.add(), {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        categoryId: payload.categoryId,
        name: payload.name,
        cipher: payload.cipher,
        description: payload.description,
        numberOfTickets: payload.numberOfTickets,
        numberQuestionsInTicket: payload.numberQuestionsInTicket,
        allowedMistakes: payload.allowedMistakes,
        courseIds: payload.courseIds,
      }),
    });

    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("addTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function updateStatusAction(
  id: string,
  nextChecked: boolean
): Promise<ApiResponse<void>> {
  try {
    const url = nextChecked ? API.test.activate(id) : API.test.deactivate(id);

    const response = await apiFetch(url, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("updateStatusAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function removeTestAction(id: string): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.test.remove(id), {
      method: "DELETE",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });

    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("removeTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchTestAction(id: string): Promise<ApiResponse<TestFull>> {
  try {
    const response = await apiFetch(API.test.get(id), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });

    return handleApiResponse<TestFull>(response);
  } catch (error) {
    console.error("fetchTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function changeCipherTestAction(
  payload: ChangeCipherTestPayload
): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.test.changeCipher(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        cipher: payload.cipher,
      }),
    });

    return handleApiResponse(response);
  } catch (error) {
    console.error("changeCipherTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function renameTestAction(payload: RenameTestPayload): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.test.rename(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        name: payload.name,
        description: payload.description,
      }),
    });

    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("renameTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function updateSettingsTestAction(
  payload: UpdateSettingsTestPayload
): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.test.updateSettings(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        numberOfTickets: payload.numberOfTickets,
        numberQuestionsInTicket: payload.numberQuestionsInTicket,
        allowedMistakes: payload.allowedMistakes,
      }),
    });

    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("updateSettingsTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function updateTestAction(payload: UpdateTestPayload): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.test.update(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        courseIds: payload.courseIds,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("updateTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchPublicTestsByCategoryAction(
  slug: string
): Promise<ApiResponse<TestItemPublic[]>> {
  try {
    const response = await apiFetch(API.test.getByCategory(slug), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });

    return handleApiResponse<TestItemPublic[]>(response);
  } catch (error) {
    console.error("fetchPublicTestsByCategoryAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchPublicTestBySlugAction(
  slug: string
): Promise<ApiResponse<TestPublicDTO>> {
  try {
    const response = await apiFetch(API.test.getBySlug(slug), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<TestPublicDTO>(response);
  } catch (error) {
    console.error("fetchPublicTestBySlugAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function changeCategoryTestAction(
  payload: ChangeCategoryTestPayload
): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.test.changeCategory(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        categoryId: payload.categoryId,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("changeCategoryTestAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchCompetencyMatrix(): Promise<ApiResponse<CompetencyMatrix>> {
  try {
    const response = await apiFetch(API.test.getCompetencyMatrix(), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<CompetencyMatrix>(response);
  } catch (error) {
    console.error("fetchCompetencyMatrix Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchPopularTests(): Promise<ApiResponse<PopularTestsDTO[]>> {
  try {
    const response = await apiFetch(API.test.getPopularTests(), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<PopularTestsDTO[]>(response);
  } catch (error) {
    console.error("fetchPopularTests Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}
