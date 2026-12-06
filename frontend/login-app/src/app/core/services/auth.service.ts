
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { inject, Injectable, signal } from '@angular/core';
import { Observable, tap, catchError, throwError, finalize } from 'rxjs';

export interface Usuario {
  id: number;
  nombre: string;
  correo: string;
}

interface LoginResponse {
  mensaje: string;
  usuario: Usuario;
  csrfToken: string;
}

interface SessionResponse {
  autenticado: boolean;
  usuario: Usuario;
  csrfToken: string;
}

interface LoginCredentials {
  correo: string;
  password: string;
}

@Injectable({
  providedIn: 'root'
})
export class AuthService {

  private readonly http = inject(HttpClient);

  private readonly apiUrl = 'http://localhost:8888/';

  readonly usuario = signal<Usuario | null>(null);

  private csrfToken: string | null = null;

  login(credentials: LoginCredentials): Observable<LoginResponse> {
    return this.http.post<LoginResponse>(
      `${this.apiUrl}?action=login`,
      credentials,
      { withCredentials: true }
    ).pipe(
      tap(response => {
        this.usuario.set(response.usuario);

        localStorage.setItem(
          'nombreUsuario',
          response.usuario.nombre
        );

        this.csrfToken = response.csrfToken;
      })
    );
  }

  checkSession(): Observable<SessionResponse> {
    return this.http.get<SessionResponse>(
      `${this.apiUrl}?action=check`,
      { withCredentials: true }
    ).pipe(
      tap(response => {
        this.usuario.set(response.usuario);

        localStorage.setItem(
          'nombreUsuario',
          response.usuario.nombre
        );

        this.csrfToken = response.csrfToken;
      }),
      catchError(error => {
        this.clearSession();

        return throwError(() => error);
      })
    );
  }

  logout(): Observable<{ mensaje: string }> {
    const headers = new HttpHeaders({
      'X-CSRF-Token': this.csrfToken ?? ''
    });

    return this.http.post<{ mensaje: string }>(
      `${this.apiUrl}?action=logout`,
      {},
      {
        headers,
        withCredentials: true
      }
    ).pipe(
      finalize(() => this.clearSession())
    );
  }

  clearSession(): void {
    this.usuario.set(null);
    this.csrfToken = null;

    localStorage.removeItem('nombreUsuario');
  }
}

