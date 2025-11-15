/**
 * TypeScript type definitions
 */

export interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'reviewer' | 'user';
  company_id: number;
  company?: Company;
  created_at: string;
  updated_at: string;
}

export interface Company {
  id: number;
  name: string;
  tax_id?: string;
  industry?: string;
  settings?: Record<string, any>;
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface Document {
  id: number;
  company_id: number;
  user_id: number;
  filename: string;
  file_path: string;
  file_type: string;
  file_size: number;
  hash: string;
  status: 'uploaded' | 'processing' | 'completed' | 'failed';
  uploaded_date: string;
  processed_date?: string;
  user?: User;
  classification?: Classification;
  tasks?: Task[];
  created_at: string;
  updated_at: string;
}

export interface Task {
  id: number;
  document_id: number;
  type: 'classification' | 'extraction' | 'validation';
  status: 'pending' | 'processing' | 'completed' | 'failed' | 'cancelled';
  priority: number;
  attempts: number;
  error_message?: string;
  started_at?: string;
  completed_at?: string;
  payload?: Record<string, any>;
  document?: Document;
  classification?: Classification;
  created_at: string;
  updated_at: string;
}

export type DocumentType =
  | 'invoice'
  | 'receipt'
  | 'purchase_order'
  | 'expense_report'
  | 'bank_statement'
  | 'payroll'
  | 'contract'
  | 'other';

export interface Classification {
  id: number;
  task_id: number;
  document_id: number;
  document_type: DocumentType;
  confidence_score: number;
  requires_review: boolean;
  reviewed_by?: number;
  reviewed_at?: string;
  review_notes?: string;
  metadata?: Record<string, any>;
  extracted_text?: Record<string, any>;
  task?: Task;
  document?: Document;
  extracted_data?: ExtractedData[];
  reviewer?: User;
  created_at: string;
  updated_at: string;
}

export interface ExtractedData {
  id: number;
  classification_id: number;
  field_name: string;
  field_value: string;
  field_type: string;
  confidence?: number;
  is_verified: boolean;
  verified_by?: number;
  original_value?: string;
  classification?: Classification;
  verifier?: User;
  created_at: string;
  updated_at: string;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
}

export interface Statistics {
  total_documents?: number;
  processing?: number;
  completed?: number;
  failed?: number;
  today?: number;
  this_month?: number;
  pending?: number;
  cancelled?: number;
  total?: number;
  pending_review?: number;
  reviewed?: number;
  high_confidence?: number;
  low_confidence?: number;
}

export interface ApiError {
  message: string;
  errors?: Record<string, string[]>;
}
