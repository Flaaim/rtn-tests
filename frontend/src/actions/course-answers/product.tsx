"use server";

import { ApiResponse } from "@/interfaces/response.interface";
import {
  ChangeAmountPayload,
  ChangeCategoryProductPayload,
  CreatePaymentOrderPayload,
  CreatePaymentProductPayload,
  CreatePaymentResponse,
  ListProductsDTO,
  ProductFull,
  ProductItemPublic,
  ProductPaymentResult,
  ProductPublicDTO,
  SendProductPayload,
} from "@/interfaces/course-answers/product.interface";
import { apiFetch } from "@/lib/apiClient";
import { API } from "@/app/api";
import { handleApiResponse } from "@/lib/handleApiResponse";

export async function fetchProductsPaginationAction(
  page: number,
  perPage: number,
  search: string,
  categoryId: string,
  status: string
): Promise<ApiResponse<ListProductsDTO>> {
  try {
    const response = await apiFetch(
      API.courseAnswers.product.getPaginated(page, perPage, search, categoryId, status),
      {
        method: "GET",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
      }
    );
    return handleApiResponse<ListProductsDTO>(response);
  } catch (error) {
    console.error("fetchProductsPaginationAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function removeProductAction(id: string): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.remove(id), {
      method: "DELETE",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("removeProductAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchProductAction(id: string): Promise<ApiResponse<ProductFull>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.get(id), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<ProductFull>(response);
  } catch (error) {
    console.error("fetchProductAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function changeAmountProductAction(
  payload: ChangeAmountPayload
): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.changeAmount(payload.id), {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        amount: payload.amount,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("changeAmountProductAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function sendProductAction(payload: SendProductPayload): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.send(payload.id), {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        email: payload.email,
      }),
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("sendProductAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function createPaymentProductAction(
  payload: CreatePaymentProductPayload
): Promise<ApiResponse<CreatePaymentResponse>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.createPayment(), {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        email: payload.email,
        productId: payload.id,
        returnUrl: String(process.env.NEXT_PUBLIC_YOOKASSA_RETURN_PRODUCT_URL),
      }),
    });
    return handleApiResponse<CreatePaymentResponse>(response);
  } catch (error) {
    console.error("createPaymentProductAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function createPaymentOrderAction(
  payload: CreatePaymentOrderPayload
): Promise<ApiResponse<CreatePaymentResponse>> {
  try {
    const response = await apiFetch(API.courseAnswers.order.createPayment(), {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({
        email: payload.email,
        items: payload.items,
        returnUrl: String(process.env.NEXT_PUBLIC_YOOKASSA_RETURN_PRODUCT_URL),
      }),
    });
    return handleApiResponse<CreatePaymentResponse>(response);
  } catch (error) {
    console.error("createPaymentOrderAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchProductPaymentResult(
  paymentId: string
): Promise<ApiResponse<ProductPaymentResult>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.getPaymentResult(paymentId), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<ProductPaymentResult>(response);
  } catch (error) {
    console.error("fetchProductPaymentResult Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function changeCategoryProductAction(
  payload: ChangeCategoryProductPayload
): Promise<ApiResponse<void>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.changeCategory(payload.id), {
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
    console.error("changeCategoryProductAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function updateProductStatusAction(
  id: string,
  nextChecked: boolean
): Promise<ApiResponse<void>> {
  try {
    const url = nextChecked
      ? API.courseAnswers.product.activate(id)
      : API.courseAnswers.product.archive(id);

    const response = await apiFetch(url, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<void>(response);
  } catch (error) {
    console.error("updateProductStatusAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchPublicProductsByCategoryAction(
  slug: string
): Promise<ApiResponse<ProductItemPublic[]>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.getByCategory(slug), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });

    return handleApiResponse<ProductItemPublic[]>(response);
  } catch (error) {
    console.error("fetchPublicProductsByCategoryAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchPublicProductBySlugAction(
  slug: string
): Promise<ApiResponse<ProductPublicDTO>> {
  try {
    const response = await apiFetch(API.courseAnswers.product.getBySlug(slug), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });

    return handleApiResponse<ProductPublicDTO>(response);
  } catch (error) {
    console.error("fetchPublicProductBySlugAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}
