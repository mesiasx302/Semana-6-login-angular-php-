
import { Component, inject, signal } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../../core/services/auth.service';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  templateUrl: './dashboard.html',
  styleUrl: './dashboard.css'
})
export class Dashboard {

  private readonly authService = inject(AuthService);
  private readonly router = inject(Router);

  readonly usuario = this.authService.usuario;
  readonly loading = signal(false);
  readonly errorMessage = signal('');

  logout(): void {
    if (this.loading()) return;

    this.loading.set(true);
    this.errorMessage.set('');

    this.authService.logout().subscribe({
      next: () => {
        this.router.navigate(['/login']);
      },
      error: error => {
        this.errorMessage.set(
          error.error?.mensaje ?? 'No se pudo cerrar la sesión.'
        );
        this.loading.set(false);
      }
    });
  }
}
