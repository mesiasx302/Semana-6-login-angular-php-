
import { HttpErrorResponse, HttpInterceptorFn } from '@angular/common/http';
import { inject } from '@angular/core';
import { catchError, throwError } from 'rxjs';
import { AuthService } from '../services/auth.service';

export const authInterceptor: HttpInterceptorFn = (request, next) => {
  const authService = inject(AuthService);

  const isAuthRequest = request.url.startsWith('http://localhost:8888/');

  const updatedRequest = isAuthRequest
    ? request.clone({ withCredentials: true })
    : request;

  return next(updatedRequest).pipe(
    catchError((error: HttpErrorResponse) => {
      if (
        isAuthRequest &&
        error.status === 401 &&
        !request.url.includes('action=login')
      ) {
        authService.clearSession();
      }

      return throwError(() => error);
    })
  );
};
