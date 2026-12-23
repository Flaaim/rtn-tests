"use server";

import { ApiResponse } from "@/interfaces/response.interface";
import { CreatePaymentResponse } from "@/interfaces/payment.interface";
import { apiFetch } from "@/lib/apiClient";
import { API } from "@/app/api";
import { handleApiResponse } from "@/lib/handleApiResponse";
import { CreatePaymentPayload, PaymentResult } from "@/interfaces/course-answers/payment.interface";

export async function createPaymentAction(
  payload: CreatePaymentPayload
): Promise<ApiResponse<CreatePaymentResponse>> {
  try {
    const response = await apiFetch(API.courseAnswers.payment.createPayment(), {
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
    console.error("createPaymentAction Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}

export async function fetchPaymentResult(paymentId: string): Promise<ApiResponse<PaymentResult>> {
  try {
    const response = await apiFetch(API.courseAnswers.payment.getPaymentResult(paymentId), {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
    });
    return handleApiResponse<PaymentResult>(response);
  } catch (error) {
    console.error("fetchPaymentResult Fetch error:", error);
    return { ok: false, error: "Не удалось подключиться к серверу API." };
  }
}
