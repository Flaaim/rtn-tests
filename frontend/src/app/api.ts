const isServer = typeof window === "undefined";
export const PUBLIC_ASSETS_URL = process.env.NEXT_PUBLIC_BACKEND_URL || "http://localhost:8081";
export const BASE_URL = isServer
  ? process.env.INTERNAL_BACKEND_URL || process.env.NEXT_PUBLIC_BACKEND_URL || "http://api"
  : process.env.NEXT_PUBLIC_BACKEND_URL || "http://localhost:8081";

export const API = {
  admin: {
    getUsersStats: () => BASE_URL + `/v1/admin/stats/users`,
    getSubscriptionsStats: () => BASE_URL + `/v1/admin/stats/subscriptions`,
    getAttemptsStats: () => BASE_URL + `/v1/admin/stats/attempts`,
  },
  auth: {
    joinByEmail: () => BASE_URL + `/v1/auth/join/request`,
    login: () => BASE_URL + `/token`,
    refreshToken: () => BASE_URL + `/token`,
    revokeToken: () => BASE_URL + `/v1/auth/token/revoke`,
    joinConfirm: () => BASE_URL + `/v1/auth/join/confirm`,
    passwordResetRequest: () => BASE_URL + `/v1/auth/password/reset/request`,
    passwordResetConfirm: () => BASE_URL + `/v1/auth/password/reset`,
    changePassword: () => BASE_URL + `/v1/auth/user/password/change`,
    requestEmailChange: () => BASE_URL + `/v1/auth/email/change/request`,
    confirmEmailChange: () => BASE_URL + `/v1/auth/email/change/confirm`,
    socialLogin: () => BASE_URL + `/token`,
    attachNetwork: () => BASE_URL + `/v1/auth/network/attach`,
    forceChangePassword: (id: string) => BASE_URL + `/v1/admin/auth/${id}/change-password`,
    requestMagicLink: () => BASE_URL + `/v1/auth/join/magic/request`,
    confirmMagicLink: () => BASE_URL + `/v1/auth/join/magic/confirm`,
  },
  profile: {
    getProfile: () => BASE_URL + `/v1/me`,
    get: (id: string) => BASE_URL + `/v1/admin/profiles/${id}`,
    remove: (id: string) => BASE_URL + `/v1/admin/profiles/${id}`,
    getAttempts: (page: number, perPage: number) => {
      const params = new URLSearchParams({
        page: String(page),
        limit: String(perPage),
      });
      return BASE_URL + `/v1/attempts/profile?${params.toString()}`;
    },
    getPaginated: (page: number, limit: number) => {
      const params = new URLSearchParams({
        page: String(page),
        limit: String(limit),
      });
      return BASE_URL + `/v1/admin/profiles?${params.toString()}`;
    },
    getTestingStat: () => BASE_URL + `/v1/profiles/testing/stat`,
    add: () => BASE_URL + `/v1/admin/profiles`,
    getSubscription: () => BASE_URL + `/v1/me/subscriptions`,
    lookup: () => BASE_URL + `/v1/admin/profiles/lookup`,
  },
  parser: {
    add: () => BASE_URL + `/v1/admin/parsers`,
    list: () => BASE_URL + `/v1/admin/parsers`,
    get: (id: string) => BASE_URL + `/v1/admin/parsers/${id}`,
    launch: (id: string) => BASE_URL + `/v1/admin/parsers/${id}/launch`,
    remove: (id: string) => BASE_URL + `/v1/admin/parsers/${id}`,
  },
  task: {
    list: () => BASE_URL + `/v1/admin/tasks`,
    get: (id: string) => BASE_URL + `/v1/admin/tasks/${id}`,
    delete: (ids: string[]) => {
      const url = new URL(BASE_URL + `/v1/admin/tasks`);
      ids.forEach((id) => url.searchParams.append("ids[]", id));
      return url.toString();
    },
  },
  course: {
    add: () => BASE_URL + `/v1/admin/testing/courses`,
    getPaginated: (page: number, perPage: number, search?: string) => {
      const params = new URLSearchParams({
        page: String(page),
        perPage: String(perPage),
      });
      if (search) params.set("search", search);
      return BASE_URL + `/v1/admin/testing/courses?${params.toString()}`;
    },
    get: (courseId: string) => BASE_URL + `/v1/admin/testing/courses/${courseId}`,
    rename: (courseId: string) => BASE_URL + `/v1/admin/testing/courses/${courseId}/rename`,
    update: (courseId: string) => BASE_URL + `/v1/admin/testing/courses/${courseId}/update`,
    remove: (courseId: string) => BASE_URL + `/v1/admin/testing/courses/${courseId}`,
    lookup: () => BASE_URL + `/v1/admin/testing/courses/lookup`,
    getQuestions: (ids: string[]) => {
      const url = new URL(BASE_URL + `/v1/admin/testing/courses/questions`);
      ids.forEach((id) => url.searchParams.append("ids[]", id));
      return url.toString();
    },
    render: (courseId: string) => BASE_URL + `/v1/admin/testing/courses/${courseId}/render`,
    protect: (courseId: string) => BASE_URL + `/v1/admin/testing/courses/${courseId}/protect`,
    unprotect: (courseId: string) => BASE_URL + `/v1/admin/testing/courses/${courseId}/unprotect`,
  },
  question: {
    getQuestion: (id: string) => BASE_URL + `/v1/questions/${id}`,
  },
  test: {
    add: () => BASE_URL + `/v1/admin/testing/tests`,
    getPaginated: (
      page: number,
      perPage: number,
      search?: string,
      categoryId?: string,
      status?: string
    ) => {
      const params = new URLSearchParams({
        page: String(page),
        perPage: String(perPage),
      });
      if (categoryId) params.set("categoryId", categoryId);
      if (search) params.set("search", search);
      if (status) params.set("status", status);
      return BASE_URL + `/v1/admin/testing/tests?${params.toString()}`;
    },
    get: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}`,
    activate: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/activate`,
    deactivate: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/deactivate`,
    remove: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/remove`,
    changeCipher: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/change-cipher`,
    rename: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/rename`,
    updateSettings: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/update-settings`,
    update: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/update`,
    getByCategory: (slug: string) => BASE_URL + `/v1/testing/categories/${slug}/tests`,
    getBySlug: (slug: string) => BASE_URL + `/v1/testing/tests/${slug}`,
    changeCategory: (id: string) => BASE_URL + `/v1/admin/testing/tests/${id}/change-category`,
    getCompetencyMatrix: () => BASE_URL + `/v1/testing/competency-matrix`,
    getPopularTests: () => BASE_URL + `/v1/testing/analytics/popular`,
  },
  attempt: {
    launch: () => BASE_URL + `/v1/testing/attempts`,
    get: (id: string) => BASE_URL + `/v1/testing/attempts/${id}`,
    submitAnswer: (id: string) => BASE_URL + `/v1/testing/attempts/${id}/submit`,
    getResult: (id: string) => BASE_URL + `/v1/testing/attempts/${id}/result`,
    finish: (id: string) => BASE_URL + `/v1/testing/attempts/${id}/finish`,
    launchMistakes: () => BASE_URL + `/v1/testing/attempts/mistakes`,
  },
  category: {
    add: () => BASE_URL + `/v1/admin/testing/categories`,
    getAll: () => BASE_URL + `/v1/testing/categories`,
    get: (id: string) => BASE_URL + `/v1/admin/testing/categories/${id}`,
    rename: (id: string) => BASE_URL + `/v1/admin/testing/categories/${id}/rename`,
    move: (id: string) => BASE_URL + `/v1/admin/testing/categories/${id}/move`,
    remove: (id: string) => BASE_URL + `/v1/admin/testing/categories/${id}`,
    changeDescription: (id: string) =>
      BASE_URL + `/v1/admin/testing/categories/${id}/change-description`,
    lookup: () => BASE_URL + `/v1/admin/testing/categories/lookup`,
  },
  subscription: {
    getPaginatedByUser: (page: number, perPage: number) => {
      const params = new URLSearchParams({
        page: String(page),
        limit: String(perPage),
      });
      return BASE_URL + `/v1/subscriptions?${params.toString()}`;
    },
    getPaginated: (page: number, perPage: number, search?: string) => {
      const params = new URLSearchParams({
        page: String(page),
        limit: String(perPage),
      });
      if (search) params.set("search", search);
      return BASE_URL + `/v1/admin/subscriptions?${params.toString()}`;
    },
    get: (id: string) => BASE_URL + `/v1/admin/subscriptions/${id}`,
    assign: () => BASE_URL + `/v1/admin/subscriptions`,
    remove: (id: string) => BASE_URL + `/v1/admin/subscriptions/${id}`,
    createPayment: () => BASE_URL + `/v1/subscriptions/payments`,
  },
  courseAnswers: {
    payment: {
      getPaymentResult: (externalId: string) =>
        BASE_URL + `/v1/products/payments/${externalId}/result`,
      createPayment: () => BASE_URL + `/v1/answers/orders`,
    },
    category: {
      lookup: () => BASE_URL + `/v1/admin/answers/categories/lookup`,
      getAll: () => BASE_URL + `/v1/answers/categories`,
      add: () => BASE_URL + `/v1/admin/answers/categories`,
      get: (id: string) => BASE_URL + `/v1/admin/answers/categories/${id}`,
      rename: (id: string) => BASE_URL + `/v1/admin/answers/categories/${id}/rename`,
      changeDescription: (id: string) =>
        BASE_URL + `/v1/admin/answers/categories/${id}/change-description`,
      move: (id: string) => BASE_URL + `/v1/admin/answers/categories/${id}/move`,
    },
    product: {
      getPaginated: (
        page: number,
        perPage: number,
        search?: string,
        categoryId?: string,
        status?: string
      ) => {
        const params = new URLSearchParams({
          page: String(page),
          limit: String(perPage),
        });
        if (search) params.set("search", search);
        if (categoryId) params.set("categoryId", categoryId);
        if (status) params.set("status", status);
        return BASE_URL + `/v1/admin/answers/products?${params.toString()}`;
      },
      remove: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}`,
      get: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}`,
      changeAmount: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}/change-amount`,
      send: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}/send`,
      changeCategory: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}/change-category`,
      activate: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}/activate`,
      archive: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}/archive`,
      getByCategory: (slug: string) => BASE_URL + `/v1/answers/categories/${slug}/products`,
      getBySlug: (slug: string) => BASE_URL + `/v1/answers/products/${slug}`,
      rename: (id: string) => BASE_URL + `/v1/admin/answers/products/${id}/rename`,
    },
    recipient: {
      getPaginated: (page: number, perPage: number, search?: string) => {
        const params = new URLSearchParams({
          page: String(page),
          limit: String(perPage),
        });
        if (search) params.set("search", search);
        return BASE_URL + `/v1/admin/answers/recipients?${params.toString()}`;
      },
      remove: (id: string) => BASE_URL + `/v1/admin/answers/recipients/${id}/remove`,
      get: (id: string) => BASE_URL + `/v1/admin/answers/recipients/${id}`,
    },
    order: {
      getPaginated: (page: number, perPage: number, search?: string) => {
        const params = new URLSearchParams({
          page: String(page),
          limit: String(perPage),
        });
        if (search) params.set("search", search);
        return BASE_URL + `/v1/admin/answers/orders?${params.toString()}`;
      },
    },
  },
  event: {
    getPaginated: (page: number, perPage: number, search?: string) => {
      const params = new URLSearchParams({
        page: String(page),
        limit: String(perPage),
      });
      if (search) params.set("search", search);
      return BASE_URL + `/v1/admin/events?${params.toString()}`;
    },
    getHistory: (aggregateId: string) =>
      BASE_URL + `/v1/admin/events?aggregateId=${aggregateId}&limit=100}`,
  },
};
