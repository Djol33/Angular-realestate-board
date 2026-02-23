import { Component, OnInit } from '@angular/core';
import { AuthService } from '../../services/auth.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-login',
  templateUrl: './login.component.html',
  styleUrls: ['./login.component.scss']
})
export class LoginComponent implements OnInit {
  email: string = "";
  password: string = "";
  loading = false;
  errorMessage = '';

  constructor(
    private authService: AuthService, 
    private router: Router
  ) {}

  ngOnInit(): void {
 
  }

  async login(): Promise<void> {
    if (!this.email || !this.password) {
      this.errorMessage = 'Please fill in all fields';
      return;
    }

    this.loading = true;
    this.errorMessage = '';

    try {
      const response = await this.authService.login({
        email: this.email,
        password: this.password
      }).toPromise();

      if (response && response.success) {
        console.log('Login successful:', response);
        this.router.navigate(['/profile']);
        
      } else {
        this.errorMessage = response?.message || 'Login failed';
      }
    } catch (error: any) {
      console.error('Login error:', error);
      this.errorMessage = error.error?.message || 'Login failed. Please try again.';
    } finally {
      this.loading = false;
    }
  }
}
