import { apiFetch, clearStoredToken, setStoredToken } from './client'
import type { ApiUser } from '@/types/api'

interface AuthResponse {
  token: string
  user: ApiUser
}

export async function login(payload: { login: string; password: string; remember?: boolean }): Promise<AuthResponse> {
  const response = await apiFetch<AuthResponse>('auth/login', {
    method: 'POST',
    body: JSON.stringify(payload),
    token: null,
  })

  setStoredToken(response.token)
  return response
}

export async function register(payload: {
  full_name: string
  username: string
  email: string
  password: string
  password_confirmation: string
}): Promise<AuthResponse> {
  const response = await apiFetch<AuthResponse>('auth/register', {
    method: 'POST',
    body: JSON.stringify(payload),
    token: null,
  })

  setStoredToken(response.token)
  return response
}

export async function logout(): Promise<void> {
  try {
    await apiFetch('auth/logout', { method: 'POST' })
  } finally {
    clearStoredToken()
  }
}

export async function fetchCurrentUser(): Promise<ApiUser> {
  return apiFetch<ApiUser>('auth/me')
}
