/**
 * API Client for Laravel Backend
 */

import axios, { AxiosInstance, AxiosRequestConfig } from 'axios';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

class ApiClient {
  private client: AxiosInstance;

  constructor() {
    this.client = axios.create({
      baseURL: API_URL,
      withCredentials: true,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
    });

    // Request interceptor to add auth token
    this.client.interceptors.request.use(
      (config) => {
        const token = this.getToken();
        if (token) {
          config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
      },
      (error) => Promise.reject(error)
    );

    // Response interceptor for error handling
    this.client.interceptors.response.use(
      (response) => response,
      async (error) => {
        if (error.response?.status === 401) {
          // Token expired, clear storage and redirect to login
          this.clearToken();
          if (typeof window !== 'undefined') {
            window.location.href = '/login';
          }
        }
        return Promise.reject(error);
      }
    );
  }

  private getToken(): string | null {
    if (typeof window === 'undefined') return null;
    return localStorage.getItem('auth_token');
  }

  private setToken(token: string): void {
    if (typeof window !== 'undefined') {
      localStorage.setItem('auth_token', token);
    }
  }

  private clearToken(): void {
    if (typeof window !== 'undefined') {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('user');
    }
  }

  // Auth endpoints
  async register(data: {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    company_name: string;
    tax_id?: string;
    industry?: string;
  }) {
    const response = await this.client.post('/auth/register', data);
    if (response.data.token) {
      this.setToken(response.data.token);
    }
    return response.data;
  }

  async login(email: string, password: string, remember = false) {
    const response = await this.client.post('/auth/login', {
      email,
      password,
      remember,
    });
    if (response.data.token) {
      this.setToken(response.data.token);
    }
    return response.data;
  }

  async logout() {
    try {
      await this.client.post('/auth/logout');
    } finally {
      this.clearToken();
    }
  }

  async getCurrentUser() {
    const response = await this.client.get('/auth/me');
    return response.data;
  }

  async refreshToken() {
    const response = await this.client.post('/auth/refresh');
    if (response.data.token) {
      this.setToken(response.data.token);
    }
    return response.data;
  }

  // Document endpoints
  async uploadDocument(file: File, priority?: number, expectedType?: string) {
    const formData = new FormData();
    formData.append('file', file);
    if (priority) formData.append('priority', priority.toString());
    if (expectedType) formData.append('type', expectedType);

    const response = await this.client.post('/documents/upload', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  }

  async getDocuments(params?: {
    status?: string;
    from_date?: string;
    to_date?: string;
    page?: number;
    per_page?: number;
  }) {
    const response = await this.client.get('/documents', { params });
    return response.data;
  }

  async getDocument(id: number) {
    const response = await this.client.get(`/documents/${id}`);
    return response.data;
  }

  async downloadDocument(id: number) {
    const response = await this.client.get(`/documents/${id}/download`, {
      responseType: 'blob',
    });
    return response.data;
  }

  async deleteDocument(id: number) {
    const response = await this.client.delete(`/documents/${id}`);
    return response.data;
  }

  async getDocumentStatistics() {
    const response = await this.client.get('/documents/statistics');
    return response.data;
  }

  // Task endpoints
  async getTasks(params?: {
    status?: string;
    type?: string;
    priority?: number;
    page?: number;
    per_page?: number;
  }) {
    const response = await this.client.get('/tasks', { params });
    return response.data;
  }

  async getTask(id: number) {
    const response = await this.client.get(`/tasks/${id}`);
    return response.data;
  }

  async retryTask(id: number) {
    const response = await this.client.post(`/tasks/${id}/retry`);
    return response.data;
  }

  async cancelTask(id: number) {
    const response = await this.client.post(`/tasks/${id}/cancel`);
    return response.data;
  }

  async getTaskStatistics() {
    const response = await this.client.get('/tasks/statistics');
    return response.data;
  }

  // Classification endpoints
  async getPendingReviews(params?: { page?: number; per_page?: number }) {
    const response = await this.client.get('/classifications/pending-review', { params });
    return response.data;
  }

  async getReviewedClassifications(params?: { page?: number; per_page?: number }) {
    const response = await this.client.get('/classifications/reviewed', { params });
    return response.data;
  }

  async getClassification(id: number) {
    const response = await this.client.get(`/classifications/${id}`);
    return response.data;
  }

  async reviewClassification(
    id: number,
    data: {
      notes?: string;
      corrections?: Array<{ field_name: string; new_value: string }>;
    }
  ) {
    const response = await this.client.post(`/classifications/${id}/review`, data);
    return response.data;
  }

  async verifyField(classificationId: number, fieldId: number) {
    const response = await this.client.post(
      `/classifications/${classificationId}/fields/${fieldId}/verify`
    );
    return response.data;
  }

  async getClassificationStatistics() {
    const response = await this.client.get('/classifications/statistics');
    return response.data;
  }
}

export const api = new ApiClient();
export default api;
